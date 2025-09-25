<?php  
include '../includes/config.php';

if (isset($_GET['id'])) {
    $id = intval ($_GET['id']);
    
    $stmt = $conn->prepare("DELETE FROM trac WHERE id = ?");
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        header('Location: ../tracteur.php');
    } else {
        echo 'error';
    }
    $stmt->close();
}

$conn->close();

exit();
?>