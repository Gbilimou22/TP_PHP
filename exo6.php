<?php 
echo "Système de Notation : <br>";

$note = 9;

if($note >= 0 && $note <= 4)
{
    echo "Note : {$note}<br>";
    echo "Appréciation : Insufissant !";
}else if($note >= 5 && $note <= 6)
{
    echo "Note : {$note}<br>";
    echo "Appréciation : Bien !";
}else if($note >= 7 && $note <= 9)
{
    echo "Note : {$note}<br>";
    echo "Appréciation : Très Bien !";
}else if($note == 10)
{
    echo "Note : {$note}<br>";
    echo "Appréciation : Exellente !";
} else{
    echo "Note : {$note} invalide <br>";
}



?>