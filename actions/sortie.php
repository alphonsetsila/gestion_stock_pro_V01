<?php
// Connexion
include '../includes/config.php';

if(isset($_POST['ajouter_sortie'])){
    // Récupération des données par POST
    $marchandise_id = $_POST['marchandise_id'];
    $quantite = $_POST['quantite'];
    $destination = $_POST['destination'];
    $date_sortie = $_POST['date_sortie'];
    $motif = $_POST['motif'];
    
    try {
        // Vérifier si la marchandise existe et si la quantité est suffisante
        $check_stmt = $conn->prepare("SELECT id, quantite FROM marchandises WHERE id = ?");
        $check_stmt->bind_param('i', $marchandise_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if($result->num_rows > 0) {
            $marchandise = $result->fetch_assoc();
            
            if($marchandise['quantite'] >= $quantite) {
                // Requête pour enregistrer la sortie de stock
                $insert_stmt = $conn->prepare("INSERT INTO sorties_stock (marchandise_id, quantite, destination, date_sortie, motif) VALUES (?, ?, ?, ?, ?)");
                $insert_stmt->bind_param('iisss', $marchandise_id, $quantite, $destination, $date_sortie, $motif);
                
                if($insert_stmt->execute()) {
                    header('location: ../index.php?succes_sortie=oui');
                } else {
                    header('location: ../index.php?erreur=insertion_sortie');
                }
            } else {
                header('location: ../index.php?erreur=quantite_insuffisante');
            }
        } else {
            header('location: ../index.php?erreur=marchandise_inexistante');
        }
    } catch (\Throwable $th) {
        echo "Erreur: " . $th->getMessage();
    }
}