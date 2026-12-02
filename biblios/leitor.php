<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$nome = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";
$cpf = preg_replace("/\D/", "", $_POST["cpf"] ?? "");
$telefone = $_POST["telefone"] ?? "";

if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($cpf) !== 11) {
    die("Informe o nome, um e-mail válido e um CPF com 11 dígitos. <a href='leitor.html'>Voltar</a>");
}

$sql = "SELECT id FROM tb_leitores WHERE email = :email";
$consulta = $conexao->prepare($sql);
$consulta->execute(["email" => $email]);

if ($consulta->rowCount() > 0) {
    echo "Erro: este e-mail já está cadastrado.";
    echo "<br><a href='gestao-leitores.php'>Voltar para a lista</a>";
    exit;
}

$sql = "SELECT id FROM tb_leitores WHERE cpf = :cpf";
$consulta = $conexao->prepare($sql);
$consulta->execute(["cpf" => $cpf]);

if ($consulta->rowCount() > 0) {
    echo "Erro: este CPF já está cadastrado.";
    echo "<br><a href='gestao-leitores.php'>Voltar para a lista</a>";
    exit;
}

$sql = "INSERT INTO tb_leitores (nome, email, cpf, telefone)
        VALUES (:nome, :email, :cpf, :telefone)";
$inserir = $conexao->prepare($sql);

if ($inserir->execute([
    "nome" => $nome,
    "email" => $email,
    "cpf" => $cpf,
    "telefone" => $telefone
])) {
    echo "Leitor cadastrado com sucesso!";
    echo "<br><a href='gestao-leitores.php'>Ver leitores</a>";
} else {
    echo "Erro ao cadastrar leitor.";
}

?>
