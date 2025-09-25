<?php  
include '../includes/config.php';
if (isset($_POST['submite'])) {
    $nom = $_POST['nom'];
    $nb = $_POST['nbr'];
    $repar = $_POST ['nom_r'];
    $dest = $_POST ['des'];
    $stmt = $conn->prepare("INSERT INTO pivot (produit,nombre,repartition,destination) VALUES (?,?,?,?)");
    $stmt->bind_param(
        'sisi',$nom,$nb, $repar , $dest
    );
    if ($stmt->execute()) {
        echo"<script>alert('success');</script>";
        header('Location: ../pivot.php');
        exit();
    }
    else {
        echo ("erreur");
    }
    $stmt->close();
}
$conn->close();
?>