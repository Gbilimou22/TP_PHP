<?php
//Crée une variable $n = 17 ensuite affiche si $n est premier ou pas premier (Un nombre premier n'a que 2 diviseur : 1 et lui-même). Ex : 17 est un nombre premier 

echo "Verification d'un nombre premier : <br>";

function estPremier($nombre)
{
    if($nombre <= 1)
    {
        return false; // 0, 1 et les nombres negatifs ne sont pas premiers 
    }
    for($i = 2; $i <= sqrt($nombre); $i++){
            if($nombre % $i == 0)
            {
                return false; // Si on trouve un diviseur ce n'est pas premier 
            }

        }
    return true; // Sinon c'est un nombre premier ! 
}

$n = 23;

if(estPremier($n)){
    echo "{$n} est un nombre premier ! ";
}else{
    echo "{$n} n'est pas un nombre premier ! ";
}

?>