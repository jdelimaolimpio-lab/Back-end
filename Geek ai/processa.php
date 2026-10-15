<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo = $_POST["tipo"];
    $gen = $_POST["genero"];
    $obra = "";
    $desc = "";

    #$Animes
    if ($tipo == "Anime" && $gen == "Ação") {
        $obra = "Attack on Titan";
        $desc = "Humanos lutam pela sobrevivencia contra os gigantes";
    } elseif ($tipo == "Anime" && $gen == "Romance") {
        $obra = "Your lie in April";
        $desc = "Um pianista volta tocar após conhecer uma violinista especial";
    } elseif ($tipo == "Anime" && $gen == "Fantasia") {
        $obra = "Frieren: Byonde Journey";
        $desc = "Uma fantasia sobre uma elfa que começa a conhecer melhor os humanos";
    } elseif ($tipo == "Anime" && $gen == "Terror") {
        $obra = "Another";
        $desc = "Uma historia de suspense e terror envolvendo acontecimentos misteriosos";
    } elseif ($tipo == "Anime" && $gen == "Comédia") {
        $obra = "Konosuba";
        $desc = "Uma aventura fantastica cheia de emoções";
    }

    #$Manga
    elseif ($tipo == "Manga" && $gen == "Ação") {
        $obra = "Chainsaw Man";
        $desc = "Um jovem motoserra caçador de demonios.";
    } elseif ($tipo == "Manga" && $gen == "Romance") {
        $obra = "Kaguya-Sama: Love is War";
        $desc = "Dois estudantes que se amam mas não admitem.";
    } elseif ($tipo == "Manga" && $gen == "Fantasia") {
        $obra = "Frieren";
        $desc = "Uma fantasia sobre uma elfa que começa a conhecer melhor os humanos";
    } elseif ($tipo == "Manga" && $gen == "Terror") {
        $obra = "Uzumaki";
        $desc = "Uma cidade é tomada por criaturas";
    } elseif ($tipo == "Manga" && $gen == "Comédia") {
        $obra = "Grand Blue";
        $desc = "Uma comédia cheia de situações absurdos.";
    }

    #$Livro
    elseif ($tipo == "Livro" && $gen == "Ação") {
        $obra = "Jogos Vorazes";
        $desc = "Uma jovem se voluntaria para participar de uma competição mortal para salvar sua irmã.";
    } elseif ($tipo == "Livro" && $gen == "Romance") {
        $obra = "Orgulho e Preconceito";
        $desc = "Os conflitos e a aproximação entre a independente Elizabeth Bennet e o orgulhoso Sr. Darcy.";
    } elseif ($tipo == "Livro" && $gen == "Fantasia") {
        $obra = "O Senhor dos Anéis: A Sociedade do Anel";
        $desc = "Um jovem hobbit recebe a missão de destruir um anel mágico e salvar a Terra-média.";
    } elseif ($tipo == "Livro" && $gen == "Terror") {
        $obra = "O Iluminado";
        $desc = "Um homem aceita cuidar de um hotel isolado durante o inverno, onde forças sobrenaturais afetam sua sanidade.";
    } elseif ($tipo == "Livro" && $gen == "Comédia") {
        $obra = "O Guia do Mochileiro das Galáxias";
        $desc = "As aventuras cômicas de um humano pelo espaço após a destruição da Terra.";
    } else {
        $obra = "Dom Quixote";
        $desc = "Um fidalgo perde o juízo lendo histórias sobre cavalaria e decide vagar pelo mundo vivendo suas próprias ilusões.";
    }

    echo $obra;
    echo "<br>";
    echo $desc;
} else {
    header("Location: index.html");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GeekIA - Especialista Nerd</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="logo.jpg">
</head>

<body>

    <div class="container">

        <img src="logo.jpg" width="200">

        <h2>Recomendação do Geek IA</h2>
        <?php echo $obra; ?>
        <br>
        <?php echo $desc; ?>
    
    </div>

</body>

</html>