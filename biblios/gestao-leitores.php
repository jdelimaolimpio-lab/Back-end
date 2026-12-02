<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$pesquisa = $_GET["pesquisa"] ?? "";
$termoPesquisa = "%" . $pesquisa . "%";

$sql = "SELECT * FROM tb_leitores
        WHERE nome LIKE :pesquisa
        OR email LIKE :pesquisa
        OR cpf LIKE :pesquisa
        ORDER BY id ASC";

$consulta = $conexao->prepare($sql);
$consulta->execute(["pesquisa" => $termoPesquisa]);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de leitores | Biblios</title>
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
        <h2>Gestão de leitores</h2>

        <?php if (isset($_GET["salvo"])): ?>
            <p class="aviso">Leitor cadastrado com sucesso!</p>
        <?php endif; ?>
        <?php if (isset($_GET["atualizado"])): ?>
            <p class="aviso">Leitor atualizado com sucesso!</p>
        <?php endif; ?>
        <?php if (isset($_GET["excluido"])): ?>
            <p class="aviso">Leitor excluído com sucesso!</p>
        <?php endif; ?>
        <?php if (($_GET["erro"] ?? "") === "email"): ?>
            <p class="aviso erro">Este e-mail já está cadastrado.</p>
        <?php endif; ?>
        <?php if (($_GET["erro"] ?? "") === "cpf"): ?>
            <p class="aviso erro">Este CPF já está cadastrado.</p>
        <?php endif; ?>
        <?php if (($_GET["erro"] ?? "") === "emprestimo"): ?>
            <p class="aviso erro">Este leitor tem empréstimos registrados e não pode ser excluído.</p>
        <?php endif; ?>

        <form class="busca" action="gestao-leitores.php" method="GET">
            <input type="text" name="pesquisa" placeholder="Digite o nome, e-mail ou CPF"
                   value="<?= htmlspecialchars($pesquisa, ENT_QUOTES, "UTF-8") ?>">
            <button type="submit">Pesquisar</button>
            <a href="gestao-leitores.php">Limpar</a>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>CPF</th>
                <th>Telefone</th>
                <th>Ação</th>
            </tr>
            <?php while ($leitor = $consulta->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td><?php echo (int) $leitor["id"]; ?></td>
                <td><?php echo htmlspecialchars($leitor["nome"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($leitor["email"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($leitor["cpf"] ?: "—", ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($leitor["telefone"] ?: "—", ENT_QUOTES, "UTF-8"); ?></td>
                <td class="acoes-tabela">
                    <a href="editar-leitor.php?id=<?php echo (int) $leitor["id"]; ?>">Editar</a>
                    |
                    <a href="excluir-leitor.php?id=<?php echo (int) $leitor["id"]; ?>"
                       onclick="return confirm('Excluir este leitor?')">Excluir</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="leitor.html" class="botao">Cadastrar leitor</a>
    </div>
</body>
</html>
