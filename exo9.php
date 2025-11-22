<?php
/* Créer un système de gestin des produits avec les fonctions pour ajouter, afficher et calculer le total.
cahier de charge : 
1- Créer un tableau produit : nom, prix et quantité
2-  foction Ajouter un produit en donnant le nom, prix et  la quantité
3- foction afficher tous les produits 
4- fonction calculer le total en referant du prix 
5- fonction pour afficher le produit le plus cher*/


// 1 Tableau global des produits
$produits = [];


 /*    $Produit = [
        'nom' => string,
        'prix' => float,
        'quantite' => int
    ]; */



// 2 Fonction pour ajouter un produit
function ajouterProduit(&$tableau, $nom, $prix, $quantite) {
    $tableau[] = [
        'nom' => $nom,
        'prix' => $prix,
        'quantite' => $quantite
    ];
}


// 3 Fonction pour afficher tous les produits
function afficherProduits($tableau) {
    echo "<h2>Liste des produits</h2>";
    echo "<ul>";
    foreach ($tableau as $produit) {
        echo "<li>";
        echo "Nom : {$produit['nom']} — Prix : {$produit['prix']} GNF — Quantité : {$produit['quantite']}";
        echo "</li>";
    }
    echo "</ul>";
}


// 4 Fonction pour calculer le total (prix × quantité cumulés)
function calculerTotal($tableau) {
    $total = 0;
    foreach ($tableau as $p) {
        $total += $p['prix'] * $p['quantite'];
    }
    return $total;
}


// 5 Fonction pour afficher le produit le plus cher
function produitLePlusCher($tableau) {
    if (empty($tableau)) return null;

    $max = $tableau[0];
    foreach ($tableau as $p) {
        if ($p['prix'] > $max['prix']) {
            $max = $p;
        }
    }
    return $max;
}


ajouterProduit($produits, "Ordinateur", 5000000, 2);
ajouterProduit($produits, "Clé USB", 75000, 5);
ajouterProduit($produits, "Téléphone", 2500000, 1);

afficherProduits($produits);

// Calcul du total
echo "<h3>Total : " . calculerTotal($produits) . " GNF</h3>";

// Produit le plus cher
$cher = produitLePlusCher($produits);
echo "<h3>Produit le plus cher : {$cher['nom']} ({$cher['prix']} GNF)</h3>";



?>