<?php
require_once 'conexao.php';
$pesquisa = trim($_GET['pesquisa'] ?? '');

$sql = "SELECT * FROM produtos
        WHERE nome LIKE :pesquisa
        ORDER BY nome ASC";

$consulta = $pdo->prepare($sql);
$consulta->execute([
    'pesquisa' => '%' . $pesquisa . '%'
]);

$produtos = $consulta->fetchAll();

$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        LEFT JOIN categorias
        ON produtos.categoria_id = categorias.id
        ORDER BY produtos.id DESC";

$consulta = $pdo->query($sql);
$produtos = $consulta->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Produtos | Hemerich</title>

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

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Início</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="produtos.php">Produtos</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="carrinho.php">Carrinho</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="contato.php">Contato</a>
                        </li>

                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container catalogo">

        <div class="titulo-catalogo">
            <p class="subtitulo">DESCUBRA NOSSA SELEÇÃO</p>
            <h1>Nossos produtos</h1>
            <p>Encontre seus produtos favoritos de maquiagem e skincare.</p>
        </div>

        <div class="row">

            <?php if (count($produtos) > 0): ?>

                <?php foreach ($produtos as $produto): ?>

                    <div class="col-md-4 col-sm-6 mb-4">

                        <div class="produto-card">

                            <?php if (!empty($produto['imagem'])): ?>

                                <img
                                    src="imagens/<?php echo htmlspecialchars($produto['imagem']); ?>"
                                    alt="<?php echo htmlspecialchars($produto['nome']); ?>"
                                    class="produto-imagem"
                                >

                            <?php else: ?>

                                <div class="produto-sem-imagem">
                                    Hemerich
                                </div>

                            <?php endif; ?>

                            <div class="produto-info">

                                <p class="produto-categoria">
                                    <?php echo htmlspecialchars($produto['categoria'] ?? 'Sem categoria'); ?>
                                </p>

                                <h3>
                                    <?php echo htmlspecialchars($produto['nome']); ?>
                                </h3>

                                <p class="produto-preco">
                                    R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                                </p>

                                <a
                                    href="produto.php?id=<?php echo (int) $produto['id']; ?>"
                                    class="botao-produto"
                                >
                                    VER PRODUTO
                                </a>

                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="mensagem-vazia">
                    <h3>Nossos produtos estão chegando!</h3>
                    <p>Em breve teremos novidades por aqui.</p>
                </div>

            <?php endif; ?>

        </div>

    </main>

    <footer>
        <p>© 2026 Hemerich Makeup & Skincare</p>
        <p>BEAUTY • ELEGANCE • SELF-CARE</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>
