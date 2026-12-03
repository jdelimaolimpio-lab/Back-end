<?php

include "config/conexao.php"; // Inclui o arquivo que cria a conexão com o banco.

// $_POST recebe os dados preenchidos no formulário de produto.
$nome = $_POST["nome"];
$categoria = $_POST["categoria"];
$preco = $_POST["preco"];
$quantidade = $_POST["quantidade"];

// null indica que o produto ainda não tem uma imagem enviada.
$nomeImagem = null;

// isset verifica se foi enviado um arquivo; UPLOAD_ERR_OK confirma que o envio terminou sem erro.
if (isset($_FILES["imagem"]) && $_FILES["imagem"]["error"] === UPLOAD_ERR_OK) {

    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp"]; 
    // pathinfo obtém a extensão; strtolower converte para minúsculas.
    // PATHINFO_EXTENSION diz ao pathinfo qual informação deve retornar.
    $extensao = strtolower(pathinfo($_FILES["imagem"]["name"], PATHINFO_EXTENSION));

    // in_array verifica se a extensão está na lista permitida; ! inverte o resultado.
    if (!in_array($extensao, $extensoesPermitidas)) { #
        // die mostra a mensagem e encerra o script se a extensão não for permitida.
        die ("Formato não permitido. Use JPG, PNG, WEBP.");
    }

    if ($_FILES["imagem"]["size"] > 2 * 1024 * 1024) {
        // die encerra o script se a imagem passar do limite de tamanho.
        die ("Imagem muito grande."); // Para o script se a imagem passar do limite de tamanho.
    }

    $nomeImagem = uniqid("produto_") . "." . $extensao; // uniqid gera um nome exclusivo para evitar colisões.
    move_uploaded_file($_FILES["imagem"]["tmp_name"], "uploads/" . $nomeImagem); // move o arquivo enviado para uploads.

}

$sql = "INSERT INTO tb_produtos(nome, quantidade, preco, categoria, imagem)
        VALUES ('$nome', '$quantidade', '$preco', '$categoria', '$nomeImagem')";

// query() executa o INSERT no banco; if verifica se o cadastro teve sucesso.
if($conexao->query($sql)){
    // echo escreve a resposta de sucesso na página.
    echo "Produto cadastrado com sucesso!";
}
else{
    echo "Erro ao cadastrar produto, chama o TI";
}

?>
