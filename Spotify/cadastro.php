<?php


if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: cadastro.html');
    exit;
}

$nome = trim($_POST['nome']);
$email = trim($_POST['email']);
$senha = $_POST['senha'];
$data = $_POST['date_nascimento'];
$arquivo = __DIR__ . '/usuarios.txt';


$usuarios = file($arquivo, FILE_IGNORE_NEW_LINES);
if ($usuarios == false) {
    $usuarios = array();
}

foreach ($usuarios as $usuario) {
    $dados = explode('|', $usuario);
    if (isset($dados[1]) && $dados[1] == $email) {
        die('Este e-mail já está cadastrado. <a href="login.html">Entrar</a>');
    }
}

$senhaProtegida = password_hash($senha, PASSWORD_DEFAULT);
$linha = str_replace('|', '', $nome) . "|$email|$senhaProtegida|$data" . PHP_EOL;
file_put_contents($arquivo, $linha, FILE_APPEND);

echo 'Conta criada! <a href="login.html">Faça login</a>';
?>