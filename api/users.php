<?php
require_once __DIR__ . '/config.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') {
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    exit;
}

if ($method === 'GET') {
    $user = require_role(['admin']);
    $db = get_db();
    $stmt = $db->query('SELECT id, nome, username, role, foto, created_at FROM users ORDER BY created_at DESC');
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    json_response(['users' => $users]);
}

$input = get_input_json();

if ($method === 'POST') {
    create_user($input);
}

if ($method === 'PUT') {
    update_user($input);
}

if ($method === 'DELETE') {
    delete_user($input);
}

json_response(['error' => 'Method not allowed'], 405);

function create_user(array $input) {
    require_role(['admin']);
    $nome = trim($input['nome'] ?? '');
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? '';
    $role = trim($input['role'] ?? 'aluno');

    if ($nome === '' || $username === '' || $password === '') {
        json_response(['error' => 'Nome, utilizador e senha são obrigatórios'], 400);
    }

    $db = get_db();
    $stmt = $db->prepare('SELECT id FROM users WHERE username = :username');
    $stmt->execute([':username' => $username]);
    if ($stmt->fetch()) {
        json_response(['error' => 'Já existe um utilizador com esse nome'], 409);
    }

    $stmt = $db->prepare('INSERT INTO users (nome, username, password, role, created_at) VALUES (:nome, :username, :password, :role, :created_at)');
    $stmt->execute([
        ':nome' => $nome,
        ':username' => $username,
        ':password' => hash_password($password),
        ':role' => $role,
        ':created_at' => date('c')
    ]);

    json_response(['success' => true, 'id' => $db->lastInsertId()], 201);
}

function update_user(array $input) {
    $user = require_role(['admin']);
    $id = isset($input['id']) ? (int) $input['id'] : 0;
    $nome = trim($input['nome'] ?? '');
    $username = trim($input['username'] ?? '');
    $password = $input['password'] ?? null;
    $role = trim($input['role'] ?? 'aluno');

    if ($id <= 0 || $nome === '' || $username === '') {
        json_response(['error' => 'ID, nome e utilizador são obrigatórios'], 400);
    }

    $db = get_db();
    $stmt = $db->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$existing) {
        json_response(['error' => 'Utilizador não encontrado'], 404);
    }

    if ($username !== $existing['username']) {
        $stmt = $db->prepare('SELECT id FROM users WHERE username = :username AND id != :id');
        $stmt->execute([':username' => $username, ':id' => $id]);
        if ($stmt->fetch()) {
            json_response(['error' => 'Já existe um utilizador com esse nome'], 409);
        }
    }

    $passwordClause = '';
    $params = [
        ':nome' => $nome,
        ':username' => $username,
        ':role' => $role,
        ':id' => $id
    ];

    if ($password !== null && $password !== '') {
        $passwordClause = ', password = :password';
        $params[':password'] = hash_password($password);
    }

    $stmt = $db->prepare("UPDATE users SET nome = :nome, username = :username, role = :role{$passwordClause} WHERE id = :id");
    $stmt->execute($params);

    json_response(['success' => true]);
}

function delete_user(array $input) {
    $user = require_role(['admin']);
    $id = isset($input['id']) ? (int) $input['id'] : 0;
    if ($id <= 0) {
        json_response(['error' => 'ID do utilizador é obrigatório'], 400);
    }

    $db = get_db();
    $stmt = $db->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$existing) {
        json_response(['error' => 'Utilizador não encontrado'], 404);
    }

    if ($existing['username'] === '900000000') {
        json_response(['error' => 'Este utilizador não pode ser removido'], 403);
    }

    if ($id === (int) $user['id']) {
        json_response(['error' => 'Não pode remover sua própria conta'], 403);
    }

    $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute([':id' => $id]);

    json_response(['success' => true]);
}
