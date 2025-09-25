<?php
include '../includes/config.php';

// Vérifier si l'ID est présent et valide
if(isset($_GET['id_local']) && is_numeric($_GET['id_local'])) {
    $id = $_GET['id_local'];
    
    // Préparer et exécuter la requête de suppression
    $stmt = $conn->prepare("DELETE FROM locals WHERE id_local=?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        // Redirection en cas de succès
        header('Location: ../local.php?message=Suppression réussie');
        exit();
    } else {
        // Redirection avec message d'erreur
        header('Location: ../local.php?error=Erreur lors de la suppression');
        exit();
    }
} else {
    // Redirection si ID non valide
    header('Location: ../local.php?error=ID invalide');
    exit();
}
?>