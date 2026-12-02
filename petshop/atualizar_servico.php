<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: listar_servicos.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$preco = $_POST["preco"] ?? "";
$data = $_POST["data"] ?? "";
$horario = $_POST["horario"] ?? "";

if (
    !$id ||
    $nome === "" ||
    $descricao === "" ||
    !is_numeric($preco) ||
    (float)$preco < 0.01 ||
    $data === "" ||
    $horario === ""
) {
    die("Dados inválidos. <a href='listar_servicos.php'>Voltar à lista</a>");
}

$sql = "UPDATE servicos SET nome = ?, descricao = ?, preco = ?, `data` = ?, horario = ?
        WHERE id = ?";
$consulta = $conexao->prepare($sql);

if ($consulta->execute([$nome, $descricao, $preco, $data, $horario, $id])) {
    header("Location: listar_servicos.php?sucesso=atualizacao");
    exit;
}

echo "Erro ao atualizar serviço. <a href='listar_servicos.php'>Voltar à lista</a>";

?>
