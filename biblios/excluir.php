<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

try {
    $sql = "DELETE FROM tb_livros WHERE id = :id";
    $excluir = $conexao->prepare($sql);
    $excluir->execute(["id" => $id]);
    echo "Livro excluído com sucesso!";
} catch (PDOException $erro) {
    echo "Não foi possível excluir este livro. Ele pode ter empréstimos registrados.";
}

echo "<br><a href='listar.php'>Voltar para o acervo</a>";

?>
