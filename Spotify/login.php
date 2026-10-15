<?php

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: login.html');
    exit;
}

$email = trim($_POST['email']);
$senha = $_POST['senha'];
$arquivo = __DIR__ . '/usuarios.txt';


$usuarios = file($arquivo, FILE_IGNORE_NEW_LINES);
if ($usuarios == false) {
    $usuarios = array();
}


foreach ($usuarios as $usuario) {
    $dados = explode('|', $usuario);
    if (isset($dados[2]) && $dados[1] == $email && password_verify($senha, $dados[2])) {
        echo 'Olá, ' . htmlspecialchars($dados[0]) . '! Login realizado. <a href="inicio.html">Início</a>';
        exit;
    }
}

echo 'E-mail ou senha incorretos. <a href="login.html">Tentar novamente</a>';
?>