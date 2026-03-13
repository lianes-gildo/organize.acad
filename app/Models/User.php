<?php

namespace App\Models;

use App\Core\Model;

class User extends Model {
    public function findByEmail(string $email) {
        $stmt = $this->db->prepare("SELECT u.*, r.name as role FROM users u JOIN roles r ON u.role_id = r.id WHERE u.email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findByPhone(string $phone) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE phone = ?");
        $stmt->execute([$phone]);
        return $stmt->fetch();
    }

    public function isBlacklisted(string $email, string $phone) {
        $stmt = $this->db->prepare("SELECT * FROM blacklist WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);
        $entry = $stmt->fetch();

        if ($entry) {
            $now = new \DateTime();
            $until = new \DateTime($entry['sanction_until']);
            if ($now < $until) {
                return $entry;
            }
        }
        return false;
    }

    public function create(array $data) {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, phone, password, role_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role_id'] ?? 1 // Default to User
        ]);
        return $this->db->lastInsertId();
    }
}
