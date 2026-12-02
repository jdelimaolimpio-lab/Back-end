<?php

session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.html");
    exit;
}

include "config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastrar_pet.html");
    exit;
}

$nome = trim($_POST["nome"] ?? "");
$dono = trim($_POST["dono"] ?? "");
$especie = $_POST["especie"] ?? "";
$raca = trim($_POST["raca"] ?? "");
$sexo = $_POST["sexo"] ?? "";
$idade = filter_input(INPUT_POST, "idade", FILTER_VALIDATE_INT);

$especiesPermitidas = ["Cachorro", "Gato", "Ave", "Roedor", "Outro"];
$sexosPermitidos = ["Macho", "Fêmea"];

if (
    $nome === "" ||
    $dono === "" ||
    !in_array($especie, $especiesPermitidas, true) ||
    $raca === "" ||
    !in_array($sexo, $sexosPermitidos, true) ||
    $idade === false ||
    $idade === null ||
    $idade < 0
) {
    die("Preencha os dados corretamente. <a href='cadastrar_pet.html'>Voltar</a>");
}

$nomeImagem = null;

if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES["foto"]["error"] !== UPLOAD_ERR_OK) {
        die("Erro no envio da foto. <a href='cadastrar_pet.html'>Voltar</a>");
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

$sql = "INSERT INTO pets(nome, dono, especie, raca, sexo, idade, foto)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$consulta = $conexao->prepare($sql);

if ($consulta->execute([$nome, $dono, $especie, $raca, $sexo, $idade, $nomeImagem])) {
    header("Location: listar_pets.php?sucesso=cadastro");
    exit;
}

echo "Erro ao cadastrar pet. <a href='cadastrar_pet.html'>Tentar novamente</a>";

?>
