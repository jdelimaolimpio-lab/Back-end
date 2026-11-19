<?php
session_start();
include "config/conexao.php";

$email = $_POST["email"];
$senha = $_POST["senha"];

$sql = "SELECT * FROM usuarios WHERE email = '$email'";
$resultado = $conexao->query($sql);

if ($resultado->rowCount() > 0) {
    $usuario = $resultado->fetch(PDO::FETCH_ASSOC);
    
    if (password_verify($senha, $usuario['senha'])) {
        $_SESSION["usuario"] = $usuario['nome'];
        header("Location: index.php");
        exit;
    } else {
        echo "Senha incorreta! <br><a href='login.html'>Tentar novamente</a>";
    }
} else {
    echo "Usuário não encontrado! <br><a href='login.html'>Tentar novamente</a>";
}
?>