<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";
$termoPesquisa = "%" . $pesquisa . "%";

$sql = "SELECT * FROM tb_livros
        WHERE nome LIKE :pesquisa OR autor LIKE :pesquisa
        ORDER BY id ASC";

$consulta = $conexao->prepare($sql);
$consulta->execute(["pesquisa" => $termoPesquisa]);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo de livros | Biblios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="topo">
        <a class="marca" href="index.php">B</a>
        <h1>Biblios</h1>
        <nav>
            <a href="index.php">Painel</a>
            <a href="listar.php">Acervo</a>
            <a href="cadastrar.html">Adicionar livro</a>
            <a href="gestao-leitores.php">Leitores</a>
            <a href="leitor.html">Cadastrar leitor</a>
            <a href="gestao-emprestimos.php">Empréstimos</a>
            <a href="emprestimo.php">Novo empréstimo</a>
            <a href="devolucao.php">Devolução</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <div class="container container-largo">
        <h2>Acervo de livros</h2>

        <?php if (isset($_GET["salvo"])): ?>
            <p class="aviso">Livro cadastrado com sucesso!</p>
        <?php endif; ?>
        <?php if (isset($_GET["atualizado"])): ?>
            <p class="aviso">Livro atualizado com sucesso!</p>
        <?php endif; ?>
        <?php if (isset($_GET["excluido"])): ?>
            <p class="aviso">Livro excluído com sucesso!</p>
        <?php endif; ?>
        <?php if (($_GET["erro"] ?? "") === "emprestimo"): ?>
            <p class="aviso erro">Este livro tem empréstimos registrados e não pode ser excluído.</p>
        <?php endif; ?>

        <form class="busca" action="listar.php" method="GET">
            <input type="text" name="pesquisa" placeholder="Digite o título ou autor do livro"
                   value="<?= htmlspecialchars($pesquisa, ENT_QUOTES, "UTF-8") ?>">
            <button type="submit">Pesquisar</button>
            <a href="listar.php">Limpar</a>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Capa</th>
                <th>Título</th>
                <th>Autor(a)</th>
                <th>Categoria</th>
                <th>Ano</th>
                <th>Exemplares disponíveis</th>
                <th>Ação</th>
            </tr>
            <?php while ($livro = $consulta->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td><?php echo (int) $livro["id"]; ?></td>
                <td>
                    <?php if ($livro["imagem"]): ?>
                        <img class="capa" src="uploads/<?= rawurlencode($livro["imagem"]) ?>"
                             alt="Capa de <?= htmlspecialchars($livro["nome"], ENT_QUOTES, "UTF-8") ?>">
                    <?php else: ?>
                        <span class="sem-capa">Sem capa</span>
                    <?php endif; ?>
                </td>
                <td><?php echo htmlspecialchars($livro["nome"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($livro["autor"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($livro["categoria"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo (int) $livro["ano"]; ?></td>
                <td><?php echo (int) $livro["quantidade"]; ?></td>
                <td class="acoes-tabela">
                    <a href="editar.php?id=<?php echo (int) $livro["id"]; ?>">Editar</a>
                    |
                    <a href="excluir.php?id=<?php echo (int) $livro["id"]; ?>"
                       onclick="return confirm('Excluir este livro?')">Excluir</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="cadastrar.html" class="botao">Voltar para o cadastro</a>
    </div>
</body>
</html>
