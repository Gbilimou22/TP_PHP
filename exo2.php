<?php
// Crée une variable $n et initialise-la avec la valeur 50. 
//Calcul la somme de tous les nombres de 1 à $n 50 en utilisant la boucle for 
$nbr = 50; $somme = 0;

for($i = 1; $i <= $nbr; $i++)
{
    $somme += $i;
}
echo "La somme de 1 a {$nbr}  est : {$somme} <br>";

?>