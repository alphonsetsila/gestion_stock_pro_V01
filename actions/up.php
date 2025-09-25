<?php
// Fichier: actions/update_product.php
// Connexion
include '../includes/config.php';

if(isset($_POST['modifier_produit'])){
    // Récupération des données par POST
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $categorie_id = $_POST['categorie_id'];
    $quantite = $_POST['quantite'];
    $seuil_alerte = $_POST['seuil_alerte'];
    
    try {
        // Requête pour modifier le produit
        $stmt = $conn->prepare("UPDATE marchandises SET nom = ?, categorie_id = ?, quantite = ?, seuil_alerte = ? WHERE id = ?");
        // Ajout des paramètres
        $stmt->bind_param('siiii', $nom, $categorie_id, $quantite, $seuil_alerte, $id);
        
        if($stmt->execute()) {
            header('location: ../index.php?succes_modification=oui');
        } else {
            header('location: ../index.php?erreur=modification_produit');
        }
    } catch (\Throwable $th) {
        echo "Erreur: " . $th->getMessage();
    }
}
?>