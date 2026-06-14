<?php
require_once __DIR__ . '/config.php';
require_post();

$input = get_input_json();
$descricao = trim($input['descricao'] ?? '');
$valor = $input['valor'] ?? null;
$metodo = trim($input['metodo'] ?? '');
$alunoId = isset($input['aluno_id']) ? intval($input['aluno_id']) : null;
$comprovativo = trim($input['comprovativo'] ?? '');

if ($descricao === '' || $valor === null || !is_numeric($valor) || $valor <= 0 || $metodo === '') {
    json_response(['error' => 'Descrição, valor e método são obrigatórios e válidos.'], 400);
}

$referencia = 'MOL' . str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
$db = get_db();
$stmt = $db->prepare('INSERT INTO pagamentos (aluno_id, descricao, valor, metodo, referencia, status, data_criacao, comprovativo) VALUES (:aluno_id, :descricao, :valor, :metodo, :referencia, :status, :data_criacao, :comprovativo)');
$stmt->execute([
    ':aluno_id' => $alunoId,
    ':descricao' => $descricao,
    ':valor' => floatval($valor),
    ':metodo' => $metodo,
    ':referencia' => $referencia,
    ':status' => 'pendente',
    ':data_criacao' => date('c'),
    ':comprovativo' => $comprovativo,
]);

json_response(['success' => true, 'reference' => $referencia, 'id' => $db->lastInsertId()]);
