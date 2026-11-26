<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblios</title>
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
        <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION["usuario"], ENT_QUOTES, "UTF-8"); ?>!</h2>
        <p>Você está conectado ao sistema da biblioteca.</p>

        <a href="cadastrar.html" class="botao">Cadastrar livro</a>
        <a href="listar.php" class="botao">Listar livros</a>
        <a href="leitor.html" class="botao">Cadastrar leitor</a>
        <a href="gestao-leitores.php" class="botao">Gestão de leitores</a>
        <a href="emprestimo.php" class="botao">Novo empréstimo</a>
        <a href="gestao-emprestimos.php" class="botao">Gestão de empréstimos</a>
        <a href="devolucao.php" class="botao">Devolução</a>
        <a href="logout.php" class="botao">Sair</a>
    </div>
</body>
</html>
