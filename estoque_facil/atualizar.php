<?php

include "config/conexao.php";

$id = $_POST["id"];
$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$preco = $_POST["preco"];
$quantidade = $_POST["quantidade"];

// CORREÇÃO: Remoção das barras invertidas (\) antes das variáveis
$sql = "UPDATE tb_produtos set
        nome = '$nome',
        categoria = '$categoria',
        preco = '$preco',
        quantidade = '$quantidade'
        WHERE id = $id";

if ($conexao->query($sql)) {
    echo "✅ Produto atualizado com sucesso!";
} else {
    echo "❌ Erro ao atualizar produto.";
}

echo "<br><a href='listar.php'> Voltar para a lista </a>";

?>