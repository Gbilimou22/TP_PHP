<?php 
//Trouver le maximum dans un tableau en utilisant la boucle + la condition :
// EX : $notes = [12,13,17,8,9] sans utiliser le max.
echo "Trouver le maximum dans un tableau <br>";

$notes = [12, 13, 17, 8, 9];
$max = $notes[0];

foreach($notes as $n )
{
    if ($n > $max)
    {
        $max = $n;
    }
}

echo "Le plus grand est : {$max}";

?>