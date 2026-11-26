<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

try {
    $sql = "DELETE FROM tb_leitores WHERE id = :id";
    $excluir = $conexao->prepare($sql);
    $excluir->execute(["id" => $id]);
    echo "Leitor excluído com sucesso!";
} catch (PDOException $erro) {
    echo "Não foi possível excluir este leitor. Ele pode ter empréstimos registrados.";
}

echo "<br><a href='gestao-leitores.php'>Voltar para a lista</a>";

?>
