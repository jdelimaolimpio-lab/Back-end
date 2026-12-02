<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: listar_pets.php");
    exit;
}

$resultado = $conexao->prepare("SELECT * FROM pets WHERE id = ?");
$resultado->execute([$id]);
$pet = $resultado->fetch(PDO::FETCH_ASSOC);

if (!$pet) {
    header("Location: listar_pets.php");
    exit;
}

$especies = ["Cachorro", "Gato", "Ave", "Roedor", "Outro"];
$sexos = ["Macho", "Fêmea"];

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar pet | Bicho Bom</title>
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
            <a href="listar_pets.php">Pets</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <div class="formulario">
            <p class="eyebrow">FICHA DO PET</p>
            <h1>Editar cadastro</h1>

            <form action="atualizar_pet.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)$pet["id"] ?>">
                <input type="hidden" name="foto_atual"
                       value="<?= htmlspecialchars($pet["foto"] ?? "", ENT_QUOTES, "UTF-8") ?>">

                <label for="nome">Nome do pet</label>
                <input type="text" id="nome" name="nome" maxlength="100"
                       value="<?= htmlspecialchars($pet["nome"], ENT_QUOTES, "UTF-8") ?>" required>

                <label for="dono">Dono (nome do cliente)</label>
                <input type="text" id="dono" name="dono" maxlength="100"
                       value="<?= htmlspecialchars($pet["dono"], ENT_QUOTES, "UTF-8") ?>" required>

                <div class="duas-colunas">
                    <div>
                        <label for="especie">Espécie</label>
                        <select id="especie" name="especie" required>
                            <?php foreach ($especies as $especie) { ?>
                                <option value="<?= htmlspecialchars($especie, ENT_QUOTES, "UTF-8") ?>"
                                    <?= $pet["especie"] === $especie ? "selected" : "" ?>>
                                    <?= htmlspecialchars($especie, ENT_QUOTES, "UTF-8") ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label for="sexo">Sexo</label>
                        <select id="sexo" name="sexo" required>
                            <?php foreach ($sexos as $sexo) { ?>
                                <option value="<?= htmlspecialchars($sexo, ENT_QUOTES, "UTF-8") ?>"
                                    <?= $pet["sexo"] === $sexo ? "selected" : "" ?>>
                                    <?= htmlspecialchars($sexo, ENT_QUOTES, "UTF-8") ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <label for="raca">Raça</label>
                <input type="text" id="raca" name="raca" maxlength="100"
                       value="<?= htmlspecialchars($pet["raca"], ENT_QUOTES, "UTF-8") ?>" required>

                <label for="idade">Idade (anos)</label>
                <input type="number" id="idade" name="idade" min="0"
                       value="<?= (int)$pet["idade"] ?>" required>

                <?php if ($pet["foto"]) { ?>
                    <p>Foto atual</p>
                    <img class="foto-pet grande" src="uploads/<?= rawurlencode($pet["foto"]) ?>"
                         alt="Foto de <?= htmlspecialchars($pet["nome"], ENT_QUOTES, "UTF-8") ?>">
                <?php } ?>

                <label for="foto">Nova foto (opcional; até 2 MB)</label>
                <input type="file" id="foto" name="foto"
                       accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif">

                <button type="submit">Salvar alterações</button>
            </form>
        </div>

        <a class="link-voltar" href="listar_pets.php">Voltar à lista</a>
    </main>
</body>
</html>
