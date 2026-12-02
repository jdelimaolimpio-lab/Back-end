<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

$pesquisa = trim($_GET["pesquisa"] ?? "");

$sql = "SELECT * FROM servicos WHERE nome LIKE ? ORDER BY data, horario";
$consulta = $conexao->prepare($sql);
$consulta->execute(["%$pesquisa%"]);
$resultado = $consulta;

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços | Bicho Bom</title>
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
            <a href="cadastrar_servico.html">Novo serviço</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main class="container">
        <div class="cabecalho-lista">
            <div>
                <p class="eyebrow">AGENDA</p>
                <h1>Serviços cadastrados</h1>
            </div>
            <a class="botao" href="cadastrar_servico.html">Cadastrar serviço</a>
        </div>

        <?php if (isset($_GET["sucesso"])) { ?>
            <p class="alerta">Serviço salvo com sucesso.</p>
        <?php } ?>

        <form class="busca" action="listar_servicos.php" method="GET">
            <input type="search" name="pesquisa"
                   value="<?= htmlspecialchars($pesquisa, ENT_QUOTES, "UTF-8") ?>"
                   placeholder="Buscar serviço pelo nome">
            <button type="submit">Buscar</button>
            <a href="listar_servicos.php">Limpar</a>
        </form>

        <div class="tabela-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço</th>
                        <th>Data</th>
                        <th>Horário</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($servico = $resultado->fetch(PDO::FETCH_ASSOC)) { ?>
                        <tr>
                            <td><?= (int)$servico["id"] ?></td>
                            <td><?= htmlspecialchars($servico["nome"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($servico["descricao"], ENT_QUOTES, "UTF-8") ?></td>
                            <td>R$ <?= number_format((float)$servico["preco"], 2, ",", ".") ?></td>
                            <td><?= date("d/m/Y", strtotime($servico["data"])) ?></td>
                            <td><?= htmlspecialchars(substr($servico["horario"], 0, 5), ENT_QUOTES, "UTF-8") ?></td>
                            <td class="acoes">
                                <a href="editar_servico.php?id=<?= (int)$servico["id"] ?>">Editar</a>
                                <a class="perigo"
                                   href="excluir_servico.php?id=<?= (int)$servico["id"] ?>"
                                   onclick="return confirm('Deseja excluir este serviço?')">Excluir</a>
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
