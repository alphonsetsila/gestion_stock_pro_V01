<?php
// Connexion
include '../includes/config.php';

if(isset($_POST['ajouter_produit'])){
    // Récupération des données par POST
    $nom = $_POST['nom'];
    $categorie_id = $_POST['categorie_id'];
    $quantite = $_POST['quantite'];
    $seuil_alerte = $_POST['seuil_alerte'];
    
    try {
        // Vérifier si la catégorie existe
        $check_stmt = $conn->prepare("SELECT id FROM categories WHERE id = ?");
        $check_stmt->bind_param('i', $categorie_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if($result->num_rows > 0) {
            // Requête pour ajouter une nouvelle marchandise
            $stmt = $conn->prepare("INSERT INTO marchandises (nom, categorie_id, quantite, seuil_alerte) VALUES (?, ?, ?, ?)");
            // Ajout des paramètres
            $stmt->bind_param('siii', $nom, $categorie_id, $quantite, $seuil_alerte);
            
            if($stmt->execute()) {
                header('location: ../index.php?succes_produit=oui');
            } else {
                header('location: ../index.php?erreur=insertion_produit');
            }
        } else {
            header('location: ../index.php?erreur=categorie_inexistante');
        }
    } catch (\Throwable $th) {
        echo "Erreur: " . $th->getMessage();
    }
}