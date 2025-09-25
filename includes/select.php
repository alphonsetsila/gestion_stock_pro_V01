<?php
// Fichier: select.php
// Connexion à la base de données
include 'includes/config.php';

// Requête pour récupérer les données du stock avec les catégories
$query = "
    SELECT 
        m.id,
        m.nom AS marchandise,
        c.nom AS categorie,
        c.id AS categorie_id,
        m.quantite,
        m.seuil_alerte,
        CASE 
            WHEN m.quantite <= 0 THEN 'Rupture'
            WHEN m.quantite <= m.seuil_alerte THEN 'Alerte'
            ELSE 'Normal'
        END AS etat_stock
    FROM marchandises m
    JOIN categories c ON m.categorie_id = c.id
    ORDER BY m.nom
";

$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Déterminer la classe du badge en fonction de l'état du stock
        $badge_class = '';
        if ($row['etat_stock'] == 'Rupture') {
            $badge_class = 'bg-danger';
        } elseif ($row['etat_stock'] == 'Alerte') {
            $badge_class = 'bg-warning';
        } else {
            $badge_class = 'bg-success';
        }
        
        echo "<tr>
                <td>{$row['marchandise']}</td>
                <td>{$row['categorie']}</td>
                <td>{$row['quantite']}</td>
                <td>{$row['seuil_alerte']}</td>
                <td><span class='badge {$badge_class}'>{$row['etat_stock']}</span></td>
                <td>
                    <button class='btn btn-sm btn-outline-warning me-1' data-bs-toggle='modal' data-bs-target='#editProductModal' 
                            data-id='{$row['id']}' 
                            data-nom='{$row['marchandise']}' 
                            data-categorie='{$row['categorie_id']}' 
                            data-quantite='{$row['quantite']}' 
                            data-seuil='{$row['seuil_alerte']}'>
                        <i class='bi bi-pencil'></i>
                    </button>
                    <button class='btn btn-sm btn-outline-danger' data-bs-toggle='modal' data-bs-target='#deleteProductModal' 
                            data-id='{$row['id']}' 
                            data-nom='{$row['marchandise']}'>
                        <i class='bi bi-trash'></i>
                    </button>
                </td>
              </tr>";
    }
} else {
    echo "<tr>
            <td colspan='6' class='text-center'>Aucune marchandise en stock</td>
          </tr>";
}
?>