<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_pets.php");
    exit;
}

$consulta = $conexao->prepare("DELETE FROM pets WHERE id = ?");

if ($consulta->execute([$id])) {
    header("Location: listar_pets.php?sucesso=exclusao");
    exit;
}

echo "Erro ao excluir pet. <a href='listar_pets.php'>Voltar à lista</a>";

?>
