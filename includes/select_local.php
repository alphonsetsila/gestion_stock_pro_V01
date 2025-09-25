<?php
// Fichier: includes/select_entrees.php
// Connexion à la base de données
include 'config.php';

// Requête pour récupérer les entrées de stock avec les informations des marchandises
$query_entrees = "
    SELECT 
        id_local,
        nom_person,
        marchandise ,
        prix ,
        dates
    FROM locals
    ORDER BY id_local DESC
";

$result_entrees = $conn->query($query_entrees);
?>