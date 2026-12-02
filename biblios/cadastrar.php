<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$nome = $_POST["nome"] ?? "";
$autor = $_POST["autor"] ?? "";
$categoria = $_POST["categoria"] ?? "";
$ano = $_POST["ano"] ?? "";
$quantidade = $_POST["quantidade"] ?? "";

$nomeImagem = null;

if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {
    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"];
    $extensao = strtolower(pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas)) {
        die("Formato não permitido. Use JPG, PNG ou WEBP.");
    }

    if ($_FILES["imagem"]["size"] > 2 * 1024 * 1024) {
        die("Imagem muito grande.");
    }

    $nomeImagem = uniqid("livro_") . "." . $extensao;
    move_uploaded_file($_FILES["imagem"]["tmp_name"], "uploads/" . $nomeImagem);
}

$sql = "INSERT INTO tb_livros (nome, autor, categoria, ano, quantidade, imagem)
        VALUES (:nome, :autor, :categoria, :ano, :quantidade, :imagem)";
$inserir = $conexao->prepare($sql);

if ($inserir->execute([
    "nome" => $nome,
    "autor" => $autor,
    "categoria" => $categoria,
    "ano" => $ano,
    "quantidade" => $quantidade,
    "imagem" => $nomeImagem
])) {
    echo "Livro cadastrado com sucesso!";
    echo "<br><a href='listar.php'>Ver acervo</a>";
} else {
    echo "Erro ao cadastrar livro.";
}

?>
