<?php

echo"Vanessa";

$nome = "Vanessa \n";
$dia = 21;
$altura = 1.65;
$ativo = true;
$lista = ["php","mysql","html"];
echo "\n $nome esta no dia $dia na aula de {$lista[0]}. \n";

$nota = 8.3;
/*estrutura de repeticao*/

if($nota>=7){
    echo"Aprovado \n";
}else{
    echo"Reprovado";
}

for($i=0; $i<3; $i++){

    echo"For: $i\n";
}

?>