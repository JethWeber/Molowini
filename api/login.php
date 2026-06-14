<?php
require_once __DIR__ . '/config.php';
require_post();

$input = get_input_json();
$username = trim($input['user'] ?? $input['username'] ?? '');
$password = $input['pass'] ?? $input['password'] ?? '';

if ($username === '' || $password === '') {
    json_response(['error' => 'Usuário e senha são obrigatórios'], 400);
}

$db = get_db();
$stmt = $db->prepare('SELECT id, nome, username, password, role, foto FROM users WHERE username = :username');
$stmt->execute([':username' => $username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user || !verify_password($password, $user['password'])) {
    json_response(['error' => 'Usuário ou senha incorretos'], 401);
}

unset($user['password']);
$_SESSION['user'] = $user;
json_response(['success' => true, 'user' => $user]);
