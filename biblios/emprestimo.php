<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}
include "config/conexao.php";
function escapar($valor): string { return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8'); }

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leitorId = filter_input(INPUT_POST, 'leitor_id', FILTER_VALIDATE_INT);
    $livroId = filter_input(INPUT_POST, 'livro_id', FILTER_VALIDATE_INT);
    $dataEmprestimo = $_POST['data_emprestimo'] ?? '';
    $dataPrevista = $_POST['data_prevista'] ?? '';
    $hoje = date('Y-m-d');
    if (!$leitorId || !$livroId || $dataEmprestimo !== $hoje || $dataPrevista < $hoje) {
        $erro = 'Confira o leitor, o livro e as datas informadas.';
    } else {
        try {
            $conexao->beginTransaction();
            $consultaLivro = $conexao->prepare('SELECT quantidade FROM tb_livros WHERE id = :id FOR UPDATE');
            $consultaLivro->execute(['id' => $livroId]);
            $livro = $consultaLivro->fetch();
            $consultaLeitor = $conexao->prepare('SELECT id FROM tb_leitores WHERE id = :id');
            $consultaLeitor->execute(['id' => $leitorId]);
            if (!$livro || !$consultaLeitor->fetch()) {
                $conexao->rollBack();
                $erro = 'O leitor ou livro selecionado não foi encontrado.';
            } elseif ((int) $livro['quantidade'] < 1) {
                $conexao->rollBack();
                $erro = 'Não há exemplares disponíveis desse livro.';
            } else {
                $inserir = $conexao->prepare('INSERT INTO tb_emprestimos (leitor_id, livro_id, data_emprestimo, data_prevista) VALUES (:leitor, :livro, :data_emprestimo, :data_prevista)');
                $inserir->execute(['leitor' => $leitorId, 'livro' => $livroId, 'data_emprestimo' => $dataEmprestimo, 'data_prevista' => $dataPrevista]);
                $atualizar = $conexao->prepare('UPDATE tb_livros SET quantidade = quantidade - 1 WHERE id = :id AND quantidade > 0');
                $atualizar->execute(['id' => $livroId]);
                $conexao->commit();
                header('Location: gestao-emprestimos.php?salvo=1');
                exit;
            }
        } catch (PDOException $erroBanco) {
            if ($conexao->inTransaction()) { $conexao->rollBack(); }
            $erro = 'Não foi possível registrar o empréstimo. Confira os dados e tente novamente.';
        }
    }
}

$leitores = $conexao->query('SELECT id, nome, email FROM tb_leitores ORDER BY id ASC')->fetchAll();
$livros = $conexao->query('SELECT id, nome, autor, quantidade FROM tb_livros WHERE quantidade > 0 ORDER BY id ASC')->fetchAll();
$hoje = date('Y-m-d');
$previsao = date('Y-m-d', strtotime('+14 days'));
?><!DOCTYPE html>
<html lang="pt-BR">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Novo empréstimo | Biblios</title><link rel="stylesheet" href="style.css"></head>
<body>
    <header class="topo"><a class="marca" href="index.php">B</a><h1>Biblios</h1><nav><a href="index.php">Painel</a><a href="listar.php">Acervo</a><a href="cadastrar.html">Adicionar livro</a><a href="gestao-leitores.php">Leitores</a><a href="leitor.html">Cadastrar leitor</a><a href="gestao-emprestimos.php">Empréstimos</a><a href="emprestimo.php">Novo empréstimo</a><a href="devolucao.php">Devolução</a><a href="logout.php">Sair</a></nav></header>
    <div class="container">
        <h1>Biblios</h1>
        <p class="subtitulo">Sistema de gerenciamento de empréstimos</p>
        <div class="formulario">
            <h2>Novo empréstimo</h2>
            <?php if ($erro !== ''): ?><p class="aviso erro"><?= escapar($erro) ?></p><?php endif; ?>
            <?php if (!$leitores): ?><p class="aviso">Cadastre um leitor antes de registrar um empréstimo.</p><p><a class="botao" href="leitor.html">Cadastrar leitor</a></p>
            <?php elseif (!$livros): ?><p class="aviso">Não há livros com exemplares disponíveis no acervo.</p><p><a class="botao" href="cadastrar.html">Cadastrar livro</a></p>
            <?php else: ?>
            <form action="emprestimo.php" method="post">
                <label for="leitor_id">Leitor</label><select id="leitor_id" name="leitor_id" required><option value="">Selecione um leitor</option><?php foreach ($leitores as $leitor): ?><option value="<?= (int) $leitor['id'] ?>">ID <?= (int) $leitor['id'] ?> — <?= escapar($leitor['nome']) ?> — <?= escapar($leitor['email']) ?></option><?php endforeach; ?></select>
                <label for="livro_id">Livro disponível</label><select id="livro_id" name="livro_id" required><option value="">Selecione um livro</option><?php foreach ($livros as $livro): ?><option value="<?= (int) $livro['id'] ?>">ID <?= (int) $livro['id'] ?> — <?= escapar($livro['nome']) ?> — <?= escapar($livro['autor']) ?> (<?= (int) $livro['quantidade'] ?> disponíveis)</option><?php endforeach; ?></select>
                <label for="data_emprestimo">Data do empréstimo</label><input id="data_emprestimo" name="data_emprestimo" type="date" value="<?= escapar($hoje) ?>" required>
                <label for="data_prevista">Data prevista para devolução</label><input id="data_prevista" name="data_prevista" type="date" min="<?= escapar($hoje) ?>" value="<?= escapar($previsao) ?>" required>
                <button type="submit">Registrar empréstimo</button>
            </form>
            <?php endif; ?>
            <p class="links"><a href="gestao-emprestimos.php">Voltar à gestão de empréstimos</a></p>
        </div>
    </div>
</body>
</html>
