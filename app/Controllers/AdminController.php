<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Core\Database;

class AdminController extends Controller {
    private User $userModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] !== 'Admin' && $_SESSION['user']['role'] !== 'Master')) {
            header('Location: /login');
            exit;
        }

        // Fresh check for suspension
        $db = Database::getInstance();
        $stmt = $db->prepare("SELECT status, suspension_until FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $userStatus = $stmt->fetch();
        
        if ($userStatus && $userStatus['status'] === 'suspended') {
            session_destroy();
            header('Location: /login?suspended=true&until=' . urlencode($userStatus['suspension_until']));
            exit;
        }

        $this->userModel = new User();
    }

    public function index() {
        $db = Database::getInstance();
        
        $stats = [
            'total_users' => $db->query("SELECT COUNT(*) FROM users WHERE role_id = 1")->fetchColumn(),
            'total_admins' => $db->query("SELECT COUNT(*) FROM users WHERE role_id IN (2, 3)")->fetchColumn(),
            'total_blacklist' => $db->query("SELECT COUNT(*) FROM blacklist")->fetchColumn(),
            'total_schedules' => $db->query("SELECT COUNT(*) FROM schedules")->fetchColumn(),
        ];

        $users = $db->query("
            SELECT u.*, r.name as role_name, p.name as plan_name, p.id as plan_id 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            LEFT JOIN user_plans up ON u.id = up.user_id 
            LEFT JOIN plans p ON up.plan_id = p.id
            ORDER BY u.created_at DESC
        ")->fetchAll();
        
        $plans = $db->query("SELECT * FROM plans")->fetchAll();
        $blacklist = $db->query("SELECT * FROM blacklist ORDER BY created_at DESC")->fetchAll();

        $this->view('dashboard/index', [
            'stats' => $stats,
            'users' => $users,
            'plans' => $plans,
            'blacklist' => $blacklist
        ]);
    }

    public function updateRole() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        
        $stmt = $db->prepare("UPDATE users SET role_id = ? WHERE id = ?");
        $stmt->execute([$data['role_id'], $data['user_id']]);
        
        return $this->json(['success' => true]);
    }

    public function reactivateUser() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET status = 'active', suspension_until = NULL WHERE id = ?");
        $stmt->execute([$data['user_id']]);
        return $this->json(['success' => true]);
    }

    public function updatePlan() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        
        // Remove existing plans for user
        $stmt = $db->prepare("DELETE FROM user_plans WHERE user_id = ?");
        $stmt->execute([$data['user_id']]);
        
        // Insert new plan
        $stmt = $db->prepare("INSERT INTO user_plans (user_id, plan_id, status) VALUES (?, ?, 'active')");
        $stmt->execute([$data['user_id'], $data['plan_id']]);

        // Fetch the plan name for notification and unlock logic
        $planRow = $db->prepare("SELECT name FROM plans WHERE id = ?");
        $planRow->execute([$data['plan_id']]);
        $planName = $planRow->fetchColumn() ?: 'Desconhecido';

        // If upgraded to Premium, unlock all their schedules
        if ($planName === 'Premium') {
            $db->prepare("UPDATE schedules SET is_locked = 0 WHERE user_id = ?")->execute([$data['user_id']]);
        }

        // Send automatic notification to the user
        $title = '🌟 Plano Atualizado';
        $message = "O seu plano foi atualizado para \"$planName\". Obrigado por confiar no Organize.Acad!";
        $notif = $db->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, 'gold')");
        $notif->execute([$data['user_id'], $title, $message]);
        
        return $this->json(['success' => true]);
    }

    public function updateUserInfo() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        
        // Master can also update email
        if ($_SESSION['user']['role'] === 'Master' && !empty($data['email'])) {
            // Check email uniqueness
            $check = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $check->execute([$data['email'], $data['user_id']]);
            if ($check->fetch()) {
                return $this->json(['success' => false, 'message' => 'Este email já está em uso.']);
            }
            $stmt = $db->prepare("UPDATE users SET name = ?, phone = ?, email = ? WHERE id = ?");
            $stmt->execute([$data['name'], $data['phone'], $data['email'], $data['user_id']]);
        } else {
            $stmt = $db->prepare("UPDATE users SET name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$data['name'], $data['phone'], $data['user_id']]);
        }
        
        return $this->json(['success' => true]);
    }

    public function suspendUser() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        
        $duration = $data['duration']; // e.g., "+1 week", "+1 month"
        $until = date('Y-m-d H:i:s', strtotime($duration));
        
        $stmt = $db->prepare("UPDATE users SET status = 'suspended', suspension_until = ? WHERE id = ?");
        $stmt->execute([$until, $data['user_id']]);
        
        return $this->json(['success' => true, 'until' => $until]);
    }

    public function deleteUser() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();

        // Fetch user data before deletion
        $stmt = $db->prepare("SELECT email, phone FROM users WHERE id = ?");
        $stmt->execute([$data['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            return $this->json(['success' => false, 'message' => 'Usuário não encontrado.']);
        }

        // Determine ban duration (Master chooses: 6 months, 1 year, 3 years)
        $durationMap = [
            '6months' => '+6 months',
            '1year'   => '+1 year',
            '3years'  => '+3 years',
        ];
        $durationKey  = $data['ban_duration'] ?? '1year';
        $durationStr  = $durationMap[$durationKey] ?? '+1 year';
        $sanctionUntil = date('Y-m-d H:i:s', strtotime($durationStr));
        $reason = $data['reason'] ?? 'Conta apagada por administrador';

        // 1. Add to blacklist BEFORE deleting
        $bl = $db->prepare("INSERT OR REPLACE INTO blacklist (email, phone, sanction_until, reason) VALUES (?, ?, ?, ?)");
        $bl->execute([$user['email'], $user['phone'], $sanctionUntil, $reason]);

        // 2. Force-logout: clear session_token so state-sync immediately kicks the user out
        $db->prepare("UPDATE users SET session_token = NULL WHERE id = ?")->execute([$data['user_id']]);

        // 3. Delete the user account
        $db->prepare("DELETE FROM users WHERE id = ?")->execute([$data['user_id']]);

        return $this->json(['success' => true]);
    }

    public function removeFromBlacklist() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        
        $stmt = $db->prepare("DELETE FROM blacklist WHERE id = ?");
        $stmt->execute([$data['id']]);
        
        return $this->json(['success' => true]);
    }
}
