<?php

include "config/conexao.php"; // Carrega a conexão com o banco de dados.

// $_GET lê da URL qual produto deve ser excluído.
$id = $_GET["id"];

$sql = "DELETE FROM tb_produtos WHERE id = $id";

// query() executa o DELETE; if/else verifica se deu certo.
if ($conexao->query($sql)) {
    echo "✅ Produto excluído com sucesso!";
} else {
    echo "❌ Erro ao excluir o produto!";
}

// echo mostra um link para voltar à lista de produtos.
echo "<br><a href='listar.php'> Voltar para a lista </a>";

?>
