<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nome = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";
$cpf = preg_replace("/\D/", "", $_POST["cpf"] ?? "");
$telefone = $_POST["telefone"] ?? "";

if (!$id || $nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($cpf) !== 11) {
    die("Confira os dados do leitor. <a href='gestao-leitores.php'>Voltar</a>");
}

$sql = "UPDATE tb_leitores SET
        nome = :nome,
        email = :email,
        cpf = :cpf,
        telefone = :telefone
        WHERE id = :id";
$atualizar = $conexao->prepare($sql);

try {
    $atualizar->execute([
        "nome" => $nome,
        "email" => $email,
        "cpf" => $cpf,
        "telefone" => $telefone,
        "id" => $id
    ]);

    echo "Leitor atualizado com sucesso!";
} catch (PDOException $erro) {
    echo "Erro: este e-mail ou CPF já está cadastrado.";
}

echo "<br><a href='gestao-leitores.php'>Voltar para a lista</a>";

?>
