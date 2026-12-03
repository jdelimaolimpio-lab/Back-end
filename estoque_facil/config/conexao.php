<?php 

// try tenta abrir a conexão; catch captura o erro caso a conexão falhe.
try{
    // PDO cria a conexão com o MySQL usando endereço, banco, usuário e senha.
    $conexao = new PDO(
        "mysql:host=127.0.0.1;dbname=estoque_facil;
        charset=utf8mb4","root","");
}
catch(PDOException $erro){ // PDOException representa um erro ocorrido na conexão PDO.
    // die mostra a mensagem e interrompe o sistema porque o banco está indisponível.
    die("Erro ao conectar ao banco");
}
