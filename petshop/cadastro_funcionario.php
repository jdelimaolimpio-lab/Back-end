<?php

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastro_funcionario.html");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($nome === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
    die("Dados inválidos. <a href='cadastro_funcionario.html'>Tentar novamente</a>");
}

$sql = "SELECT * FROM funcionarios WHERE email = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$email]);
$resultado = $consulta;

if ($resultado->rowCount() > 0) {
    echo "Erro: este e-mail já está cadastrado. <a href='cadastro_funcionario.html'>Voltar</a>";
} else {
    $senha = password_hash($senha, PASSWORD_DEFAULT);

    $sql = "INSERT INTO funcionarios (nome, email, senha) VALUES (?, ?, ?)";
    $consulta = $conexao->prepare($sql);

    if ($consulta->execute([$nome, $email, $senha])) {
        echo "Funcionário cadastrado com sucesso! <a href='login.html'>Fazer login</a>";
    } else {
        echo "Erro ao cadastrar funcionário. <a href='cadastro_funcionario.html'>Tentar novamente</a>";
    }
}

?>
