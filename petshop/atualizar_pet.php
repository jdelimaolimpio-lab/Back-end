<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: listar_pets.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$nome = trim($_POST["nome"] ?? "");
$dono = trim($_POST["dono"] ?? "");
$especie = $_POST["especie"] ?? "";
$raca = trim($_POST["raca"] ?? "");
$sexo = $_POST["sexo"] ?? "";
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);
$fotoAtual = basename($_POST["foto_atual"] ?? "");

$especiesPermitidas = ["Cachorro", "Gato", "Ave", "Roedor", "Outro"];
$sexosPermitidos = ["Macho", "Fêmea"];

if (
    !$id ||
    $nome === "" ||
    $dono === "" ||
    !in_array($especie, $especiesPermitidas, true) ||
    $raca === "" ||
    !in_array($sexo, $sexosPermitidos, true) ||
    $idade === false ||
    $idade === null ||
    $idade < 0
) {
    die("Dados inválidos. <a href='listar_pets.php'>Voltar à lista</a>");
}

$nomeImagem = $fotoAtual ?: null;

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        die("Erro no envio da foto.");
    }

    $extensoesPermitidas = ["jpg", "jpeg", "png", "webp", "gif"];
    $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extensoesPermitidas, true)) {
        die("Formato não permitido. Use JPG, PNG, WEBP ou GIF.");
    }

    if ($_FILES["foto"]["size"] > 2 * 1024 * 1024) {
        die("A foto deve ter no máximo 2 MB.");
    }

    $nomeImagem = uniqid("pet_") . "." . $extensao;

    if (!move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $nomeImagem)) {
        die("Erro ao salvar a foto.");
    }
}

$sql = "UPDATE pets SET nome = ?, dono = ?, especie = ?, raca = ?, sexo = ?, idade = ?, foto = ?
        WHERE id = ?";
$consulta = $conexao->prepare($sql);

if ($consulta->execute([$nome, $dono, $especie, $raca, $sexo, $idade, $nomeImagem, $id])) {
    header("Location: listar_pets.php?sucesso=atualizacao");
    exit;
}

echo "Erro ao atualizar pet. <a href='listar_pets.php'>Voltar à lista</a>";

?>
