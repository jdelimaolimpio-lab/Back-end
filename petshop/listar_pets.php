<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

$sql = "SELECT * FROM pets WHERE nome LIKE ? OR dono LIKE ? ORDER BY nome";
$consulta = $conexao->prepare($sql);
$consulta->execute(["%$pesquisa%", "%$pesquisa%"]);
$resultado = $consulta;

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pets | Bicho Bom</title>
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
            <a href="cadastrar_pet.html">Novo pet</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <div class="cabecalho-lista">
            <div>
                <p class="eyebrow">PACIENTES</p>
                <h1>Pets cadastrados</h1>
            </div>
            <a class="botao" href="cadastrar_pet.html">Cadastrar pet</a>
        </div>

        <?php if (isset($_GET["sucesso"])) { ?>
            <p class="alerta">Cadastro atualizado com sucesso.</p>
        <?php } ?>

        <form class="busca" action="listar_pets.php" method="GET">
            <input type="search" name="pesquisa"
                   value="<?= htmlspecialchars($pesquisa, ENT_QUOTES, "UTF-8") ?>"
                   placeholder="Buscar por pet ou tutor">
            <button type="submit">Buscar</button>
            <a href="listar_pets.php">Limpar</a>
        </form>

        <div class="tabela-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nome</th>
                        <th>Dono</th>
                        <th>Espécie</th>
                        <th>Raça</th>
                        <th>Sexo</th>
                        <th>Idade</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($pet = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                        <tr>
                            <td>
                                <?php if ($pet["foto"]) { ?>
                                    <img class="foto-pet"
                                         src="uploads/<?= rawurlencode($pet["foto"]) ?>"
                                         alt="Foto de <?= htmlspecialchars($pet["nome"], ENT_QUOTES, "UTF-8") ?>">
                                <?php } else { ?>
                                    <span class="sem-foto">Sem foto</span>
                                <?php } ?>
                            </td>
                            <td><?= htmlspecialchars($pet["nome"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($pet["dono"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($pet["especie"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($pet["raca"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($pet["sexo"], ENT_QUOTES, "UTF-8") ?></td>
                            <td>
                                <?= (int)$pet["idade"] ?>
                                <?= (int)$pet["idade"] === 1 ? "ano" : "anos" ?>
                            </td>
                            <td class="acoes">
                                <a href="editar_pet.php?id=<?= (int)$pet["id"] ?>">Editar</a>
                                <a class="perigo"
                                   href="excluir_pet.php?id=<?= (int)$pet["id"] ?>"
                                   onclick="return confirm('Deseja excluir este pet?')">Excluir</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <a class="link-voltar" href="index.php">Voltar ao painel</a>
    </main>
</body>
</html>
