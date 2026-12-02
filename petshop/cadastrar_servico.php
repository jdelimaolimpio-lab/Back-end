<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastrar_servico.html");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$descricao = trim($_POST["descricao"] ?? "");
$preco = $_POST["preco"] ?? "";
$data = $_POST["data"] ?? "";
$horario = $_POST["horario"] ?? "";

if (
    $nome === "" ||
    $descricao === "" ||
    !is_numeric($preco) ||
    (float)$preco < 0.01 ||
    $data === "" ||
    $horario === ""
) {
    die("Preencha todos os campos corretamente. <a href='cadastrar_servico.html'>Voltar</a>");
}

$sql = "INSERT INTO servicos(nome, descricao, preco, `data`, horario)
        VALUES (?, ?, ?, ?, ?)";
$consulta = $conexao->prepare($sql);

if ($consulta->execute([$nome, $descricao, $preco, $data, $horario])) {
    header("Location: listar_servicos.php?sucesso=cadastro");
    exit;
}

echo "Erro ao cadastrar serviço. <a href='cadastrar_servico.html'>Tentar novamente</a>";

?>
