<?php 

//Crée une variable $x = 7;
//Affiche la table de Multiplication de $x de 1 jusqu'à 10.

$x = 7; $resultat = 0;

echo "Table de Multiplication de {$x} : <br>";

for($i = 1; $i <= 20; $i++)
{
    $resultat = ($x * $i);

    echo "<br>{$x} x {$i} = ". $resultat;

}

?>