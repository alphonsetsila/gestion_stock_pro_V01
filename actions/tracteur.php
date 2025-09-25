<?php  
include '../includes/config.php';

if (isset($_POST['submite'])) {
    $nom = $_POST['nom'];
    $prix = $_POST['somme'];
    $dates = $_POST ['dat'];

    $stmt = $conn->prepare("INSERT INTO trac (nom,retrait,dates) VALUES (?,?,?)");
    $stmt->bind_param(
        'sis',$nom,$prix, $dates
    );
    if ($stmt->execute()) {
        echo"<script>alert('success');</script>";
        header('Location: ../tracteur.php');
        exit();
    }
    else {
        echo ("erreur");
    }
    $stmt->close();
}
$conn->close();
?>