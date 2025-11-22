<?php

    /* créer une fonction dont le nom est affiché tableau qui prend parameètre , un tableau qui affiche tous les éléments 
    d'un tableau  dans une liste html */
    function afficherTableau($tableau) {
    echo "<ul>";
    foreach ($tableau as $element) {
        echo "<li>$element</li>";
    }
        echo "</ul>";

    }

    // Exemple d'utilisation
    $fruits = ["Mangue", "Orange", "Banane", "Fraise"];
    afficherTableau($fruits);

?>