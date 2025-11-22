<?php 

/*Crée deux variables $a et $b, ainsi que la variable $operation qui peut contenir : " + ", " - ", " * ", " / ".
Afficher le resultat selon l'operteur choisi */

$nombre1 = 10;
$nombre2 = 9; 
$operateur = "-";

$resultat;


switch($operateur)
{
    case "+":
        echo "ADDITION <br>";
        $resultat = $nombre1 + $nombre2;
        echo "Resultat : {$nombre1} + {$nombre2} = {$resultat}";
        break;
    case "-":
        echo "SOUSTRACTION <br>";
        $resultat = $nombre1 - $nombre2;
        echo "Resultat : {$nombre1} - {$nombre2} = {$resultat}";
        break;
    case "*":
        echo "MULTIPLICATION <br>";
        $resultat = $nombre1 * $nombre2;
        echo "Resultat : {$nombre1} x {$nombre2} = {$resultat}";
        break;
    case "/":
        echo "DIVISION <br>";
        $resultat = $nombre1 / $nombre2;
        echo "Resultat : {$nombre1} / {$nombre2} = {$resultat}";
        break;
}

?>