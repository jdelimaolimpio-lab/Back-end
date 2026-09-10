<?php

$numero=9;

for ($i=1; $i <=10;$i++){
    $resultado=$numero * $i;

    echo "$numero x $i = $resultado";
    if($resultado%2==0){
        echo" é PAR!<br>";
    }else{
        echo "é IMPAR!<br>";
    }

}

?>