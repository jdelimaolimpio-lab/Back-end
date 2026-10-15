<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

$palpite = filter_input(INPUT_POST, 'palpite', FILTER_VALIDATE_INT);
if ($palpite === false || $palpite === null || $palpite < 1 || $palpite > 10) {
    $mensagem = 'Digite um número válido de 1 a 10.';
    $classe = 'aviso';
} else {
    if (!isset($_SESSION['numero_secreto'])) {
        $_SESSION['numero_secreto'] = random_int(1, 10);
    }

    $numero = $_SESSION['numero_secreto'];
    if ($palpite === $numero) {
        $mensagem = '🎉 Acertou! O número era ' . $numero . '.';
        $classe = 'acertou';
        unset($_SESSION['numero_secreto']);
    } elseif ($palpite < $numero) {
        $mensagem = '⬆️ O número é maior.';
        $classe = 'aviso';
    } else {
        $mensagem = '⬇️ O número é menor.';
        $classe = 'aviso';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Sua Bet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>🎯 Acerte o número</h1>
        <p class="resultado <?php echo $classe; ?>"><?php echo htmlspecialchars($mensagem, ENT_QUOTES, 'UTF-8'); ?></p>
        <a class="botao" href="index.html">Tentar novamente</a>
    </main>
</body>
</html>
