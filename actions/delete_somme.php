<?php  
include '../includes/config.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    
    $stmt = $conn->prepare("DELETE FROM trosa WHERE id_tr = ?");
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Prêt supprimé avec succès!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "Erreur: " . $stmt->error;
        $_SESSION['message_type'] = "danger";
    }
    $stmt->close();
}

$conn->close();
header('Location: ../sommes.php');
exit();
?>