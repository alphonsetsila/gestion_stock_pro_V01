<?php
include '../includes/config.php';

// Vérifier si l'ID est présent et valide
if(isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    
    // Préparer et exécuter la requête de suppression
    $stmt = $conn->prepare("DELETE FROM pivot WHERE id_pv = ?");
    $stmt->bind_param("i", $id);
    
    if($stmt->execute()) {
        // Redirection en cas de succès
        header('Location: ../pivot.php?message=Suppression réussie');
        exit();
    } else {
        // Redirection avec message d'erreur
        header('Location: ../pivot.php?error=Erreur lors de la suppression: ' . $conn->error);
        exit();
    }
} else {
    // Redirection si ID non valide
    header('Location: ../pivot.php?error=ID invalide');
    exit();
}
?>