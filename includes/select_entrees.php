<?php
// Fichier: includes/select_entrees.php
// Connexion à la base de données
include 'config.php';

// Requête pour récupérer les entrées de stock avec les informations des marchandises
$query_entrees = "
    SELECT 
        e.id,
        e.date_entree,
        m.nom AS marchandise,
        c.nom AS categorie,
        e.quantite,
        e.notes
    FROM entrees_stock e
    JOIN marchandises m ON e.marchandise_id = m.id
    JOIN categories c ON m.categorie_id = c.id
    ORDER BY e.date_entree DESC, e.id DESC
";

$result_entrees = $conn->query($query_entrees);
?>