<?php

session_start();

if (substr(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), -1) === "/") {
    $_SESSION = [];
    session_destroy();
    header("Location: login.html");
    exit;
}

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bicho Bom | Painel</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="container painel">
        <img class="logo-painel" src="logo.png" alt="Logo Bicho Bom">

        <h1>Bicho Bom</h1>
        <h2>Bem-vindo, <?= htmlspecialchars($_SESSION["usuario"], ENT_QUOTES, "UTF-8"); ?>!</h2>
        <p>Você está conectado ao sistema do pet shop.</p>

        <nav class="atalhos">
            <a class="cartao" href="cadastrar_servico.html">Cadastrar serviço</a>
            <a class="cartao" href="listar_servicos.php">Listar serviços</a>
            <a class="cartao" href="cadastrar_pet.html">Cadastrar pet</a>
            <a class="cartao" href="listar_pets.php">Listar pets</a>
            <a class="cartao" href="sobre.html">Sobre</a>
            <a class="cartao" href="logout.php">Sair</a>
        </nav>
    </main>
</body>
</html>
