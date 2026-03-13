<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class SystemController extends Controller {
    public function stateSync() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        if (!isset($_SESSION['user'])) {
            return $this->json(['success' => false, 'action' => 'logout']);
        }

        $userId = $_SESSION['user']['id'];
        $db = Database::getInstance();

        // Check user status and role changes
        $stmt = $db->prepare("
            SELECT u.status, u.suspension_until, r.name as role_name 
            FROM users u 
            JOIN roles r ON u.role_id = r.id 
            WHERE u.id = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            // User was deleted (banned). Check if they're on the blacklist.
            session_destroy();
            return $this->json(['success' => false, 'action' => 'logout', 'reason' => 'banned']);
        }

        // Single-session check: if another device logged in, the token in DB will differ
        if (!empty($user['session_token']) && isset($_SESSION['session_token'])
            && $user['session_token'] !== $_SESSION['session_token']) {
            session_destroy();
            return $this->json([
                'success' => false,
                'action'  => 'logout',
                'reason'  => 'session_conflict',
                'message' => 'A sua conta foi acedida noutro dispositivo. Por segurança, foi terminada a sessão aqui.'
            ]);
        }

        if ($user['status'] === 'suspended') {
            return $this->json([
                'success' => false, 
                'action' => 'logout', 
                'reason' => 'suspended', 
                'until' => $user['suspension_until']
            ]);
        }

        // Check if role changed (requires session update)
        if ($user['role_name'] !== $_SESSION['user']['role']) {
            $_SESSION['user']['role'] = $user['role_name'];
            return $this->json(['success' => true, 'action' => 'reload', 'reason' => 'Role updated']);
        }

        // Check for new notifications
        $notifStmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $notifStmt->execute([$userId]);
        $unreadCount = $notifStmt->fetchColumn();

        // Return current plan so frontend can detect plan upgrades without page refresh
        $planStmt = $db->prepare("SELECT p.name, p.schedule_limit FROM user_plans up JOIN plans p ON up.plan_id = p.id WHERE up.user_id = ?");
        $planStmt->execute([$userId]);
        $plan = $planStmt->fetch() ?: ['name' => 'Free', 'schedule_limit' => 2];

        return $this->json([
            'success' => true,
            'status' => 'active',
            'unread_notifications' => (int)$unreadCount,
            'plan_name' => $plan['name'],
            'plan_limit' => (int)$plan['schedule_limit']
        ]);
    }

    // Called every 30s to mark user as online
    public function heartbeat() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            return $this->json(['success' => false]);
        }
        $db = Database::getInstance();
        $db->prepare("UPDATE users SET last_seen = datetime('now') WHERE id = ?")
           ->execute([$_SESSION['user']['id']]);
        return $this->json(['success' => true]);
    }

    // Called via navigator.sendBeacon() on page unload to mark user offline
    // NOTE: We do NOT destroy the session here — that would cause logout on page refresh.
    // Session is only destroyed on explicit /logout or PHP session timeout.
    public function beaconLogout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (isset($_SESSION['user'])) {
            // Only mark offline (null last_seen) — do NOT destroy session
            try {
                $db = Database::getInstance();
                $db->prepare("UPDATE users SET last_seen = NULL WHERE id = ?")
                   ->execute([$_SESSION['user']['id']]);
            } catch (\Exception $e) {}
        }
        http_response_code(204);
    }

    // Returns list of user IDs and their online/offline status (Admin/Master only)
    public function userStatus() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['Admin', 'Master'])) {
            http_response_code(403);
            return $this->json(['success' => false]);
        }
        $db = Database::getInstance();
        // Online = last_seen within last 60 seconds (3× heartbeat interval of 20s)
        $stmt = $db->query("
            SELECT id, 
                CASE WHEN last_seen IS NOT NULL 
                     AND (julianday('now') - julianday(last_seen)) * 86400 < 60
                     THEN 1 ELSE 0 END as is_online
            FROM users
        ");
        $statuses = [];
        foreach ($stmt->fetchAll() as $row) {
            $statuses[$row['id']] = (bool)$row['is_online'];
        }
        return $this->json(['success' => true, 'statuses' => $statuses]);
    }
}
