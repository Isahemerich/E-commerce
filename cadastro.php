<?php
require_once 'conexao.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {

        $mensagem = "Preencha os campos corretamente. A senha deve ter pelo menos 6 caracteres.";

    } else {

        $sql = "SELECT id FROM usuarios WHERE email = :email";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['email' => $email]);

        if ($consulta->fetch()) {

            $mensagem = "Este e-mail já está cadastrado.";

        } else {

            $senhaSegura = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha, tipo)
                    VALUES (:nome, :email, :senha, 'cliente')";

            $consulta = $pdo->prepare($sql);

            $consulta->execute([
                'nome' => $nome,
                'email' => $email,
                'senha' => $senhaSegura
            ]);

            header("Location: login.php?cadastro=sucesso");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cadastro | Hemerich</title>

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

            <a class="nav-link" href="produtos.php">Voltar aos produtos</a>
        </div>
    </nav>
</header>

<main class="container pagina-cadastro">

    <div class="formulario-cadastro">

        <p class="subtitulo">HEMERICH MAKEUP & SKINCARE</p>

        <h1>Crie sua conta</h1>

        <p>Cadastre-se para finalizar suas compras.</p>

        <?php if ($mensagem !== ''): ?>
            <div class="alert alert-warning">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label>Nome completo</label>
            <input type="text" name="nome" class="form-control" required>

            <label>E-mail</label>
            <input type="email" name="email" class="form-control" required>

            <label>Senha</label>
            <input type="password" name="senha" class="form-control" minlength="6" required>

            <button type="submit" class="botao mt-4">
                CRIAR CONTA
            </button>

        </form>

        <p class="mt-4">
            Já possui cadastro?
            <a href="login.php">Entre aqui</a>
        </p>

    </div>

</main>

<footer>
    <p>© 2026 Hemerich Makeup & Skincare</p>
    <p>BEAUTY • ELEGANCE • SELF-CARE</p>
</footer>

</body>
</html>