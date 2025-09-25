<?php
// Fichier: actions/delete_product.php
// Connexion
include '../includes/config.php';

if(isset($_POST['supprimer_produit'])){
    // Récupération de l'ID du produit
    $id = $_POST['id'];
    
    try {
        // Commencer une transaction
        $conn->begin_transaction();
        
        // Supprimer d'abord les entrées et sorties associées
        $stmt_entrees = $conn->prepare("DELETE FROM entrees_stock WHERE marchandise_id = ?");
        $stmt_entrees->bind_param('i', $id);
        $stmt_entrees->execute();
        
        $stmt_sorties = $conn->prepare("DELETE FROM sorties_stock WHERE marchandise_id = ?");
        $stmt_sorties->bind_param('i', $id);
        $stmt_sorties->execute();
        
        // Ensuite supprimer le produit
        $stmt = $conn->prepare("DELETE FROM marchandises WHERE id = ?");
        $stmt->bind_param('i', $id);
        
        if($stmt->execute()) {
            $conn->commit();
            header('location: ../index.php?succes_suppression=oui');
        } else {
            $conn->rollback();
            header('location: ../index.php?erreur=suppression_produit');
        }
    } catch (\Throwable $th) {
        $conn->rollback();
        echo "Erreur: " . $th->getMessage();
    }
}
?>