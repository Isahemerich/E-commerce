<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$nome = $_SESSION['usuario_nome'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minha Conta | Hemerich</title>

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

    <div class="formulario-cadastro text-center">

        <p class="subtitulo">HEMERICH MAKEUP & SKINCARE</p>

        <h1>Olá, <?php echo htmlspecialchars($nome); ?>!</h1>

        <p>Que bom ter você por aqui.</p>

        <p>
            Sua conta está ativa e você já pode continuar suas compras
            em nossa loja.
        </p>

        <a href="produtos.php" class="botao">
            VER PRODUTOS
        </a>

        <br><br>

        <a href="sair.php">Sair da minha conta</a>

    </div>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

</body>
</html>