<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class NotificationController extends Controller {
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
        $user = $stmt->fetch();
        
        if ($user && $user['status'] === 'suspended') {
            session_destroy();
            header('Location: /login?suspended=true&until=' . urlencode($user['suspension_until']));
            exit;
        }
    }

    public function list() {
        $db = Database::getInstance();
        $userId = $_SESSION['user']['id'];
        
        // Fetch notifications for this user or global ones (user_id IS NULL)
        $stmt = $db->prepare("SELECT * FROM notifications WHERE user_id = ? OR user_id IS NULL ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        $notifications = $stmt->fetchAll();

        return $this->json($notifications);
    }

    public function send() {
        if ($_SESSION['user']['role'] === 'User') {
            return $this->json(['error' => 'Acesso negado'], 403);
        }

        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();

        $stmt = $db->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)");
        
        $userId = !empty($data['user_id']) ? $data['user_id'] : null;
        $title = $data['title'] ?? 'Notificação do Sistema';
        $message = $data['message'] ?? '';
        $type = $data['type'] ?? 'normal';

        $stmt->execute([$userId, $title, $message, $type]);

        return $this->json(['success' => true]);
    }

    public function history() {
        return $this->view('notifications/index');
    }

    public function markRead() {
        $data = json_decode(file_get_contents('php://input'), true);
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND (user_id = ? OR user_id IS NULL)");
        $stmt->execute([$data['id'], $_SESSION['user']['id']]);
        return $this->json(['success' => true]);
    }

    public function markAllRead() {
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ? OR user_id IS NULL");
        $stmt->execute([$_SESSION['user']['id']]);
        return $this->json(['success' => true]);
    }
}
