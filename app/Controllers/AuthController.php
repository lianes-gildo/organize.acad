<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\User;

class AuthController extends Controller {
    private User $userModel;

    public function __construct() {
        session_start();
        $this->userModel = new User();
    }

    public function showLogin() {
        if (isset($_SESSION['user'])) $this->redirect('/');
        $this->view('auth/login');
    }

    public function showRegister() {
        if (isset($_SESSION['user'])) $this->redirect('/');
        $this->view('auth/register');
    }

    public function register() {
        $data = json_decode(file_get_contents('php://input'), true);

        // Validation
        if (!$this->validatePhone($data['phone'])) {
            return $this->json(['success' => false, 'message' => 'Telefone de Moçambique inválido (82, 83, 84, 85, 86, 87) + 9 dígitos.']);
        }

        if ($this->userModel->findByEmail($data['email'])) {
            return $this->json(['success' => false, 'message' => 'Este email já está em uso.']);
        }

        if ($this->userModel->findByPhone($data['phone'])) {
            return $this->json(['success' => false, 'message' => 'Este número de telefone já está em uso.']);
        }

        // Check Blacklist
        $blacklist = $this->userModel->isBlacklisted($data['email'], $data['phone']);
        if ($blacklist) {
            return $this->json(['success' => false, 'message' => 'Sua conta está na lista negra até ' . date('d/m/Y', strtotime($blacklist['sanction_until']))]);
        }

        if ($data['password'] !== $data['confirm_password']) {
            return $this->json(['success' => false, 'message' => 'As senhas não coincidem.']);
        }

        // Create User
        $userId = $this->userModel->create($data);
        if ($userId) {
            $user = $this->userModel->findByEmail($data['email']);
            $_SESSION['user'] = $user;
            return $this->json(['success' => true, 'redirect' => '/meus-horarios']);
        }

        return $this->json(['success' => false, 'message' => 'Erro ao criar conta.']);
    }

    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        $user = $this->userModel->findByEmail($data['email']);

        if ($user && password_verify($data['password'], $user['password'])) {
            if ($user['status'] === 'suspended') {
                $until = date('d/m/Y H:i', strtotime($user['suspension_until']));
                return $this->json(['success' => false, 'message' => "Sua conta está suspensa até $until."]);
            }
            // Check blacklist (user may have been banned while logged out)
            $dbCheck = Database::getInstance();
            $blStmt  = $dbCheck->prepare("SELECT sanction_until FROM blacklist WHERE (email = ? OR phone = ?) AND sanction_until > datetime('now')");
            $blStmt->execute([$user['email'], $user['phone']]);
            $ban = $blStmt->fetch();
            if ($ban) {
                $until = date('d/m/Y', strtotime($ban['sanction_until']));
                return $this->json(['success' => false, 'message' => "⛔ Esta conta está banida até $until. Contacte o suporte para mais informações."]);
            }
            $_SESSION['user'] = $user;
            // Single-session enforcement: generate a unique token for this login.
            // Any previous session on another device will be invalidated via state-sync.
            $token = bin2hex(random_bytes(32));
            $db = Database::getInstance();
            $db->prepare("UPDATE users SET session_token = ?, last_seen = datetime('now') WHERE id = ?")
               ->execute([$token, $user['id']]);
            $_SESSION['session_token'] = $token;
            $redirect = ($user['role'] === 'User') ? '/meus-horarios' : '/dashboard';
            return $this->json(['success' => true, 'redirect' => $redirect]);
        }

        return $this->json(['success' => false, 'message' => 'Credenciais inválidas.']);
    }

    public function logout() {
        if (isset($_SESSION['user'])) {
            try {
                $db = Database::getInstance();
                // Clear token and mark offline
                $db->prepare("UPDATE users SET last_seen = NULL, session_token = NULL WHERE id = ?")
                   ->execute([$_SESSION['user']['id']]);
            } catch (\Exception $e) {}
            session_destroy();
        }
        $this->redirect('/login');
    }

    private function validatePhone($phone): bool {
        // Must start with 82, 83, 84, 85, 86, 87 and have 9 digits
        return preg_match('/^8[2-7][0-9]{7}$/', $phone);
    }
}
