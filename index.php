<?php
require_once 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hemerich | Makeup & Skincare</title>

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

    <main>

        <section class="banner">
            <div class="container">
                <div class="banner-texto">

                    <p class="subtitulo">BEAUTY • ELEGANCE • SELF-CARE</p>

                    <h1>Sua beleza, sua essência.</h1>

                    <p>
                        Descubra uma seleção especial de maquiagens
                        e produtos de skincare para valorizar sua beleza.
                    </p>

                    <a href="produtos.php" class="botao">
                        CONHECER PRODUTOS
                    </a>

                </div>
            </div>
        </section>

        <section class="sobre container">
            <p class="subtitulo">BEM-VINDA À HEMERICH</p>

            <h2>Beleza em cada detalhe</h2>

            <p>
                Aqui você encontra produtos de maquiagem e cuidados
                com a pele, escolhidos para fazer parte da sua rotina.
            </p>
        </section>

    </main>

    <footer>
        <p>© 2026 Hemerich Makeup & Skincare</p>
        <p>BEAUTY • ELEGANCE • SELF-CARE</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

</body>
</html>