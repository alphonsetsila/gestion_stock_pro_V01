<?php  
include '../includes/config.php';

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $dates = $_POST['Dates'];
    $tauxInteret = $_POST['tauxInteret'];
    $dateRemboursement = $_POST['DateRemboursement'];
    
    // Calcul de la somme avec intérêt
    $sommeAvecInteret = $prix + ($prix * ($tauxInteret / 100));

    $stmt = $conn->prepare("UPDATE trosa SET Nom = ?, Sommes = ?, Dates = ?, TauxInteret = ?, DateRemboursement = ?, SommeAvecInteret = ? WHERE id_tr = ?");
    $stmt->bind_param(
        'sdsssdi', $nom, $prix, $dates, $tauxInteret, $dateRemboursement, $sommeAvecInteret, $id
    );
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Prêt modifié avec succès!";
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