<?php

namespace App\Core;

class Bootstrap {
    public static function init() {
        // Create Storage Directories
        $dirs = [
            __DIR__ . '/../../assets/img/profiles',
            __DIR__ . '/../../storage/schedules',
            __DIR__ . '/../../storage'
        ];
        foreach ($dirs as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0777, true);
            }
        }

        $db = Database::getInstance();

        // 1. Create Tables
        $db->exec("CREATE TABLE IF NOT EXISTS roles (id INTEGER PRIMARY KEY, name TEXT UNIQUE)");
        $db->exec("CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY, name TEXT, email TEXT UNIQUE, phone TEXT UNIQUE, 
            password TEXT, role_id INTEGER, photo TEXT DEFAULT 'default.png', 
            status TEXT DEFAULT 'active', suspension_until DATETIME, 
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS plans (id INTEGER PRIMARY KEY, name TEXT UNIQUE, price REAL, schedule_limit INTEGER)");
        $db->exec("CREATE TABLE IF NOT EXISTS user_plans (
            id INTEGER PRIMARY KEY, user_id INTEGER, plan_id INTEGER, status TEXT DEFAULT 'active'
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS schedules (
            id INTEGER PRIMARY KEY, user_id INTEGER, name TEXT, data TEXT, is_locked INTEGER DEFAULT 0, 
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS notifications (
            id INTEGER PRIMARY KEY, user_id INTEGER, title TEXT, message TEXT, type TEXT DEFAULT 'normal', 
            is_read INTEGER DEFAULT 0, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        $db->exec("CREATE TABLE IF NOT EXISTS blacklist (
            id INTEGER PRIMARY KEY, email TEXT UNIQUE, phone TEXT UNIQUE, 
            sanction_until DATETIME, reason TEXT, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 2. Migration Check (SQLite doesn't support easy ALTER if column exists)
        try {
            @$db->query("SELECT title FROM notifications LIMIT 1");
        } catch (\Exception $e) {
            $db->exec("ALTER TABLE notifications ADD COLUMN title TEXT");
        }
        
        try {
            @$db->query("SELECT type FROM notifications LIMIT 1");
        } catch (\Exception $e) {
            $db->exec("ALTER TABLE notifications ADD COLUMN type TEXT DEFAULT 'normal'");
        }

        // Add last_seen for online status tracking
        try {
            @$db->query("SELECT last_seen FROM users LIMIT 1");
        } catch (\Exception $e) {
            $db->exec("ALTER TABLE users ADD COLUMN last_seen DATETIME");
        }

        // Add session_token for single-session enforcement
        try {
            @$db->query("SELECT session_token FROM users LIMIT 1");
        } catch (\Exception $e) {
            $db->exec("ALTER TABLE users ADD COLUMN session_token TEXT");
        }

        // 3. Seed Data
        $db->exec("INSERT OR IGNORE INTO roles (id, name) VALUES (1, 'User'), (2, 'Admin'), (3, 'Master')");
        $db->exec("INSERT OR IGNORE INTO plans (id, name, price, schedule_limit) VALUES 
            (1, 'Free', 0, 2), (2, 'Standard', 200, 6), (3, 'Premium', 600, 13)");

        // 4. Master User
        $stmt = $db->query("SELECT COUNT(*) FROM users JOIN roles ON users.role_id = roles.id WHERE roles.name = 'Master'");
        if ($stmt->fetchColumn() == 0) {
            $pass = password_hash('master123', PASSWORD_DEFAULT);
            $db->exec("INSERT INTO users (name, email, phone, password, role_id) 
                       VALUES ('Master Admin', 'master@organize.acad', '840000000', '$pass', 3)");
        }
    }
}
