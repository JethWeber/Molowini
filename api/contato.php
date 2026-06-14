<?php
require_once __DIR__ . '/config.php';
require_post();

$input = get_input_json();
$nome = trim($input['nome'] ?? '');
$email = trim($input['email'] ?? '');
$mensagem = trim($input['mensagem'] ?? '');

if ($nome === '' || $email === '' || $mensagem === '') {
    json_response(['error' => 'Nome, email e mensagem são obrigatórios.'], 400);
}

$db = get_db();
$stmt = $db->prepare('INSERT INTO contatos (nome, email, mensagem, data) VALUES (:nome, :email, :mensagem, :data)');
$stmt->execute([
    ':nome' => $nome,
    ':email' => $email,
    ':mensagem' => $mensagem,
    ':data' => date('c'),
]);

json_response(['success' => true, 'id' => $db->lastInsertId()]);
