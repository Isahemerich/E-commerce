<?php

$arquivoEnv = __DIR__ . '/.env';

if (!file_exists($arquivoEnv)) {
    die("Arquivo .env não encontrado.");
}

$linhas = file($arquivoEnv, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$config = [];

foreach ($linhas as $linha) {
    if (strpos(trim($linha), '#') === 0) {
        continue;
    }

    $partes = explode('=', $linha, 2);

    if (count($partes) === 2) {
        $config[trim($partes[0])] = trim($partes[1]);
    }
}

$host = $config['DB_HOST'] ?? 'localhost';
$banco = $config['DB_NAME'] ?? '';
$usuario = $config['DB_USER'] ?? '';
$senha = $config['DB_PASS'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $erro) {
    die("Erro ao conectar com o banco de dados: " . $erro->getMessage());
}

?>