<?php
// Fichier: includes/select_sommes.php
// Connexion à la base de données
include 'config.php';

// Requête pour récupérer les prêts avec les informations
$query_entrees = "
    SELECT 
        id_tr,
        Nom,
        Sommes,
        Dates,
        DateRemboursement,
        TauxInteret,
        SommeAvecInteret
    FROM trosa
    ORDER BY id_tr DESC
";

$result_entrees = $conn->query($query_entrees);
?>