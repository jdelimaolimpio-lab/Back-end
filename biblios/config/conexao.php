<?php

try {
    $conexao = new PDO(
        "mysql:host=127.0.0.1;dbname=biblios_estoque;charset=utf8mb4",
        "root",
        ""
    );
} catch (PDOException $erro) {
    die("Erro ao conectar ao banco Biblios.");
}

