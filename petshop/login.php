<?php

session_start();
include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

$sql = "SELECT * FROM funcionarios WHERE email = ?";
$consulta = $conexao->prepare($sql);
$consulta->execute([$email]);
$resultado = $consulta;

if ($resultado->rowCount() > 0) {
    $usuario = $resultado->fetch(PDO::FETCH_ASSOC);

    if (password_verify($senha, $usuario["senha"])) {
        session_regenerate_id(true);
        $_SESSION["usuario"] = $usuario["nome"];
        header("Location: index.php");
        exit;
    }
}

echo "E-mail ou senha incorretos. <a href='login.html'>Tentar novamente</a>";

?>
