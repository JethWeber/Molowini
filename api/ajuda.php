<?php
require_once __DIR__ . '/config.php';
require_post();

$input = get_input_json();
$nome = trim($input['nome'] ?? '');
$mensagem = trim($input['mensagem'] ?? '');

if ($nome === '' || $mensagem === '') {
    json_response(['error' => 'Nome e mensagem são obrigatórios.'], 400);
}

$db = get_db();
$stmt = $db->prepare('INSERT INTO ajudas (nome, mensagem, data) VALUES (:nome, :mensagem, :data)');
$stmt->execute([
    ':nome' => $nome,
    ':mensagem' => $mensagem,
    ':data' => date('c'),
]);

json_response(['success' => true, 'id' => $db->lastInsertId()]);
