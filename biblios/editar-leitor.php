<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$consulta = $conexao->prepare("SELECT * FROM tb_leitores WHERE id = :id");
$consulta->execute(["id" => $id]);
$leitor = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$leitor) {
    die("Leitor não encontrado. <a href='gestao-leitores.php'>Voltar para a lista</a>");
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar leitor | Biblios</title>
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

    <div class="container">
        <h1>Biblios</h1>
        <p class="subtitulo">Editar leitor</p>

        <div class="formulario">
            <h2>Alterar leitor</h2>
            <?php if (isset($_GET["erro"]) && $_GET["erro"] === "duplicado"): ?>
                <p class="aviso erro">Este e-mail ou CPF já está cadastrado para outro leitor.</p>
            <?php endif; ?>
            <form action="atualizar-leitor.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int) $leitor["id"]; ?>">

                <label for="nome">Nome completo:</label>
                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($leitor["nome"], ENT_QUOTES, "UTF-8"); ?>"
                       required>

                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email"
                       value="<?php echo htmlspecialchars($leitor["email"], ENT_QUOTES, "UTF-8"); ?>"
                       required>

                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" inputmode="numeric" maxlength="14"
                       placeholder="000.000.000-00"
                       value="<?php echo htmlspecialchars($leitor["cpf"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                       required>

                <label for="telefone">Telefone:</label>
                <input type="tel" id="telefone" name="telefone" maxlength="30"
                       value="<?php echo htmlspecialchars($leitor["telefone"] ?? "", ENT_QUOTES, "UTF-8"); ?>">

                <button type="submit">Salvar alterações</button>
            </form>
        </div>

        <p class="rodape"><a href="gestao-leitores.php">Voltar para a lista</a></p>
    </div>
</body>
</html>
