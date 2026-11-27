<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

if (empty($_SESSION['carrinho'])) {
    header("Location: carrinho.php");
    exit;
}

$itens = [];
$total = 0;

foreach ($_SESSION['carrinho'] as $id => $quantidade) {

    $sql = "SELECT * FROM produtos WHERE id = :id";
    $consulta = $pdo->prepare($sql);
    $consulta->execute(['id' => $id]);

    $produto = $consulta->fetch();

    if (!$produto || $quantidade > $produto['estoque']) {
        die("Um produto do carrinho não está mais disponível na quantidade solicitada.");
    }

    $subtotal = $produto['preco'] * $quantidade;
    $total += $subtotal;

    $produto['quantidade'] = $quantidade;
    $produto['subtotal'] = $subtotal;

    $itens[] = $produto;
}

$mensagem = '';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Finalizar Compra | Hemerich</title>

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
            <a class="nav-link" href="carrinho.php">Carrinho</a>
            <a class="nav-link" href="minha-conta.php">Minha conta</a>
        </div>

    </div>
</nav>

<main class="container pagina-cadastro">

    <div class="formulario-cadastro">

        <p class="subtitulo">HEMERICH MAKEUP & SKINCARE</p>

        <h1>Finalizar compra</h1>

        <h4 class="mt-4">Resumo do pedido</h4>

        <?php foreach ($itens as $item): ?>

            <div class="d-flex justify-content-between border-bottom py-3">

                <span>
                    <?php echo htmlspecialchars($item['nome']); ?>
                    (<?php echo (int) $item['quantidade']; ?>x)
                </span>

                <strong>
                    R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?>
                </strong>

            </div>

        <?php endforeach; ?>

        <h4 class="text-end mt-4">
            Total: R$ <?php echo number_format($total, 2, ',', '.'); ?>
        </h4>

        <form action="processar-pedido.php" method="POST">

            <h4 class="mt-5">Forma de pagamento</h4>

            <label>Escolha uma opção:</label>

            <select name="pagamento" class="form-control mt-2" required>

                <option value="">Selecione</option>
                <option value="PIX">PIX</option>
                <option value="Boleto">Boleto</option>
                <option value="Cartão">Cartão</option>

            </select>

            <button type="submit" class="botao mt-4">
                CONFIRMAR PEDIDO
            </button>

        </form>

    </div>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

</body>
</html>