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

$sql = "SELECT pedidos.*, usuarios.nome, usuarios.email
        FROM pedidos
        INNER JOIN usuarios ON pedidos.usuario_id = usuarios.id
        ORDER BY pedidos.data_pedido DESC";

$consulta = $pdo->query($sql);
$pedidos = $consulta->fetchAll();

$sqlItens = "SELECT itens_pedido.*, produtos.nome AS produto_nome
             FROM itens_pedido
             INNER JOIN produtos ON itens_pedido.produto_id = produtos.id
             WHERE itens_pedido.pedido_id = :pedido_id";

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pedidos | Hemerich</title>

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
            <a class="nav-link" href="admin.php">Painel</a>
            <a class="nav-link" href="admin-produtos.php">Produtos</a>
            <a class="nav-link" href="index.php">Ver loja</a>
        </div>

    </div>
</nav>

<main class="container painel-admin">

    <div class="titulo-catalogo">
        <p class="subtitulo">GERENCIAMENTO DA LOJA</p>
        <h1>Pedidos realizados</h1>
        <p>Acompanhe as compras dos clientes.</p>
    </div>

    <?php if (empty($pedidos)): ?>

        <div class="mensagem-vazia">
            <h3>Nenhum pedido realizado ainda.</h3>
            <p>Quando os clientes comprarem, os pedidos aparecerão aqui.</p>
        </div>

    <?php else: ?>

        <?php foreach ($pedidos as $pedido): ?>

            <div class="pedido-admin">

                <div class="d-flex justify-content-between flex-wrap">

                    <div>
                        <h3>Pedido #<?php echo (int) $pedido['id']; ?></h3>

                        <p>
                            <strong>Cliente:</strong>
                            <?php echo htmlspecialchars($pedido['nome']); ?>
                        </p>

                        <p>
                            <strong>E-mail:</strong>
                            <?php echo htmlspecialchars($pedido['email']); ?>
                        </p>

                        <p>
                            <strong>Data:</strong>
                            <?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?>
                        </p>
                    </div>

                    <div>
                        <p>
                            <strong>Pagamento:</strong>
                            <?php echo htmlspecialchars($pedido['forma_pagamento']); ?>
                        </p>

                        <p>
                            <strong>Status:</strong>
                            <?php echo htmlspecialchars($pedido['status']); ?>
                        </p>

                        <h4>
                            R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?>
                        </h4>
                    </div>

                </div>

                <hr>

                <h5>Produtos do pedido</h5>

                <?php

                $consultaItens = $pdo->prepare($sqlItens);

                $consultaItens->execute([
                    'pedido_id' => $pedido['id']
                ]);

                $itens = $consultaItens->fetchAll();

                ?>

                <div class="table-responsive">

                    <table class="table tabela-carrinho">

                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Preço unitário</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($itens as $item): ?>

                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($item['produto_nome']); ?>
                                    </td>

                                    <td>
                                        <?php echo (int) $item['quantidade']; ?>
                                    </td>

                                    <td>
                                        R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?>
                                    </td>

                                    <td>
                                        R$ <?php
                                        echo number_format(
                                            $item['preco_unitario'] * $item['quantidade'],
                                            2,
                                            ',',
                                            '.'
                                        );
                                        ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>ÁREA ADMINISTRATIVA</p>
</footer>

</body>
</html>