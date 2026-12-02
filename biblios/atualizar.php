<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = $_POST["id"] ?? "";
$nome = $_POST["nome"] ?? "";
$autor = $_POST["autor"] ?? "";
$categoria = $_POST["categoria"] ?? "";
$ano = $_POST["ano"] ?? "";
$quantidade = $_POST["quantidade"] ?? "";

$sql = "UPDATE tb_livros SET
        nome = :nome,
        autor = :autor,
        categoria = :categoria,
        ano = :ano,
        quantidade = :quantidade
        WHERE id = :id";

$atualizar = $conexao->prepare($sql);

if ($atualizar->execute([
    "nome" => $nome,
    "autor" => $autor,
    "categoria" => $categoria,
    "ano" => $ano,
    "quantidade" => $quantidade,
    "id" => $id
])) {
    echo "Livro atualizado com sucesso!";
} else {
    echo "Erro ao atualizar livro.";
}

echo "<br><a href='listar.php'>Voltar para o acervo</a>";

?>
