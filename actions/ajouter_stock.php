<?php  
include '../includes/config.php';

if (isset($_POST['ajouter_stock'])) {
    $produit = trim($_POST['produit']);
    $quantite = intval($_POST['quantite']);
    
    if (!empty($produit) && $quantite > 0) {
        $stmt = $conn->prepare("INSERT INTO pivot (produit, quantite_initial, quantite_restante) VALUES (?, ?, ?)");
        $stmt->bind_param('sii', $produit, $quantite, $quantite);
        
        if ($stmt->execute()) {
            $_SESSION['message'] = "Stock ajouté avec succès!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Erreur: " . $stmt->error;
            $_SESSION['message_type'] = "danger";
        }
        $stmt->close();
    } else {
        $_SESSION['message'] = "Veuillez remplir tous les champs correctement";
        $_SESSION['message_type'] = "warning";
    }
}

$conn->close();
header('Location: ../pivot.php');
exit();
?>