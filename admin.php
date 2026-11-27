<?php
session_start();
require_once 'conexao.php';

if (
    !isset($_SESSION['usuario_id']) ||
    !isset($_SESSION['usuario_tipo']) ||
    $_SESSION['usuario_tipo'] !== 'admin'
) {
    header("Location: login.php");
    exit;
}

$consulta = $pdo->query("SELECT COUNT(*) AS total FROM produtos");
$totalProdutos = $consulta->fetch()['total'];

$consulta = $pdo->query("SELECT COUNT(*) AS total FROM pedidos");
$totalPedidos = $consulta->fetch()['total'];

$consulta = $pdo->query("SELECT COALESCE(SUM(total), 0) AS valor FROM pedidos");
$valorVendas = $consulta->fetch()['valor'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel Administrativo | Hemerich</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<nav class="navbar">
    <div class="container">

        <a class="navbar-brand" href="admin.php">
            Hemerich
            <span>PAINEL ADMINISTRATIVO</span>
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Ver loja</a>
            <a class="nav-link" href="sair.php">Sair</a>
        </div>

    </div>
</nav>

<main class="container painel-admin">

    <div class="titulo-catalogo">
        <p class="subtitulo">GERENCIAMENTO DA LOJA</p>
        <h1>Painel administrativo</h1>
        <p>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</p>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card-admin">
                <h3>Produtos</h3>
                <p><?php echo (int) $totalProdutos; ?></p>
                <span>Produtos cadastrados</span>
                <a href="admin-produtos.php">Gerenciar produtos</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-admin">
                <h3>Pedidos</h3>
                <p><?php echo (int) $totalPedidos; ?></p>
                <span>Pedidos realizados</span>
                <a href="admin-pedidos.php">Ver pedidos</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-admin">
                <h3>Vendas</h3>
                <p>R$ <?php echo number_format($valorVendas, 2, ',', '.'); ?></p>
                <span>Valor total dos pedidos</span>
                <a href="admin-pedidos.php">Consultar vendas</a>
            </div>
        </div>

    </div>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>ÁREA ADMINISTRATIVA</p>
</footer>

</body>
</html>