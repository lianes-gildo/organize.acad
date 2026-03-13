<?php

namespace App\Models;

use App\Core\Model;

class Schedule extends Model {
    public function findById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM schedules WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByUserId(int $userId) {
        $stmt = $this->db->prepare("SELECT * FROM schedules WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function getCountByUserId(int $userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM schedules WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchColumn();
    }

    public function create(array $data) {
        $stmt = $this->db->prepare("INSERT INTO schedules (user_id, name, data) VALUES (?, ?, ?)");
        $stmt->execute([
            $data['user_id'],
            $data['name'],
            json_encode($data['data'])
        ]);
        return $this->db->lastInsertId();
    }

    public function lock(int $id) {
        $stmt = $this->db->prepare("UPDATE schedules SET is_locked = 1 WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function delete(int $id, int $userId) {
        $stmt = $this->db->prepare("DELETE FROM schedules WHERE id = ? AND user_id = ? AND is_locked = 0");
        return $stmt->execute([$id, $userId]);
    }
}
