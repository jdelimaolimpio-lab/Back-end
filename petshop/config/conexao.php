<?php

try {
    $conexao = new PDO(
        "mysql:host=127.0.0.1;dbname=bicho_bom;charset=utf8mb4", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $erro) {
    die("Erro ao conectar ao banco. Verifique se o banco bicho_bom foi criado.");
}

?>
