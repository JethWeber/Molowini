<?php
$path = __DIR__ . '/../data/database.sqlite';
$dir = dirname($path);
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}
if (file_exists($path)) {
    echo "Database already exists.\n";
    exit(0);
}
$db = new PDO('sqlite:' . $path);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('PRAGMA foreign_keys = ON');

$db->exec('
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    username TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL,
    foto TEXT,
    created_at TEXT NOT NULL
)
');

$db->exec('
CREATE TABLE inscricoes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL,
    bi TEXT NOT NULL,
    data_nasc TEXT NOT NULL,
    telefone TEXT NOT NULL,
    encarregado TEXT NOT NULL,
    tel_enc TEXT NOT NULL,
    curso TEXT NOT NULL,
    data_inscricao TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT "pendente"
)
');

$db->exec('
CREATE TABLE confirmacoes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    aluno_nome TEXT NOT NULL,
    encarregado TEXT NOT NULL,
    telefone TEXT NOT NULL,
    curso TEXT NOT NULL,
    documento TEXT NOT NULL,
    filename TEXT NOT NULL,
    data TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT "pendente"
)
');

$db->exec('
CREATE TABLE pagamentos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    aluno_id INTEGER,
    descricao TEXT NOT NULL,
    valor REAL NOT NULL,
    metodo TEXT NOT NULL,
    referencia TEXT NOT NULL UNIQUE,
    status TEXT NOT NULL DEFAULT "pendente",
    data_criacao TEXT NOT NULL,
    data_pagamento TEXT,
    comprovativo TEXT,
    FOREIGN KEY (aluno_id) REFERENCES users(id) ON DELETE SET NULL
)
');

$db->exec('
CREATE TABLE noticias (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titulo TEXT NOT NULL,
    texto TEXT NOT NULL,
    data TEXT NOT NULL
)
');

$db->exec('
CREATE TABLE contatos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL,
    mensagem TEXT NOT NULL,
    data TEXT NOT NULL
)
');

$db->exec('
CREATE TABLE ajudas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    mensagem TEXT NOT NULL,
    data TEXT NOT NULL
)
');

$insert = $db->prepare('INSERT INTO users (nome, username, password, role, created_at) VALUES (:nome, :username, :password, :role, :created_at)');

// Admin ROOT — nunca deve ser removido do sistema
$insert->execute([
    ':nome'       => 'Root Administrator',
    ':username'   => '900000000',
    ':password'   => password_hash('senha@R00T', PASSWORD_DEFAULT),
    ':role'       => 'admin',
    ':created_at' => date('c')
]);

// Administrador padrão
$insert->execute([
    ':nome'       => 'Administrador Master',
    ':username'   => 'admin',
    ':password'   => password_hash('1234', PASSWORD_DEFAULT),
    ':role'       => 'admin',
    ':created_at' => date('c')
]);

// Secretaria padrão
$insert->execute([
    ':nome'       => 'Secretaria Molowini',
    ':username'   => 'sec',
    ':password'   => password_hash('123', PASSWORD_DEFAULT),
    ':role'       => 'secretaria',
    ':created_at' => date('c')
]);

echo "Database initialized successfully.\n";