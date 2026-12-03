<?php

$tamanho = $_POST['tamanho'];
$refri = $_POST['refri'];
$sabores = $_POST['sabores'] ?? [];
$texto_sabores = implode(', ', $sabores);
$borda = $_POST['borda'] ?? 'Nenhuma';
$cupom = trim($_POST['cupom'] ?? '');
$entrega = $_POST['entrega'] ?? 'Retirada';
$endereco = trim($_POST['endereco'] ?? '');
$qtd = count($sabores);
$total = 0;

// Validar se o utilizador escolheu os sabores corretos
if ($qtd > 2 || $qtd < 1){
  echo "Selecione 1 ou 2 sabores! <br>";
  echo "<a href='pizza.html'> Voltar</a>";
  exit;
}

// Tamanho das pizzas
if ($tamanho == 'Broto'){
  $total = 45;
}
else{
  $total = 65;
}

// Adicional da borda
if ($borda != 'Nenhuma'){
  $total = $total + 5;
}

// Validando Refris e Sucos
if($refri == 'Coca'){
  $total = $total + 12;
}
else if ($refri == 'Guarana'){
  $total = $total + 10;
}
else if ($refri == 'CocaLata'){
  $total = $total + 6;
}
else if ($refri == 'DelValleLaranja' || $refri == 'DelValleUva'){
  $total = $total + 5;
}

// Forma de entrega
if ($entrega == 'Moto'){
  $total = $total + 7;
}

// Cupom de desconto
$desconto = 0;
if (strtoupper($cupom) == 'PROMO10'){
  $desconto = 10;
  $total = $total - $desconto;
}

$msg = "Pedido: Pizza $tamanho com $texto_sabores, borda $borda + Refri $refri. Entrega: $entrega";
if ($entrega == 'Moto'){
  $msg .= " no endereço $endereco";
}
$msg .= ". Desconto: R$ $desconto. Total: R$ $total";
$numero = "5514998278813";

// URL corrigida (sem espaço em branco)
$link = "https://api.whatsapp.com/send?phone=" . $numero . "&text=" . urlencode($msg);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pizza</title>
    <link rel="stylesheet" href="pizza.css">
</head>
<body>
    <div class="box">
        <img src="images-removebg-preview.png" alt="Logo" width="200" >
        <h1>🛒 Resumo do Pedido </h1>
        <p>Pizza: <?php echo $tamanho; ?></p>
        <p>Sabores: <?php echo $texto_sabores; ?></p>
        <p>Borda: <?php echo $borda; ?></p>
        <p>Refri: <?php echo $refri; ?></p>
        <p>Entrega: <?php echo $entrega; ?></p>
        <?php if ($entrega == 'Moto'): ?>
        <p>Endereço: <?php echo htmlspecialchars($endereco, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>
        <?php if ($desconto > 0): ?>
        <p>Desconto do cupom: R$ <?php echo $desconto; ?></p>
        <?php endif; ?>
        <h2>Total: R$<?php echo $total; ?></h2>

      <!-- Melhoria Escolhida: Adicionado target="_blank" -->
      <a href="<?php echo $link;?>" class="btn wsp" target="_blank">Pedir no whatsapp</a>

      <a href="pizza.html" class="btn">Voltar</a>
    </div>
</body>
</html>
