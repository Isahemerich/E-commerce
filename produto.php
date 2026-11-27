<?php
require_once 'conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Produto não encontrado.");
}

$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        LEFT JOIN categorias
        ON produtos.categoria_id = categorias.id
        WHERE produtos.id = :id";

$consulta = $pdo->prepare($sql);
$consulta->execute(['id' => $id]);

$produto = $consulta->fetch();

if (!$produto) {
    die("Produto não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($produto['nome']); ?> | Hemerich</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<header>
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
            </div>

        </div>
    </nav>
</header>

<main class="container detalhe-produto">

    <div class="row align-items-center">

        <div class="col-md-6">

            <?php if (!empty($produto['imagem'])): ?>

                <img
                    src="imagens/<?php echo htmlspecialchars($produto['imagem']); ?>"
                    alt="<?php echo htmlspecialchars($produto['nome']); ?>"
                    class="imagem-detalhe"
                >

            <?php else: ?>

                <div class="produto-sem-imagem">
                    Hemerich
                </div>

            <?php endif; ?>

        </div>

        <div class="col-md-6">

            <p class="subtitulo">
                <?php echo htmlspecialchars($produto['categoria'] ?? 'Produto'); ?>
            </p>

            <h1><?php echo htmlspecialchars($produto['nome']); ?></h1>

            <p class="descricao-detalhe">
                <?php echo nl2br(htmlspecialchars($produto['descricao'] ?? '')); ?>
            </p>

            <h2 class="preco-detalhe">
                R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
            </h2>

            <p>Estoque disponível: <?php echo (int) $produto['estoque']; ?></p>

            <a href="carrinho.php?adicionar=<?php echo (int) $produto['id']; ?>" class="botao">
    ADICIONAR AO CARRINHO
</a>

            <p class="mt-3">
                <a href="produtos.php">Voltar aos produtos</a>
            </p>

        </div>

    </div>

</main>

<footer>
    <p>© 2026 Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>