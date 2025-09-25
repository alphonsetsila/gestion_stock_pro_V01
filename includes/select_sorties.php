<?php
// Fichier: includes/select_sorties.php
// Connexion à la base de données
include 'config.php';

// Requête pour récupérer les sorties de stock avec les informations des marchandises
$query_sorties = "
    SELECT 
        s.id,
        s.date_sortie,
        m.nom AS marchandise,
        c.nom AS categorie,
        s.quantite,
        s.destination,
        s.motif
    FROM sorties_stock s
    JOIN marchandises m ON s.marchandise_id = m.id
    JOIN categories c ON m.categorie_id = c.id
    ORDER BY s.date_sortie DESC, s.id DESC
";

$result_sorties = $conn->query($query_sorties);
?>