<?php
require_once __DIR__ . '/config.php';
require_post();

$nomeAluno = trim($_POST['nomeAluno'] ?? '');
$nomeEnc = trim($_POST['nomeEnc'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$curso = trim($_POST['classe'] ?? '');
$file = $_FILES['documento'] ?? null;

if ($nomeAluno === '' || $nomeEnc === '' || $telefone === '' || $curso === '' || !$file) {
    json_response(['error' => 'Todos os campos do formulário e o arquivo são obrigatórios.'], 400);
}

if ($file['error'] !== UPLOAD_ERR_OK) {
    json_response(['error' => 'Falha no upload do arquivo.'], 400);
}

$uploadDir = ensure_upload_dir();
$filename = time() . '_' . safe_filename($file['name']);
$targetPath = $uploadDir . DIRECTORY_SEPARATOR . $filename;
if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    json_response(['error' => 'Não foi possível salvar o arquivo enviado.'], 500);
}

$db = get_db();
$stmt = $db->prepare('INSERT INTO confirmacoes (aluno_nome, encarregado, telefone, curso, documento, filename, data, status) VALUES (:aluno_nome, :encarregado, :telefone, :curso, :documento, :filename, :data, :status)');
$stmt->execute([
    ':aluno_nome' => $nomeAluno,
    ':encarregado' => $nomeEnc,
    ':telefone' => $telefone,
    ':curso' => $curso,
    ':documento' => $file['name'],
    ':filename' => $filename,
    ':data' => date('c'),
    ':status' => 'pendente',
]);

json_response(['success' => true, 'file' => $filename, 'id' => $db->lastInsertId()]);
