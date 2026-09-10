<?php

$telefones = ["14-9999-88888","14-9999-7777","14-9999-6666","14-9999-5555","14-9999-4444"];

foreach ($telefones as $contato){
    echo "$contato <br>";
  }
  

 $totalcontatos= count($telefones);
echo "<br> Total de contatos:$totalcontatos"

?>