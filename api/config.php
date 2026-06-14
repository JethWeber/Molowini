<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

function get_db() {
    static $db = null;
    if ($db === null) {
        $path = __DIR__ . '/../data/database.sqlite';
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        $db = new PDO('sqlite:' . $path);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $db->exec('PRAGMA foreign_keys = ON');
    }
    return $db;
}

function json_response($data, int $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function require_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['error' => 'Method not allowed'], 405);
    }
}

function get_input_json() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function get_logged_user() {
    return $_SESSION['user'] ?? null;
}

function require_login() {
    $user = get_logged_user();
    if (!$user) {
        json_response(['error' => 'Unauthorized'], 401);
    }
    return $user;
}

function require_role(array $roles) {
    $user = require_login();
    if (!in_array($user['role'], $roles, true)) {
        json_response(['error' => 'Forbidden'], 403);
    }
    return $user;
}

function hash_password(string $password): string {
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password(string $password, string $hash): bool {
    return password_verify($password, $hash);
}

function safe_filename(string $filename): string {
    $basename = basename($filename);
    $basename = preg_replace('/[^A-Za-z0-9\-_\.]/', '_', $basename);
    return $basename;
}

function ensure_upload_dir(): string {
    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    return $dir;
}
