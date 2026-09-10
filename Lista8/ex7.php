<?php

$senhaCorreta="1234";
$senha="1234";
$tentativas=0;

while ($tentativas<3){
    $tentativas++;

    if($senha == $senhaCorreta){
        echo "Senha Correta! Acesso Permitido.";
        break;
    }
    else{
        echo "Senha Incorreta!<br>";
    }

}
?>