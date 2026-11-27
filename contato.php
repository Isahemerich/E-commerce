<?php
session_start();
require_once 'conexao.php';

$mensagemEnviada = false;
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $assunto = trim($_POST['assunto'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');

    if (
        $nome === '' ||
        $email === '' ||
        $assunto === '' ||
        $mensagem === ''
    ) {
        $erro = 'Preencha todos os campos.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido.';

    } else {

        try {

            $sql = "INSERT INTO mensagens
                    (nome, email, assunto, mensagem)
                    VALUES
                    (:nome, :email, :assunto, :mensagem)";

            $consulta = $pdo->prepare($sql);

            $consulta->execute([
                'nome' => $nome,
                'email' => $email,
                'assunto' => $assunto,
                'mensagem' => $mensagem
            ]);

            $mensagemEnviada = true;

        } catch (PDOException $e) {

            $erro = 'Não foi possível enviar sua mensagem. Tente novamente.';

        }
    }
}
?>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contato | Hemerich</title>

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

                    <?php if (isset($_SESSION['usuario_id'])): ?>

                        <?php if ($_SESSION['usuario_tipo'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin.php">Gerenciamento</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="minha-conta.php">Minha conta</a>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link" href="sair.php">Sair</a>
                        </li>

                    <?php else: ?>

                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Entrar</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="cadastro.php">Criar conta</a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>
        </div>
    </nav>
</header>

<main class="container pagina-contato">

    <div class="titulo-catalogo">
        <p class="subtitulo">ESTAMOS AQUI PARA VOCÊ</p>
        <h1>Entre em contato</h1>
        <p>Envie sua dúvida, sugestão ou mensagem para a Hemerich.</p>
    </div>

    <div class="formulario-contato">

        <?php if ($mensagemEnviada): ?>

            <div class="alert alert-success">
                Sua mensagem foi enviada com sucesso!
                Obrigada por entrar em contato com a Hemerich.
            </div>

        <?php else: ?>

            <?php if ($erro !== ''): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($erro); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="contato.php">

                <label for="nome">Nome completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    class="form-control"
                    required
                    value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>"
                >

                <label for="email">E-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    required
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                >

                <label for="assunto">Assunto</label>
                <input
                    type="text"
                    id="assunto"
                    name="assunto"
                    class="form-control"
                    required
                    value="<?php echo htmlspecialchars($_POST['assunto'] ?? ''); ?>"
                >

                <label for="mensagem">Sua mensagem</label>
                <textarea
                    id="mensagem"
                    name="mensagem"
                    class="form-control"
                    rows="6"
                    required
                ><?php echo htmlspecialchars($_POST['mensagem'] ?? ''); ?></textarea>

                <button type="submit" class="botao">
                    ENVIAR MENSAGEM
                </button>

            </form>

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