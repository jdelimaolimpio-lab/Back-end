<?php
// Respostas corretas do quiz sobre Armênia, Azerbaijão e Nagorno-Karabakh.
$perguntas = [
    [
        "pergunta" => "Em que região geográfica ficam Armênia, Azerbaijão e Nagorno-Karabakh?",
        "opcoes" => [
            "a" => "Península Balcânica",
            "b" => "Cáucaso do Sul",
            "c" => "Península Arábica",
            "d" => "Norte da África"
        ],
        "correta" => "b"
    ],
    [
        "pergunta" => "Como Nagorno-Karabakh é reconhecida internacionalmente?",
        "opcoes" => [
            "a" => "Como parte soberana do Azerbaijão",
            "b" => "Como parte soberana da Armênia",
            "c" => "Como um país membro da União Europeia",
            "d" => "Como uma ilha independente"
        ],
        "correta" => "a"
    ],
    [
        "pergunta" => "Quando entrou em vigor o cessar-fogo mediado pela Rússia após a guerra de 2020?",
        "opcoes" => [
            "a" => "9 de novembro de 2020",
            "b" => "1º de janeiro de 2010",
            "c" => "24 de abril de 1994",
            "d" => "15 de setembro de 2023"
        ],
        "correta" => "a"
    ],
    [
        "pergunta" => "Qual recurso do Azerbaijão tem importância para o fornecimento de energia à Europa?",
        "opcoes" => [
            "a" => "Carvão e urânio",
            "b" => "Madeira e energia hidrelétrica",
            "c" => "Petróleo e gás natural do Mar Cáspio",
            "d" => "Diamantes e lítio"
        ],
        "correta" => "c"
    ],
    [
        "pergunta" => "O que ocorreu após a escalada de setembro de 2023 em Nagorno-Karabakh?",
        "opcoes" => [
            "a" => "Mais de 100 mil pessoas chegaram à Armênia",
            "b" => "A região passou a fazer parte da Geórgia",
            "c" => "A Armênia mudou sua capital para Baku",
            "d" => "Os países deixaram de ter fronteira"
        ],
        "correta" => "a"
    ]
];

$enviou = $_SERVER["REQUEST_METHOD"] === "POST";
$respostas = isset($_POST["respostas"]) && is_array($_POST["respostas"]) ? $_POST["respostas"] : [];
$pontos = 0;
$resultado = [];

if ($enviou) {
    foreach ($perguntas as $indice => $pergunta) {
        $resposta = isset($respostas[$indice]) && is_string($respostas[$indice]) ? $respostas[$indice] : "";
        $acertou = $resposta === $pergunta["correta"];
        if ($acertou) {
            $pontos++;
        }
        $resultado[$indice] = ["resposta" => $resposta, "acertou" => $acertou];
    }
}

function e($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quiz — Nagorno-Karabakh | Grupo 13</title>
  <style>
    :root { --fundo: #f3f5f8; --texto: #172435; --suave: #66758a; --azul: #173f5f; --laranja: #d77935; --borda: #dce3ea; }
    * { box-sizing: border-box; }
    body { margin: 0; background: var(--fundo); color: var(--texto); font: 16px/1.65 "Segoe UI", Arial, sans-serif; }
    .pagina { width: min(820px, calc(100% - 32px)); margin: 0 auto; padding: 30px 0 60px; }
    .voltar { color: var(--suave); font-weight: 700; text-decoration: none; }
    .voltar:hover { color: var(--azul); }
    header { margin: 24px 0; padding: 28px; border-radius: 20px; color: #fff; background: linear-gradient(120deg, #142f49, #245b77); }
    .etiqueta { margin: 0 0 6px; color: #f0c89d; font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
    h1 { margin: 0; font-size: clamp(27px, 5vw, 38px); line-height: 1.2; }
    header p:last-child { margin: 10px 0 0; color: #e3edf4; }
    .cartao { margin: 0 0 15px; padding: 22px 24px; border: 1px solid var(--borda); border-radius: 17px; background: #fff; box-shadow: 0 8px 24px rgba(20,45,67,.05); }
    .cartao h2 { margin: 0 0 10px; color: var(--azul); font-size: 18px; line-height: 1.4; }
    label { display: block; padding: 6px 2px; cursor: pointer; }
    input { accent-color: var(--azul); }
    .resultado { margin-bottom: 18px; text-align: center; }
    .pontuacao { color: var(--azul); font-size: 42px; font-weight: 800; line-height: 1.1; }
    .feedback { margin: 12px 0 0; font-weight: 700; }
    .feedback.certo { color: #187048; }
    .feedback.errado { color: #a44033; }
    .dica { color: var(--suave); font-size: 14px; }
    button { min-height: 46px; border: 0; border-radius: 999px; padding: 11px 24px; color: #fff; background: var(--laranja); font: inherit; font-weight: 800; cursor: pointer; }
    button:hover, button:focus-visible { background: #b85e24; }
    @media (max-width: 520px) { .pagina { width: calc(100% - 24px); padding-top: 20px; } header, .cartao { padding: 20px; } }
  </style>
</head>
<body>
  <main class="pagina">
    <a class="voltar" href="Azerbaijao-Armenia.html">← Voltar ao tema</a>
    <header>
      <p class="etiqueta">Geografia · Grupo 13</p>
      <h1>Quiz: Nagorno-Karabakh</h1>
      <p>Teste o que você aprendeu sobre o conflito entre Armênia e Azerbaijão.</p>
    </header>

    <?php if ($enviou): ?>
      <section class="cartao resultado" aria-live="polite">
        <div class="pontuacao"><?php echo $pontos; ?> / <?php echo count($perguntas); ?></div>
        <p><?php
          if ($pontos === count($perguntas)) {
              echo "Muito bem! Você acertou todas as perguntas.";
          } elseif ($pontos >= 3) {
              echo "Bom trabalho! Você já conhece os principais pontos do tema.";
          } else {
              echo "Revise os assuntos na página do tema e tente novamente.";
          }
        ?></p>
      </section>
    <?php endif; ?>

    <form method="post" action="Azerbaijao-Armenia.php">
      <?php foreach ($perguntas as $indice => $pergunta): ?>
        <section class="cartao">
          <h2><?php echo ($indice + 1) . ". " . e($pergunta["pergunta"]); ?></h2>
          <?php foreach ($pergunta["opcoes"] as $letra => $opcao): ?>
            <label>
              <input type="radio" name="respostas[<?php echo $indice; ?>]" value="<?php echo e($letra); ?>" required
                <?php echo ($resultado[$indice]["resposta"] ?? "") === $letra ? "checked" : ""; ?>>
              <?php echo e($opcao); ?>
            </label>
          <?php endforeach; ?>
          <?php if ($enviou): ?>
            <p class="feedback <?php echo $resultado[$indice]["acertou"] ? "certo" : "errado"; ?>">
              <?php if ($resultado[$indice]["acertou"]): ?>
                Resposta correta!
              <?php else: ?>
                A resposta correta é: <?php echo e($pergunta["opcoes"][$pergunta["correta"]]); ?>.
              <?php endif; ?>
            </p>
          <?php endif; ?>
        </section>
      <?php endforeach; ?>
      <p class="dica">Marque uma opção em cada pergunta para ver sua pontuação.</p>
      <button type="submit">Ver resultado</button>
    </form>
  </main>
</body>
</html>
