<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_servicos.php");
    exit;
}

$resultado = $conexao->prepare("SELECT * FROM servicos WHERE id = ?");
$resultado->execute([$id]);
$servico = $resultado->fetch(PDO::FETCH_ASSOC);

if (!$servico) {
    header("Location: listar_servicos.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar serviço | Bicho Bom</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="topo">
        <a class="marca" href="index.php">
            <img src="logo.png" alt="">
            <span>Bicho Bom</span>
        </a>
        <nav>
            <a href="index.php">Painel</a>
            <a href="listar_servicos.php">Serviços</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <div class="formulario">
            <p class="eyebrow">AGENDA DO PET SHOP</p>
            <h1>Editar serviço</h1>

            <form action="atualizar_servico.php" method="POST">
                <input type="hidden" name="id" value="<?= (int)$servico["id"] ?>">

                <label for="nome">Nome do serviço</label>
                <input type="text" id="nome" name="nome" maxlength="100"
                       value="<?= htmlspecialchars($servico["nome"], ENT_QUOTES, "UTF-8") ?>" required>

                <label for="descricao">Descrição</label>
                <input type="text" id="descricao" name="descricao" maxlength="255"
                       value="<?= htmlspecialchars($servico["descricao"], ENT_QUOTES, "UTF-8") ?>" required>

                <label for="preco">Preço (R$)</label>
                <input type="number" id="preco" name="preco" min="0.01" step="0.01"
                       value="<?= htmlspecialchars($servico["preco"], ENT_QUOTES, "UTF-8") ?>" required>

                <div class="duas-colunas">
                    <div>
                        <label for="data">Data</label>
                        <input type="date" id="data" name="data"
                               value="<?= htmlspecialchars($servico["data"], ENT_QUOTES, "UTF-8") ?>" required>
                    </div>
                    <div>
                        <label for="horario">Horário</label>
                        <input type="time" id="horario" name="horario"
                               value="<?= htmlspecialchars(substr($servico["horario"], 0, 5), ENT_QUOTES, "UTF-8") ?>" required>
                    </div>
                </div>

                <button type="submit">Salvar alterações</button>
            </form>
        </div>

        <a class="link-voltar" href="listar_servicos.php">Voltar à lista</a>
    </main>
</body>
</html>
