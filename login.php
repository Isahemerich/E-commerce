<?php
session_start();
require_once 'conexao.php';

$mensagem = '';

if (isset($_GET['cadastro']) && $_GET['cadastro'] === 'sucesso') {
    $mensagem = "Cadastro realizado com sucesso! Faça seu login.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $sql = "SELECT * FROM usuarios WHERE email = :email";
    $consulta = $pdo->prepare($sql);
    $consulta->execute(['email' => $email]);

    $usuario = $consulta->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {

        session_regenerate_id(true);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];

        header("Location: minha-conta.php");
        exit;

    } else {
        $mensagem = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Hemerich Makeup & Skincare</title>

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
        </div>
    </div>
</nav>

<main class="container pagina-cadastro">

    <div class="formulario-cadastro">

        <p class="subtitulo">HEMERICH MAKEUP & SKINCARE</p>

        <h1>Bem-vinda de volta!</h1>

        <p>Entre na sua conta para continuar.</p>

        <?php if ($mensagem !== ''): ?>
            <div class="alert alert-info">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>E-mail</label>
            <input type="email" name="email" class="form-control" required>

            <label>Senha</label>
            <input type="password" name="senha" class="form-control" required>

            <button type="submit" class="botao mt-4">
                ENTRAR
            </button>

        </form>

        <p class="mt-4">
            Ainda não possui cadastro?
            <a href="cadastro.php">Crie sua conta</a>
        </p>

    </div>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

</body>
</html>