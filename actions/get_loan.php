<?php
include '../includes/config.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    
    $query = "SELECT * FROM trosa WHERE id_tr = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $row]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Prêt non trouvé']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'ID non fourni']);
}
?>