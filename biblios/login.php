<?php

session_start();
include "config/conexao.php";

$email = $_POST["email"] ?? "";
$senha = $_POST["senha"] ?? "";

$sql = "SELECT * FROM usuarios WHERE email = :email";
$consulta = $conexao->prepare($sql);
$consulta->execute(["email" => $email]);

if ($consulta->rowCount() > 0) {
    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (password_verify($senha, $usuario["senha"])) {
        session_regenerate_id(true);
        $_SESSION["usuario_id"] = (int) $usuario["id"];
        $_SESSION["usuario"] = $usuario["nome"];
        header("Location: index.php");
        exit;
    } else {
        echo "Senha incorreta! <br><a href='login.html'>Tentar novamente</a>";
    }
} else {
    echo "Usuário não encontrado! <br><a href='login.html'>Tentar novamente</a>";
}

?>
