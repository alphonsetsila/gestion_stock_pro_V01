<?php
// Connexion
include '../includes/config.php';

if(isset($_POST['ajouter'])){
    // Récupération des données par POST
    $marchandise_id = $_POST['marchandise_id'];
    $quantite = $_POST['quantite'];
    $date_entree = $_POST['date_entree'];
    $notes = $_POST['notes'];
    
    try {
        // Vérifier si la marchandise existe
        $check_stmt = $conn->prepare("SELECT id FROM marchandises WHERE id = ?");
        $check_stmt->bind_param('i', $marchandise_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if($result->num_rows > 0) {
            // Requête pour enregistrer l'entrée en stock
            $insert_stmt = $conn->prepare("INSERT INTO entrees_stock (marchandise_id, quantite, date_entree, notes) VALUES (?, ?, ?, ?)");
            $insert_stmt->bind_param('iiss', $marchandise_id, $quantite, $date_entree, $notes);
            
            if($insert_stmt->execute()) {
                header('location: ../index.php?succes_entree=oui');
            } else {
                header('location: ../index.php?erreur=insertion_entree');
            }
        } else {
            header('location: ../index.php?erreur=marchandise_inexistante');
        }
    } catch (\Throwable $th) {
        echo "Erreur: " . $th->getMessage();
    }
}