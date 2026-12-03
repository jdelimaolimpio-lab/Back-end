<?php

include "config/conexao.php"; // Carrega a conexão com o banco de dados.

// $_POST recebe os valores enviados pelo formulário de cadastro.
$nome = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

// password_hash protege a senha; PASSWORD_DEFAULT escolhe o algoritmo recomendado pelo PHP.
$senha = password_hash($senha, PASSWORD_DEFAULT);

$sql = "SELECT * FROM usuarios WHERE email = '$email'";

$resultado = $conexao->query($sql); // query() executa a consulta que procura o e-mail no banco.

// rowCount() conta os registros encontrados; if/else escolhe o caminho conforme o resultado.
if ($resultado->rowCount() > 0) {
    // echo mostra a mensagem na página.
    echo "Erro: este e-mail já está cadastrado.";
} else {
    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES ('$nome', '$email', '$senha')";

    if ($conexao->query($sql)) { // Executa o INSERT e verifica se o cadastro foi salvo.
        echo "Usuário cadastrado com sucesso!";
        echo "<br><a href='login.html'>Fazer login</a>";
    } else {
        echo "Erro ao cadastrar usuário";
    }
}

?>
