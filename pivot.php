<?php
include 'includes/config.php';
include 'includes/select_pivot.php';

// Afficher les messages de feedback
if (isset($_GET['message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show m-3" role="alert">
            ' . htmlspecialchars($_GET['message']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if (isset($_GET['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
            ' . htmlspecialchars($_GET['error']) . '
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

// Debug: Vérifier si les données sont bien récupérées
// echo "<pre>";
// echo "Résultats stock:\n";
// if ($result_stock && $result_stock->num_rows > 0) {
//     while ($row = $result_stock->fetch_assoc()) {
//         print_r($row);
//     }
//     $result_stock->data_seek(0); // Remettre le pointeur au début
// }
// echo "Résultats répartition:\n";
// if ($result_repartition && $result_repartition->num_rows > 0) {
//     while ($row = $result_repartition->fetch_assoc()) {
//         print_r($row);
//     }
//     $result_repartition->data_seek(0); // Remettre le pointeur au début
// }
// echo "</pre>";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock - Répartition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e54c8;
            --primary-light: #6a6fd6;
            --primary-dark: #3f43a5;
            --secondary: #8f94fb;
            --success: #6cce7d;
            --warning: #ffc107;
            --info: #17a2b8;
            --light: #f8f9fe;
            --dark: #2c2f4c;
        }
        
        body {
            background-color: #f0f2ff;
            color: #4a4a6e;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            box-shadow: 0 4px 15px rgba(78, 84, 200, 0.3);
        }
        
        .card-dashboard {
            border-radius: 12px;
            border: none;
            box-shadow: 0 5px 15px rgba(143, 148, 251, 0.2);
        }
        
        .table thead {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            color: white;
        }
        
        .btn-primary {
            background: linear-gradient(to right, var(--primary), var(--primary-light));
            border: none;
        }
        
        .btn-success {
            background: linear-gradient(to right, var(--success), #84e295);
            border: none;
        }
        
        .btn-warning {
            background: linear-gradient(to right, var(--warning), #ffd76e);
            border: none;
        }
        
        .stock-initial {
            background-color: #e8f5e9;
        }
        
        .stock-reparti {
            background-color: #fff3cd;
        }
        
        .stock-restant {
            background-color: #e3f2fd;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.8rem;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .card-title {
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-boxes me-2"></i>
                <strong>GestionStock Pro</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
    
    <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Paramètres</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
    </ul>
</li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Main content -->
            <div class="col-lg-12 p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 text-dark">Gestion des Stocks et Répartition</h2>
                    <div>
                        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addStockModal">
                            <i class="bi bi-plus-circle me-1"></i> Ajouter Stock
                        </button>
                        <button class="btn btn-warning me-2" data-bs-toggle="modal" data-bs-target="#repartirModal">
                            <i class="bi bi-arrow-left-right me-1"></i> Répartir
                        </button>
                        <a href="local.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Cartes de résumé -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Stock Total</h5>
                                <h2 class="card-text">
                                    <?php
                                    $total_stock = 0;
                                    if ($result_stock && $result_stock->num_rows > 0) {
                                        while ($row = $result_stock->fetch_assoc()) {
                                            $total_stock += $row['quantite_restante'];
                                        }
                                        echo number_format($total_stock, 0, ',', ' ');
                                    } else {
                                        echo "0";
                                    }
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">Produits Différents</h5>
                                <h2 class="card-text">
                                    <?php
                                    if ($result_stock && $result_stock->num_rows > 0) {
                                        echo $result_stock->num_rows;
                                    } else {
                                        echo "0";
                                    }
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-warning">
                            <div class="card-body">
                                <h5 class="card-title">Total Réparti</h5>
                                <h2 class="card-text">
                                    <?php
                                    $total_reparti = 0;
                                    if ($result_repartition && $result_repartition->num_rows > 0) {
                                        $result_repartition->data_seek(0); // S'assurer de partir du début
                                        while ($row = $result_repartition->fetch_assoc()) {
                                            $total_reparti += $row['quantite_repartie'];
                                        }
                                        echo number_format($total_reparti, 0, ',', ' ');
                                    } else {
                                        echo "0";
                                    }
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Opérations</h5>
                                <h2 class="card-text">
                                    <?php
                                    $total_operations = 0;
                                    if ($result_stock) $total_operations += $result_stock->num_rows;
                                    if ($result_repartition) $total_operations += $result_repartition->num_rows;
                                    echo number_format($total_operations, 0, ',', ' ');
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau du stock actuel -->
                <div class="card shadow mb-4 border-0">
                    <div class="card-header py-3" style="background: linear-gradient(to right, var(--primary-light), var(--secondary)); color: white;">
                        <h5 class="m-0 font-weight-bold">Stock Actuel</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Produit</th>
                                        <th>Quantité Initiale</th>
                                        <th>Quantité Restante</th>
                                        <th>Date d'ajout</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                if ($result_stock && $result_stock->num_rows > 0) {
                                    $result_stock->data_seek(0);
                                    while ($row = $result_stock->fetch_assoc()) {
                                        echo "<tr>
                                                <td>{$row['id_pv']}</td>
                                                <td>{$row['produit']}</td>
                                                <td class='stock-initial'>" . number_format($row['quantite_initial'], 0, ',', ' ') . "</td>
                                                <td class='stock-restant'>" . number_format($row['quantite_restante'], 0, ',', ' ') . "</td>
                                                <td>{$row['date_operation']}</td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr>
                                            <td colspan='5' class='text-center'>Aucun produit en stock</td>
                                          </tr>";
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tableau de l'historique de répartition -->
                <div class="card shadow mb-4 border-0">
                    <div class="card-header py-3" style="background: linear-gradient(to right, var(--warning), #ffd76e); color: white;">
                        <h5 class="m-0 font-weight-bold">Historique des Répartitions</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Produit</th>
                                        <th>Quantité Répartie</th>
                                        <th>Répartition</th>
                                        <th>Destination</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                if ($result_repartition && $result_repartition->num_rows > 0) {
                                    $result_repartition->data_seek(0);
                                    while ($row = $result_repartition->fetch_assoc()) {
                                        echo "<tr>
                                                <td>{$row['id_pv']}</td>
                                                <td>{$row['produit']}</td>
                                                <td class='stock-reparti'>" . number_format($row['quantite_repartie'], 0, ',', ' ') . "</td>
                                                <td>{$row['repartition']}</td>
                                                <td>{$row['destination']}</td>
                                                <td>{$row['date_operation']}</td>
                                                <td>
                                                    <button class='btn btn-danger btn-sm' onclick='confirmDelete({$row['id_pv']})'>
                                                        <i class='bi bi-trash'></i>
                                                    </button>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr>
                                            <td colspan='7' class='text-center'>Aucune répartition enregistrée</td>
                                          </tr>";
                                }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour ajouter du stock -->
    <div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un Produit au Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/ajouter_stock.php" method="POST">
                        <div class="mb-3">
                            <label for="produit" class="form-label">Nom du Produit *</label>
                            <input type="text" class="form-control" id="produit" name="produit" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantité *</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" min="1" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-success" name="ajouter_stock">Enregistrer</button>
                        </div>
                    </form>             
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour répartir le stock -->
    <div class="modal fade" id="repartirModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Répartir le Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/repartir_stock.php" method="POST">
                        <div class="mb-3">
                            <label for="produit_repartition" class="form-label">Produit *</label>
                            <select class="form-select" id="produit_repartition" name="produit" required>
                                <option value="">Sélectionner un produit</option>
                                <?php
                                if ($result_stock && $result_stock->num_rows > 0) {
                                    $result_stock->data_seek(0);
                                    while ($row = $result_stock->fetch_assoc()) {
                                        if ($row['quantite_restante'] > 0) {
                                            echo "<option value='{$row['id_pv']}' data-stock='{$row['quantite_restante']}'>{$row['produit']} (Stock: {$row['quantite_restante']})</option>";
                                        }
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="quantite_repartie" class="form-label">Quantité à Répartir *</label>
                            <input type="number" class="form-control" id="quantite_repartie" name="quantite_repartie" min="1" required>
                            <div class="form-text">Stock disponible: <span id="stock_disponible">0</span></div>
                        </div>
                        <div class="mb-3">
                            <label for="repartition" class="form-label">Type de Répartition *</label>
                            <input type="text" class="form-control" id="repartition" name="repartition" required>
                        </div>
                        <div class="mb-3">
                            <label for="destination" class="form-label">Destination *</label>
                            <input type="text" class="form-control" id="destination" name="destination" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-warning" name="repartir_stock">Répartir</button>
                        </div>
                    </form>             
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Mise à jour du stock disponible lors de la sélection d'un produit
            $('#produit_repartition').change(function() {
                var selectedOption = $(this).find('option:selected');
                var stockDisponible = selectedOption.data('stock') || 0;
                $('#stock_disponible').text(stockDisponible);
                $('#quantite_repartie').attr('max', stockDisponible);
            });
            
            // Validation de la quantité à répartir
            $('#quantite_repartie').on('input', function() {
                var stockDisponible = parseInt($('#stock_disponible').text());
                var quantite = parseInt($(this).val()) || 0;
                
                if (quantite > stockDisponible) {
                    $(this).addClass('is-invalid');
                    $('.btn-warning').prop('disabled', true);
                } else {
                    $(this).removeClass('is-invalid');
                    $('.btn-warning').prop('disabled', false);
                }
            });
        });

        function confirmDelete(id) {
            if (confirm("Êtes-vous sûr de vouloir supprimer cette répartition ?")) {
                window.location.href = 'actions/delete_repartition.php?id=' + id;
            }
        }
    </script>
</body>
</html>