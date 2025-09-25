<?php  
include '../includes/config.php';

if (isset($_POST['submite'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $dates = $_POST['Dates'];
    $tauxInteret = $_POST['tauxInteret'];
    
    // Calcul de la somme avec intérêt
    $sommeAvecInteret = $prix + ($prix * ($tauxInteret / 100));

    $stmt = $conn->prepare("INSERT INTO trosa (Nom, Sommes, Dates, DateRemboursement, TauxInteret, SommeAvecInteret) VALUES (?, ?, ?, DATE_ADD(?, INTERVAL 30 DAY), ?, ?)");
    $stmt->bind_param(
        'sdssdd', $nom, $prix, $dates, $dates, $tauxInteret, $sommeAvecInteret
    );
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Prêt enregistré avec succès!";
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