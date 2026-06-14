<?php
require_once __DIR__ . '/config.php';
require_post();

$input = get_input_json();
$required = ['nome', 'email', 'bi', 'dataNasc', 'telefone', 'encarregado', 'telEnc', 'curso'];
foreach ($required as $field) {
    if (empty(trim($input[$field] ?? ''))) {
        json_response(['error' => "O campo {$field} é obrigatório."], 400);
    }
}

$db = get_db();
$stmt = $db->prepare('INSERT INTO inscricoes (nome, email, bi, data_nasc, telefone, encarregado, tel_enc, curso, data_inscricao) VALUES (:nome, :email, :bi, :data_nasc, :telefone, :encarregado, :tel_enc, :curso, :data_inscricao)');
$stmt->execute([
    ':nome' => trim($input['nome']),
    ':email' => trim($input['email']),
    ':bi' => trim($input['bi']),
    ':data_nasc' => trim($input['dataNasc']),
    ':telefone' => trim($input['telefone']),
    ':encarregado' => trim($input['encarregado']),
    ':tel_enc' => trim($input['telEnc']),
    ':curso' => trim($input['curso']),
    ':data_inscricao' => date('c'),
]);

json_response(['success' => true, 'id' => $db->lastInsertId()]);
