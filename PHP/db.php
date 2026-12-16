<?php
// db.php: ligação à base de dados com PDO (como o conexao.php das aulas).
// As páginas usam-no assim:  require 'db.php';  e depois  $pdo->prepare(...)
// As credenciais vêm do config.php (diferente no XAMPP e na Hostinger, e fora do GitHub).

$config = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        'mysql:host=' . $config['db_host'] . ';dbname=' . $config['db_name'] . ';charset=utf8mb4',
        $config['db_user'],
        $config['db_pass']
    );
    // Erros de SQL lançam uma exceção (não passam em silêncio)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Nas aulas mostra-se $e->getMessage(). Aqui não: no site publicado revelaria dados do servidor.
    die('Database connection error.');
}
