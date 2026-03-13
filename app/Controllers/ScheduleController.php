<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Schedule;
use App\Core\Database;

class ScheduleController extends Controller {
    private Schedule $scheduleModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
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

        $this->scheduleModel = new Schedule();
    }

    public function index() {
        $userId = $_SESSION['user']['id'];
        $schedules = $this->scheduleModel->getByUserId($userId);
        
        // Get user plan and limit
        $db = Database::getInstance();
        $userPlan = $db->prepare("SELECT p.name, p.schedule_limit FROM user_plans up JOIN plans p ON up.plan_id = p.id WHERE up.user_id = ?");
        $userPlan->execute([$userId]);
        $plan = $userPlan->fetch() ?: ['name' => 'Free', 'schedule_limit' => 2];

        $this->view('schedules/index', [
            'schedules' => $schedules,
            'plan' => $plan
        ]);
    }

    public function createView() {
        // Double check limit before showing view
        $userId = $_SESSION['user']['id'];
        $count = $this->scheduleModel->getCountByUserId($userId);
        
        $db = Database::getInstance();
        $userPlan = $db->prepare("SELECT p.schedule_limit FROM user_plans up JOIN plans p ON up.plan_id = p.id WHERE up.user_id = ?");
        $userPlan->execute([$userId]);
        $limit = $userPlan->fetchColumn() ?: 2;

        if ($count >= $limit) {
            $_SESSION['limit_reached'] = true;
            $this->redirect('/meus-horarios');
        }

        $this->view('schedules/create');
    }

    public function store() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user']['id'];
        $db = Database::getInstance();

        // Check for duplicate name
        $check = $db->prepare("SELECT id FROM schedules WHERE user_id = ? AND name = ?");
        $check->execute([$userId, $data['name']]);
        if ($check->fetch()) {
            return $this->json(['success' => false, 'message' => 'Você já possui um horário com este nome.']);
        }
        
        $rawRows = $data['rows'];
        
        // 1. Logic Validations: Duration and Overlaps
        foreach ($rawRows as $i => $row1) {
            $start1 = strtotime($row1['start']);
            $end1 = strtotime($row1['end']);
            $duration = ($end1 - $start1) / 60; // in minutes

            if ($duration < 45) {
                return $this->json(['success' => false, 'message' => "A aula de '{$row1['discipline']}' deve ter no mínimo 45 minutos."]);
            }

            if ($end1 <= $start1) {
                return $this->json(['success' => false, 'message' => "A hora de término da aula '{$row1['discipline']}' deve ser superior à hora de início."]);
            }

            // Check for overlaps with other rows
            foreach ($rawRows as $j => $row2) {
                if ($i === $j) continue;
                if ($row1['day'] !== $row2['day']) continue;

                $start2 = strtotime($row2['start']);
                $end2 = strtotime($row2['end']);

                // Overlap condition: start1 < end2 AND start2 < end1
                if ($start1 < $end2 && $start2 < $end1) {
                    return $this->json(['success' => false, 'message' => "Choque de horário detectado no(a) {$row1['day']}: '{$row1['discipline']}' e '{$row2['discipline']}' sobrepõem-se."]);
                }
            }
        }

        $grid = [];
        // Group by time slots
        foreach ($rawRows as $row) {
            $time = $row['start'] . ' - ' . $row['end'];
            if (!isset($grid[$time])) {
                $grid[$time] = ['time' => $time, 'start_val' => $row['start']];
            }
            
            $dayKey = strtolower(str_replace(['ç', 'á'], ['c', 'a'], $row['day']));
            $grid[$time][$dayKey] = [
                'subject' => $row['discipline'],
                'room' => $row['room'] ?: '---'
            ];
        }

        // Sort by start time value
        usort($grid, function($a, $b) {
            return strcmp($a['start_val'], $b['start_val']);
        });

        // Remove helper start_val from storage
        foreach ($grid as &$row) unset($row['start_val']);

        $scheduleId = $this->scheduleModel->create([
            'user_id' => $userId,
            'name' => $data['name'],
            'data' => $grid 
        ]);

        if ($scheduleId) {
            return $this->json(['success' => true]);
        }
        return $this->json(['success' => false, 'message' => 'Erro ao salvar horário.']);
    }

    public function lockSchedule() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user']['id'];
        
        $db = Database::getInstance();
        $userPlan = $db->prepare("SELECT p.name FROM user_plans up JOIN plans p ON up.plan_id = p.id WHERE up.user_id = ?");
        $userPlan->execute([$userId]);
        $planName = $userPlan->fetchColumn() ?: 'Free';

        // Power users (Premium, Admin, Master) don't get locked
        $isPowerUser = in_array($_SESSION['user']['role'], ['Admin', 'Master']);
        if (strcasecmp($planName, 'Premium') === 0 || $isPowerUser) {
            return $this->json(['success' => true]);
        }

        $this->scheduleModel->lock($data['id']);
        return $this->json(['success' => true]);
    }

    public function checkName() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user']['id'];
        $db = Database::getInstance();

        $stmt = $db->prepare("SELECT id FROM schedules WHERE user_id = ? AND name = ?");
        $stmt->execute([$userId, $data['name']]);
        
        if ($stmt->fetch()) {
            return $this->json(['success' => false, 'message' => 'Você já possui um horário com este nome. Por favor, escolha um nome diferente.']);
        }
        return $this->json(['success' => true]);
    }

    public function delete() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user']['id'];
        $scheduleId = $data['id'];

        $schedule = $this->scheduleModel->findById($scheduleId);
        if (!$schedule || $schedule['user_id'] != $userId) {
            return $this->json(['success' => false, 'message' => 'Horário não encontrado.']);
        }

        $db = Database::getInstance();
        $userPlan = $db->prepare("SELECT p.name FROM user_plans up JOIN plans p ON up.plan_id = p.id WHERE up.user_id = ?");
        $userPlan->execute([$userId]);
        $planName = $userPlan->fetchColumn() ?: 'Free';

        $isPowerUser = in_array($_SESSION['user']['role'], ['Admin', 'Master']);
        $isPremium   = strcasecmp($planName, 'Premium') === 0;

        // SECURITY CHECK FIRST: block Free/Standard from deleting locked schedules
        if ($schedule['is_locked'] && !$isPremium && !$isPowerUser) {
            return $this->json(['success' => false, 'message' => 'Horários protegidos não podem ser apagados no plano ' . $planName . '. Faça upgrade para Premium para gerir livremente.']);
        }

        // Only after permission is confirmed: unlock all schedules for Premium/Admin/Master
        // This ensures old locked schedules are cleared for authorized users
        if ($isPremium || $isPowerUser) {
            $db->prepare("UPDATE schedules SET is_locked = 0 WHERE user_id = ?")->execute([$userId]);
        }

        $this->scheduleModel->delete($scheduleId, $userId);
        return $this->json(['success' => true]);
    }
}
