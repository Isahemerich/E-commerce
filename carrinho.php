<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

if (isset($_GET['adicionar'])) {

    $id = filter_input(INPUT_GET, 'adicionar', FILTER_VALIDATE_INT);

    if ($id) {
        $sql = "SELECT id, nome, preco, estoque, imagem
                FROM produtos WHERE id = :id";

        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id' => $id]);
        $produto = $consulta->fetch();

        if ($produto && $produto['estoque'] > 0) {

            $quantidadeAtual = $_SESSION['carrinho'][$id] ?? 0;

            if ($quantidadeAtual < $produto['estoque']) {
                $_SESSION['carrinho'][$id] = $quantidadeAtual + 1;
            }
        }
    }

    header("Location: carrinho.php");
    exit;
}

if (isset($_GET['remover'])) {

    $id = filter_input(INPUT_GET, 'remover', FILTER_VALIDATE_INT);

    if ($id) {
        unset($_SESSION['carrinho'][$id]);
    }

    header("Location: carrinho.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['atualizar'])) {

    foreach ($_POST['quantidade'] ?? [] as $id => $quantidade) {

        $id = filter_var($id, FILTER_VALIDATE_INT);
        $quantidade = filter_var($quantidade, FILTER_VALIDATE_INT);

        if (!$id || !$quantidade || $quantidade < 1) {
            continue;
        }

        $sql = "SELECT estoque FROM produtos WHERE id = :id";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id' => $id]);
        $produto = $consulta->fetch();

        if ($produto && isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id] = min($quantidade, (int) $produto['estoque']);
        }
    }

    header("Location: carrinho.php");
    exit;
}

$itens = [];
$total = 0;

if (!empty($_SESSION['carrinho'])) {

    $ids = array_keys($_SESSION['carrinho']);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));

    $sql = "SELECT * FROM produtos WHERE id IN ($marcadores)";
    $consulta = $pdo->prepare($sql);
    $consulta->execute($ids);

    $produtos = $consulta->fetchAll();

    foreach ($produtos as $produto) {

        $quantidade = $_SESSION['carrinho'][$produto['id']];

        $subtotal = $produto['preco'] * $quantidade;
        $total += $subtotal;

        $itens[] = [
            'produto' => $produto,
            'quantidade' => $quantidade,
            'subtotal' => $subtotal
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Carrinho | Hemerich</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<header>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                Hemerich
                <span>MAKEUP & SKINCARE</span>
            </a>

            <div>
                <a class="nav-link" href="index.php">Início</a>
                <a class="nav-link" href="produtos.php">Produtos</a>
            </div>
        </div>
    </nav>
</header>

<main class="container carrinho-pagina">

    <div class="titulo-catalogo">
        <p class="subtitulo">SUA SELEÇÃO ESPECIAL</p>
        <h1>Meu carrinho</h1>
    </div>

    <?php if (count($itens) > 0): ?>

        <form method="POST">

            <div class="table-responsive">
                <table class="table tabela-carrinho">

                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($itens as $item): ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($item['produto']['nome']); ?>
                                </td>

                                <td>
                                    R$ <?php echo number_format($item['produto']['preco'], 2, ',', '.'); ?>
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="quantidade[<?php echo (int) $item['produto']['id']; ?>]"
                                        value="<?php echo (int) $item['quantidade']; ?>"
                                        min="1"
                                        max="<?php echo (int) $item['produto']['estoque']; ?>"
                                        class="quantidade-carrinho"
                                    >
                                </td>

                                <td>
                                    R$ <?php echo number_format($item['subtotal'], 2, ',', '.'); ?>
                                </td>

                                <td>
                                    <a href="carrinho.php?remover=<?php echo (int) $item['produto']['id']; ?>">
                                        Remover
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

            <button type="submit" name="atualizar" class="botao">
                ATUALIZAR CARRINHO
            </button>

        </form>

        <div class="total-carrinho">
            <h3>
                Total: R$ <?php echo number_format($total, 2, ',', '.'); ?>
            </h3>

            <a href="checkout.php" class="botao">
                FINALIZAR COMPRA
            </a>
        </div>

    <?php else: ?>

        <div class="mensagem-vazia">
            <h3>Seu carrinho está vazio.</h3>
            <p>Que tal conhecer nossos produtos?</p>

            <a href="produtos.php" class="botao">
                VER PRODUTOS
            </a>
        </div>

    <?php endif; ?>

</main>

<footer>
    <p>© 2026 Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

</body>
</html>