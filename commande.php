<?php

function totalCommandesValidees($commandes)
{
    $total = 0;
    $commandeValide = false;

    foreach ($commandes as $commande) {

        if ($commande[1] === "validee") {
            $commandeValide = true;
        }

        if ($commandeValide) {
            $total = $total + $commande[2];
        }
    }

    return $total;
}

// Données de test
$commandes = [
    [1, "en_attente", 50],
    [2, "validee",    30],
    [3, "annulee",    20]
];

echo totalCommandesValidees($commandes);
//Bug: Affiche 50 au lieu de 30
?>


