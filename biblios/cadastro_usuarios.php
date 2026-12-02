<?php

include "config/conexao.php";

$nome = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";
$senha = $_POST["senha"] ?? "";

$senha = password_hash($senha, PASSWORD_DEFAULT);

$sql = "SELECT * FROM usuarios WHERE email = :email";
$consulta = $conexao->prepare($sql);
$consulta->execute(["email" => $email]);

if ($consulta->rowCount() > 0) {
    echo "Erro: este e-mail já está cadastrado.";
} else {
    $sql = "INSERT INTO usuarios (nome, email, senha)
            VALUES (:nome, :email, :senha)";
    $inserir = $conexao->prepare($sql);

    if ($inserir->execute([
        "nome" => $nome,
        "email" => $email,
        "senha" => $senha
    ])) {
        echo "Usuário cadastrado com sucesso!";
        echo "<br><a href='login.html'>Fazer login</a>";
    } else {
        echo "Erro ao cadastrar usuário.";
    }
}

?>
