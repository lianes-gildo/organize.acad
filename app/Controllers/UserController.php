<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Core\Database;

class UserController extends Controller {
    private User $userModel;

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

        $this->userModel = new User();
    }

    public function profile() {
        $this->view('user/profile', ['user' => $_SESSION['user']]);
    }

    public function update() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user']['id'];
        
        $db = Database::getInstance();
        $stmt = $db->prepare("UPDATE users SET name = ? WHERE id = ?");
        $stmt->execute([$data['name'], $userId]);
        
        $_SESSION['user']['name'] = $data['name'];
        return $this->json(['success' => true]);
    }

    public function updatePhoto() {
        if (!empty($_FILES['photo'])) {
            $file = $_FILES['photo'];

            // Validate: only images, max 3MB
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file['type'], $allowedTypes)) {
                return $this->json(['success' => false, 'message' => 'Apenas imagens são permitidas (JPG, PNG, GIF, WEBP).']);
            }
            if ($file['size'] > 3 * 1024 * 1024) {
                return $this->json(['success' => false, 'message' => 'O ficheiro não pode ter mais de 3MB.']);
            }

            // Sanitize filename
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $name = time() . '_' . $_SESSION['user']['id'] . '.' . strtolower($ext);

            // Dynamic path: works locally (public/assets/) and on InfinityFree (assets/ at root)
            $appDir = __DIR__; // app/Controllers/
            $publicDir = dirname(dirname($appDir)) . '/public'; // Go up to project root, then into public/
            
            if (is_dir($publicDir)) {
                // Local environment: project/public/assets/img/profiles/
                $uploadDir = $publicDir . '/assets/img/profiles/';
            } else {
                // InfinityFree: assets/ is at the same level as app/
                $uploadDir = dirname(dirname($appDir)) . '/assets/img/profiles/';
            }

            // Ensure directory exists
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $target = $uploadDir . $name;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                $db = Database::getInstance();
                $stmt = $db->prepare("UPDATE users SET photo = ? WHERE id = ?");
                $stmt->execute([$name, $_SESSION['user']['id']]);
                
                $_SESSION['user']['photo'] = $name;
                return $this->json(['success' => true, 'photo' => $name]);
            }

            // If still failed, try DOCUMENT_ROOT as last resort
            $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
            $fallbackDir = $docRoot . '/assets/img/profiles/';
            if (!is_dir($fallbackDir)) mkdir($fallbackDir, 0755, true);
            $target = $fallbackDir . $name;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                $db = Database::getInstance();
                $stmt = $db->prepare("UPDATE users SET photo = ? WHERE id = ?");
                $stmt->execute([$name, $_SESSION['user']['id']]);
                $_SESSION['user']['photo'] = $name;
                return $this->json(['success' => true, 'photo' => $name]);
            }
        }
        return $this->json(['success' => false, 'message' => 'Erro ao carregar a foto. Verifique as permissões da pasta.']);
    }


    public function changePassword() {
        $data = json_decode(file_get_contents('php://input'), true);
        $userId = $_SESSION['user']['id'];
        
        if ($data['new_password'] !== $data['confirm_password']) {
            return $this->json(['success' => false, 'message' => 'As senhas não coincidem.']);
        }

        $db = Database::getInstance();
        $current = $db->prepare("SELECT password FROM users WHERE id = ?");
        $current->execute([$userId]);
        $user = $current->fetch();
        
        if (password_verify($data['old_password'], $user['password'])) {
            $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->execute([password_hash($data['new_password'], PASSWORD_DEFAULT), $userId]);
            return $this->json(['success' => true]);
        }
        
        return $this->json(['success' => false, 'message' => 'Senha atual incorreta.']);
    }
}
