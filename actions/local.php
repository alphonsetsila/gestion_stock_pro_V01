<?php  
include '../includes/config.php';

if (isset($_POST['submite'])) {
    $nom = $_POST['nom'];
    $mrch = $_POST['marchandise'];
    $prix = $_POST['prix'];
    $dates = $_POST ['Dates'];

    $stmt = $conn->prepare("INSERT INTO locals (nom_person,marchandise,prix,dates) VALUES (?,?,?,?)");
    $stmt->bind_param(
        'ssis',$nom,$mrch,$prix, $dates
    );
    if ($stmt->execute()) {
        echo"<script>alert('success');</script>";
        header('Location: ../local.php');
        exit();
    }
    else {
        echo ("erreur");
    }
    $stmt->close();
}
$conn->close();
?>