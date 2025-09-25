<?php
// Connexion
$conn = new mysqli("localhost", "root", "", "gestion_stock");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>