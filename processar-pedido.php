<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: carrinho.php");
    exit;
}

if (empty($_SESSION['carrinho'])) {
    header("Location: carrinho.php");
    exit;
}

$pagamento = $_POST['pagamento'] ?? '';

$formasPermitidas = ['PIX', 'Boleto', 'Cartão'];

if (!in_array($pagamento, $formasPermitidas, true)) {
    $_SESSION['mensagem_carrinho'] = "Forma de pagamento inválida.";
    header("Location: carrinho.php");
    exit;
}

try {

    $pdo->beginTransaction();

    $totalCentavos = 0;
    $produtosPedido = [];

    foreach ($_SESSION['carrinho'] as $id => $quantidade) {

        $id = (int) $id;
        $quantidade = (int) $quantidade;

        if ($id <= 0 || $quantidade <= 0) {
            throw new Exception("Produto ou quantidade inválida.");
        }

        $sql = "SELECT * FROM produtos WHERE id = :id FOR UPDATE";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id' => $id]);

        $produto = $consulta->fetch();

        if (!$produto) {
            throw new Exception("Um produto não foi encontrado.");
        }

        if ($quantidade > (int) $produto['estoque']) {
            throw new Exception("Estoque insuficiente para: " . $produto['nome']);
        }

        $precoCentavos = (int) round((float) $produto['preco'] * 100);

        $subtotalCentavos = $precoCentavos * $quantidade;
        $totalCentavos += $subtotalCentavos;

        $produtosPedido[] = [
            'id' => $id,
            'quantidade' => $quantidade,
            'preco' => $produto['preco']
        ];
    }

    if (empty($produtosPedido)) {
        throw new Exception("O carrinho está vazio.");
    }

    $total = number_format($totalCentavos / 100, 2, '.', '');

    $sql = "INSERT INTO pedidos (usuario_id, forma_pagamento, total)
            VALUES (:usuario_id, :pagamento, :total)";

    $consulta = $pdo->prepare($sql);

    $consulta->execute([
        'usuario_id' => $_SESSION['usuario_id'],
        'pagamento' => $pagamento,
        'total' => $total
    ]);

    $pedidoId = $pdo->lastInsertId();

    foreach ($produtosPedido as $item) {

        $sql = "INSERT INTO itens_pedido
                (pedido_id, produto_id, quantidade, preco_unitario)
                VALUES (:pedido_id, :produto_id, :quantidade, :preco)";

        $consulta = $pdo->prepare($sql);

        $consulta->execute([
            'pedido_id' => $pedidoId,
            'produto_id' => $item['id'],
            'quantidade' => $item['quantidade'],
            'preco' => $item['preco']
        ]);

        $sql = "UPDATE produtos
                SET estoque = estoque - :quantidade
                WHERE id = :id AND estoque >= :quantidade";

        $consulta = $pdo->prepare($sql);

        $consulta->execute([
            'quantidade' => $item['quantidade'],
            'id' => $item['id']
        ]);

        if ($consulta->rowCount() !== 1) {
            throw new Exception("Não foi possível atualizar o estoque.");
        }
    }

    $pdo->commit();

    unset($_SESSION['carrinho']);

    header("Location: pedido-confirmado.php?id=" . $pedidoId);
    exit;

} catch (Throwable $erro) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $_SESSION['mensagem_carrinho'] =
        "Não foi possível concluir o pedido. Confira o estoque e tente novamente.";

    header("Location: carrinho.php");
    exit;
}
?>