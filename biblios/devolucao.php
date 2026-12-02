<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

    if (!$id) {
        $erro = "Empréstimo inválido.";
    } else {
        try {
            $conexao->beginTransaction();

            $consulta = $conexao->prepare(
                "SELECT livro_id, status FROM tb_emprestimos WHERE id = :id FOR UPDATE"
            );
            $consulta->execute(["id" => $id]);
            $emprestimo = $consulta->fetch(PDO::FETCH_ASSOC);

            if (!$emprestimo || $emprestimo["status"] !== "emprestado") {
                $conexao->rollBack();
                $erro = "Este empréstimo já foi devolvido ou não foi encontrado.";
            } else {
                $devolver = $conexao->prepare(
                    "UPDATE tb_emprestimos
                     SET status = 'devolvido', data_devolucao = CURDATE()
                     WHERE id = :id AND status = 'emprestado'"
                );
                $devolver->execute(["id" => $id]);

                if ($devolver->rowCount() !== 1) {
                    $conexao->rollBack();
                    $erro = "Não foi possível registrar a devolução.";
                } else {
                    $liberar = $conexao->prepare(
                        "UPDATE tb_livros SET quantidade = quantidade + 1 WHERE id = :id"
                    );
                    $liberar->execute(["id" => $emprestimo["livro_id"]]);
                    $conexao->commit();

                    header("Location: gestao-emprestimos.php?devolvido=1");
                    exit;
                }
            }
        } catch (PDOException $erroBanco) {
            if ($conexao->inTransaction()) {
                $conexao->rollBack();
            }
            $erro = "Não foi possível registrar a devolução.";
        }
    }
}

$sql = "SELECT e.id, e.leitor_id, e.data_emprestimo, e.data_prevista,
               l.nome AS leitor, b.nome AS livro
        FROM tb_emprestimos e
        INNER JOIN tb_leitores l ON l.id = e.leitor_id
        INNER JOIN tb_livros b ON b.id = e.livro_id
        WHERE e.status = 'emprestado'
        ORDER BY e.data_prevista, e.id";
$consulta = $conexao->query($sql);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Devolução | Biblios</title>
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
        <h2>Registrar devolução</h2>
        <?php if ($erro !== ""): ?>
            <p class="aviso erro"><?php echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8"); ?></p>
        <?php endif; ?>

        <table>
            <tr>
                <th>ID do leitor</th>
                <th>Leitor</th>
                <th>Livro</th>
                <th>Data do empréstimo</th>
                <th>Devolução prevista</th>
                <th>Ação</th>
            </tr>
            <?php while ($emprestimo = $consulta->fetch(PDO::FETCH_ASSOC)) { ?>
            <tr>
                <td><?php echo (int) $emprestimo["leitor_id"]; ?></td>
                <td><?php echo htmlspecialchars($emprestimo["leitor"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["livro"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["data_emprestimo"], ENT_QUOTES, "UTF-8"); ?></td>
                <td><?php echo htmlspecialchars($emprestimo["data_prevista"], ENT_QUOTES, "UTF-8"); ?></td>
                <td>
                    <form class="acao-form" action="devolucao.php" method="POST"
                          onsubmit="return confirm('Confirmar a devolução deste livro?')">
                        <input type="hidden" name="id" value="<?php echo (int) $emprestimo["id"]; ?>">
                        <button type="submit">Registrar devolução</button>
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>

        <br>
        <a href="gestao-emprestimos.php" class="botao">Voltar para os empréstimos</a>
    </div>
</body>
</html>
