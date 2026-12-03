<?php

session_start(); // Inicia ou recupera a sessão para saber qual usuário está conectado.

// isset verifica se a sessão contém um usuário; se não, a pessoa ainda não fez login.
if (!isset($_SESSION["usuario"])) {
    // header envia o redirecionamento para a página de login.
    header("Location: login.html");
    // exit encerra este arquivo para que a página protegida não seja exibida.
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Estoque Fácil</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Estoque Fácil</h1>

        <!-- echo exibe na página o nome guardado na sessão. -->
        <h2>Bem-vindo, <?php echo $_SESSION["usuario"]; ?>!</h2>

        <p>Você está conectado ao sistema.</p>

        <a href="cadastrar.html">Cadastrar produto</a>

        <br><br>

        <a href="listar.php">Listar produtos</a>

        <br><br>

        <a href="logout.php">🏃‍♀️‍➡️Sair</a>

    </div>
</body>
</html>
