<?php

include "config/conexao.php"; // Inclui o arquivo que cria a conexão com o banco.

// $_POST recebe os campos enviados pelo formulário de edição.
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

// query() envia o comando UPDATE ao banco; if verifica se a operação funcionou.
if ($conexao->query($sql)) {
    echo "✅ Produto atualizado com sucesso!";
} else {
    echo "❌ Erro ao atualizar produto.";
}

// echo exibe um link para voltar à listagem.
echo "<br><a href='listar.php'> Voltar para a lista </a>";

?>
