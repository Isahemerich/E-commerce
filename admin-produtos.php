<?php
session_start();
require_once 'conexao.php';

if (
    !isset($_SESSION['usuario_id']) ||
    !isset($_SESSION['usuario_tipo']) ||
    $_SESSION['usuario_tipo'] !== 'admin'
) {
    header("Location: login.php");
    exit;
}

$mensagem = '';
$produtoEditar = null;

if (isset($_GET['excluir'])) {

    $id = (int) $_GET['excluir'];

    try {
        $sql = "DELETE FROM produtos WHERE id = :id";
        $consulta = $pdo->prepare($sql);
        $consulta->execute(['id' => $id]);

        $mensagem = "Produto excluído com sucesso!";

    } catch (PDOException $erro) {
        $mensagem = "Não foi possível excluir. Esse produto pode estar associado a um pedido.";
    }
}

if (isset($_GET['editar'])) {

    $id = (int) $_GET['editar'];

    $sql = "SELECT * FROM produtos WHERE id = :id";
    $consulta = $pdo->prepare($sql);
    $consulta->execute(['id' => $id]);

    $produtoEditar = $consulta->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id'] ?? 0);
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = str_replace(',', '.', $_POST['preco'] ?? '');
    $estoque = (int) ($_POST['estoque'] ?? 0);
    $categoria = (int) ($_POST['categoria_id'] ?? 0);
    $imagem = trim($_POST['imagem'] ?? '');

    if (
        $nome === '' ||
        !is_numeric($preco) ||
        (float) $preco < 0 ||
        $estoque < 0 ||
        $categoria <= 0
    ) {
        $mensagem = "Preencha os campos corretamente.";

    } else {

        $consulta = $pdo->prepare(
            "SELECT id FROM categorias WHERE id = :id"
        );
        $consulta->execute(['id' => $categoria]);

        if (!$consulta->fetch()) {
            $mensagem = "Categoria inválida.";

        } else {

            if ($id > 0) {

                $sql = "UPDATE produtos SET
                        categoria_id = :categoria,
                        nome = :nome,
                        descricao = :descricao,
                        preco = :preco,
                        estoque = :estoque,
                        imagem = :imagem
                        WHERE id = :id";

                $consulta = $pdo->prepare($sql);

                $consulta->execute([
                    'categoria' => $categoria,
                    'nome' => $nome,
                    'descricao' => $descricao,
                    'preco' => $preco,
                    'estoque' => $estoque,
                    'imagem' => $imagem,
                    'id' => $id
                ]);

                $mensagem = "Produto atualizado com sucesso!";

            } else {

                $sql = "INSERT INTO produtos
                        (categoria_id, nome, descricao, preco, estoque, imagem)
                        VALUES
                        (:categoria, :nome, :descricao, :preco, :estoque, :imagem)";

                $consulta = $pdo->prepare($sql);

                $consulta->execute([
                    'categoria' => $categoria,
                    'nome' => $nome,
                    'descricao' => $descricao,
                    'preco' => $preco,
                    'estoque' => $estoque,
                    'imagem' => $imagem
                ]);

                $mensagem = "Produto cadastrado com sucesso!";
            }

            $produtoEditar = null;
        }
    }
}

$categorias = $pdo->query(
    "SELECT * FROM categorias ORDER BY nome"
)->fetchAll();

$produtos = $pdo->query(
    "SELECT produtos.*, categorias.nome AS categoria
     FROM produtos
     LEFT JOIN categorias ON produtos.categoria_id = categorias.id
     ORDER BY produtos.id DESC"
)->fetchAll();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gerenciar Produtos | Hemerich</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

<nav class="navbar">
    <div class="container">

        <a class="navbar-brand" href="admin.php">
            Hemerich
            <span>PAINEL ADMINISTRATIVO</span>
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="admin.php">Painel</a>
            <a class="nav-link" href="index.php">Ver loja</a>
        </div>

    </div>
</nav>

<main class="container painel-admin">

    <h1 class="mb-4">Gerenciar produtos</h1>

    <?php if ($mensagem !== ''): ?>
        <div class="alert alert-info">
            <?php echo htmlspecialchars($mensagem); ?>
        </div>
    <?php endif; ?>

    <div class="formulario-admin">

        <h3>
            <?php echo $produtoEditar ? 'Editar produto' : 'Cadastrar produto'; ?>
        </h3>

        <form method="POST">

            <input type="hidden" name="id"
                value="<?php echo $produtoEditar ? (int) $produtoEditar['id'] : 0; ?>">

            <label>Nome do produto</label>
            <input type="text" name="nome" class="form-control"
                value="<?php echo htmlspecialchars($produtoEditar['nome'] ?? ''); ?>"
                required>

            <label>Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"><?php
                echo htmlspecialchars($produtoEditar['descricao'] ?? '');
            ?></textarea>

            <label>Preço</label>
            <input type="number" name="preco" class="form-control"
                step="0.01" min="0"
                value="<?php echo htmlspecialchars($produtoEditar['preco'] ?? ''); ?>"
                required>

            <label>Estoque</label>
            <input type="number" name="estoque" class="form-control"
                min="0"
                value="<?php echo htmlspecialchars($produtoEditar['estoque'] ?? '0'); ?>"
                required>

            <label>Categoria</label>
            <select name="categoria_id" class="form-control" required>

                <option value="">Selecione uma categoria</option>

                <?php foreach ($categorias as $categoria): ?>

                    <option value="<?php echo (int) $categoria['id']; ?>"
                        <?php
                        if (
                            isset($produtoEditar['categoria_id']) &&
                            $produtoEditar['categoria_id'] == $categoria['id']
                        ) {
                            echo 'selected';
                        }
                        ?>>
                        <?php echo htmlspecialchars($categoria['nome']); ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <label>Nome do arquivo da imagem</label>
            <input type="text" name="imagem" class="form-control"
                placeholder="Exemplo: batom.jpg"
                value="<?php echo htmlspecialchars($produtoEditar['imagem'] ?? ''); ?>">

            <button type="submit" class="botao mt-4">
                SALVAR PRODUTO
            </button>

            <?php if ($produtoEditar): ?>
                <a href="admin-produtos.php" class="btn btn-secondary mt-4">
                    CANCELAR
                </a>
            <?php endif; ?>

        </form>

    </div>

    <h2 class="mt-5 mb-4">Produtos cadastrados</h2>

    <div class="table-responsive">

        <table class="table tabela-carrinho">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produto</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($produtos as $produto): ?>

                    <tr>
                        <td><?php echo (int) $produto['id']; ?></td>

                        <td><?php echo htmlspecialchars($produto['nome']); ?></td>

                        <td><?php echo htmlspecialchars($produto['categoria'] ?? 'Sem categoria'); ?></td>

                        <td>
                            R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?>
                        </td>

                        <td><?php echo (int) $produto['estoque']; ?></td>

                        <td>
                            <a href="admin-produtos.php?editar=<?php echo (int) $produto['id']; ?>">
                                Editar
                            </a>

                            |

                            <a href="admin-produtos.php?excluir=<?php echo (int) $produto['id']; ?>"
                                onclick="return confirm('Deseja realmente excluir este produto?');">
                                Excluir
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

                <?php if (empty($produtos)): ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Nenhum produto cadastrado.
                        </td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<footer>
    <p>Hemerich Makeup & Skincare</p>
    <p>ÁREA ADMINISTRATIVA</p>
</footer>

</body>
</html>