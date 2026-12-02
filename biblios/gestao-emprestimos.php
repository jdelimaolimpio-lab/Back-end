<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$status = $_GET["status"] ?? "todos";

if ($status === "emprestado" || $status === "devolvido") {
    $sql = "SELECT e.leitor_id, e.data_emprestimo, e.data_prevista, e.data_devolucao,
                   e.status, l.nome AS leitor, b.nome AS livro
            FROM tb_emprestimos e
            INNER JOIN tb_leitores l ON l.id = e.leitor_id
            INNER JOIN tb_livros b ON b.id = e.livro_id
            WHERE e.status = :status
            ORDER BY e.data_prevista, e.id DESC";
    $consulta = $conexao->prepare($sql);
    $consulta->execute(["status" => $status]);
} else {
    $sql = "SELECT e.leitor_id, e.data_emprestimo, e.data_prevista, e.data_devolucao,
                   e.status, l.nome AS leitor, b.nome AS livro
            FROM tb_emprestimos e
            INNER JOIN tb_leitores l ON l.id = e.leitor_id
            INNER JOIN tb_livros b ON b.id = e.livro_id
            ORDER BY e.data_prevista, e.id DESC";
    $consulta = $conexao->query($sql);
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de empréstimos | Biblios</title>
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
        <h2>Gestão de empréstimos</h2>

        <?php if (isset($_GET["salvo"])): ?>
            <p class="aviso">Empréstimo registrado com sucesso!</p>
        <?php endif; ?>
        <?php if (isset($_GET["devolvido"])): ?>
            <p class="aviso">Devolução registrada com sucesso!</p>
        <?php endif; ?>

        <form class="busca" action="gestao-emprestimos.php" method="GET">
            <label for="status">Exibir:</label>
            <select id="status" name="status">
                <option value="todos" <?= $status === "todos" ? "selected" : "" ?>>Todos</option>
                <option value="emprestado" <?= $status === "emprestado" ? "selected" : "" ?>>Em aberto</option>
                <option value="devolvido" <?= $status === "devolvido" ? "selected" : "" ?>>Devolvidos</option>
            </select>
            <button type="submit">Filtrar</button>
        </form>

        <table>
            <tr>
                <th>ID do leitor</th>
                <th>Leitor</th>
                <th>Livro</th>
                <th>Data do empréstimo</th>
                <th>Devolução prevista</th>
                <th>Data da devolução</th>
                <th>Status</th>
                <th>Ação</th>
            </tr>
            <?php while ($emprestimo = $consulta->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td><?php echo (int) $emprestimo["leitor_id"]; ?></td>
                <td><?php echo htmlspecialchars($emprestimo["leitor"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["livro"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["data_emprestimo"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["data_prevista"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["data_devolucao"] ?: "—", ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo $emprestimo["status"] === "devolvido" ? "Devolvido" : "Em aberto"; ?></td>
                <td>
                    <?php if ($emprestimo["status"] === "emprestado"): ?>
                        <a href="devolucao.php">Registrar devolução</a>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="emprestimo.php" class="botao">Novo empréstimo</a>
    </div>
</body>
</html>
