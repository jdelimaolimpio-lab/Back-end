<?php

$contador=0;


for ($i=1; $i <=50;$i++){

    if($i %3 ==0){
    $contador++;
    echo "$i é multiplo de 3 <br>";
    echo"<br>";
    }
}
echo "<br>";
echo "Quantidade de múltiplos de 3 : $contador";

?>