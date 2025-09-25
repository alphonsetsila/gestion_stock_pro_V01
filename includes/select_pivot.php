<?php
// Fichier: includes/select_pivot.php
// Connexion à la base de données
include 'config.php';

// Requête pour récupérer le stock actuel (sans répartition)
$query_stock = "
    SELECT 
        id_pv,
        produit,
        quantite_initial,
        quantite_restante,
        date_operation
    FROM pivot 
    WHERE quantite_restante > 0 
    ORDER BY date_operation DESC
";

$result_stock = $conn->query($query_stock);

// Requête pour récupérer l'historique des répartitions
// Modification importante: on vérifie que quantite_repartie n'est pas NULL et > 0
$query_repartition = "
    SELECT 
        id_pv,
        produit,
        quantite_repartie,
        repartition,
        destination,
        date_operation
    FROM pivot 
    WHERE quantite_repartie IS NOT NULL AND quantite_repartie > 0 
    ORDER BY date_operation DESC
";

$result_repartition = $conn->query($query_repartition);

// Vérification des erreurs
if (!$result_stock) {
    die("Erreur dans la requête stock: " . $conn->error);
}

if (!$result_repartition) {
    die("Erreur dans la requête répartition: " . $conn->error);
}

// Debug: Afficher le nombre de résultats pour le diagnostic
// echo "Stock: " . $result_stock->num_rows . " résultats<br>";
// echo "Répartition: " . $result_repartition->num_rows . " résultats<br>";
?>