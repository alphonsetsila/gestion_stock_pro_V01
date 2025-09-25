<?php  
include '../includes/config.php';

if (isset($_POST['repartir_stock'])) {
    $id_pv = intval($_POST['produit']);
    $quantite_repartie = intval($_POST['quantite_repartie']);
    $repartition = trim($_POST['repartition']);
    $destination = trim($_POST['destination']);
    
    if ($id_pv > 0 && $quantite_repartie > 0 && !empty($repartition) && !empty($destination)) {
        // Récupérer le stock actuel
        $stmt = $conn->prepare("SELECT quantite_restante FROM pivot WHERE id_pv = ?");
        $stmt->bind_param('i', $id_pv);
        $stmt->execute();
        $result = $stmt->get_result();
        $stock = $result->fetch_assoc();
        $stmt->close();
        
        if ($stock && $quantite_repartie <= $stock['quantite_restante']) {
            // Mettre à jour le stock
            $new_stock = $stock['quantite_restante'] - $quantite_repartie;
            
            $stmt = $conn->prepare("UPDATE pivot SET quantite_restante = ?, quantite_repartie = ?, repartition = ?, destination = ? WHERE id_pv = ?");
            $stmt->bind_param('iissi', $new_stock, $quantite_repartie, $repartition, $destination, $id_pv);
            
            if ($stmt->execute()) {
                $_SESSION['message'] = "Stock réparti avec succès!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Erreur: " . $stmt->error;
                $_SESSION['message_type'] = "danger";
            }
            $stmt->close();
        } else {
            $_SESSION['message'] = "Quantité demandée supérieure au stock disponible";
            $_SESSION['message_type'] = "warning";
        }
    } else {
        $_SESSION['message'] = "Veuillez remplir tous les champs correctement";
        $_SESSION['message_type'] = "warning";
    }
}

$conn->close();
header('Location: ../pivot.php');
exit();
?>