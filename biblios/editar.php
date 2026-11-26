<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$consulta = $conexao->prepare("SELECT * FROM tb_livros WHERE id = :id");
$consulta->execute(["id" => $id]);
$livro = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$livro) {
    die("Livro não encontrado. <a href='listar.php'>Voltar para o acervo</a>");
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar livro | Biblios</title>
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
        <p class="subtitulo">Editar livro</p>

        <div class="formulario">
            <h2>Alterar livro</h2>
            <form action="atualizar.php" method="POST">
                <input type="hidden" name="id" value="<?php echo (int) $livro["id"]; ?>">

                <label for="nome">Título do livro:</label>
                <input type="text" id="nome" name="nome"
                       value="<?php echo htmlspecialchars($livro["nome"], ENT_QUOTES, "UTF-8"); ?>"
                       required>

                <label for="autor">Autor(a):</label>
                <input type="text" id="autor" name="autor"
                       value="<?php echo htmlspecialchars($livro["autor"], ENT_QUOTES, "UTF-8"); ?>"
                       required>

                <label for="categoria">Categoria:</label>
                <select id="categoria" name="categoria" required>
                    <option value="">Selecione uma categoria</option>
                    <?php
                    $categorias = ["Romance", "Fantasia", "Ficção científica", "Biografia", "Infantil", "História", "Outros"];
                    foreach ($categorias as $categoria) {
                        $selecionada = $livro["categoria"] === $categoria ? "selected" : "";
                        echo '<option value="' . htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") . '" '
                            . $selecionada . '>' . htmlspecialchars($categoria, ENT_QUOTES, "UTF-8") . '</option>';
                    }
                    ?>
                </select>

                <label for="ano">Ano de publicação:</label>
                <input type="number" id="ano" name="ano" min="0" max="2100"
                       value="<?php echo (int) $livro["ano"]; ?>" required>

                <label for="quantidade">Exemplares disponíveis:</label>
                <input type="number" id="quantidade" name="quantidade" min="0"
                       value="<?php echo (int) $livro["quantidade"]; ?>" required>

                <button type="submit">Salvar alterações</button>
            </form>
        </div>

        <p class="rodape"><a href="listar.php">Voltar para o acervo</a></p>
    </div>
</body>
</html>
