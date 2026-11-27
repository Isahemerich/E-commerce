<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$pedidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$pedidoId || $pedidoId <= 0) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT * FROM pedidos
        WHERE id = :id AND usuario_id = :usuario_id";

$consulta = $pdo->prepare($sql);

$consulta->execute([
    'id' => $pedidoId,
    'usuario_id' => $_SESSION['usuario_id']
]);

$pedido = $consulta->fetch();

if (!$pedido) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pedido Confirmado | Hemerich</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            Hemerich
            <span>MAKEUP & SKINCARE</span>
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Início</a>
            <a class="nav-link" href="produtos.php">Produtos</a>
            <a class="nav-link" href="minha-conta.php">Minha conta</a>
        </div>

    </div>
</nav>

<main class="container pagina-cadastro">

    <div class="formulario-cadastro text-center">

        <p class="subtitulo">HEMERICH MAKEUP & SKINCARE</p>

        <h1>Pedido confirmado!</h1>

        <h2 class="my-4">Obrigada pela sua compra!</h2>

        <p>Seu pedido foi registrado com sucesso.</p>

        <p>
            <strong>Número do pedido:</strong>
            #<?php echo (int) $pedido['id']; ?>
        </p>

        <p>
            <strong>Forma de pagamento:</strong>
            <?php echo htmlspecialchars($pedido['forma_pagamento']); ?>
        </p>

        <h3 class="mt-4">
            Total: R$
            <?php echo number_format($pedido['total'], 2, ',', '.'); ?>
        </h3>

        <a href="produtos.php" class="botao">
            CONTINUAR COMPRANDO
        </a>

    </div>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

</body>
</html>