<?php
include 'includes/config.php';
include 'includes/select_entrees.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock - Entrées</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e54c8;
            --primary-light: #6a6fd6;
            --primary-dark: #3f43a5;
            --secondary: #8f94fb;
            --success: #6cce7d;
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
        
        .sidebar {
            background: linear-gradient(to bottom, var(--primary-dark), var(--primary));
            color: white;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                height: auto;
                position: relative;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .btn-sm {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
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
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-box-seam me-2"></i>
                <strong>GestionStock Pro</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-1"></i> Admin
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Paramètres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
            <!-- Main content -->
            <div class="col-lg-10 col-md-9 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 text-dark">Entrées de stock</h2>
                    <div>
                        <a href="local.php" class="btn btn-secondary me-2">
                            <i class="bi bi-arrow-left me-1"></i> Retour
                        </a>
                    </div>
                </div>

                <!-- Entrées table -->
                <div class="card shadow mb-4 border-0">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(to right, var(--primary-light), var(--secondary)); color: white;">
                        <h5 class="m-0 font-weight-bold">Historique des entrées</h5>
                        <div class="d-flex">
                            <input type="text" class="form-control form-control-sm me-2" placeholder="Rechercher...">
                            <button class="btn btn-sm btn-light">
                                <i class="bi bi-filter"></i> Filtrer
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Produit</th>
                                        <th>Catégorie</th>
                                        <th>Quantité</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result_entrees && $result_entrees->num_rows > 0) {
                                        while ($row = $result_entrees->fetch_assoc()) {
                                            echo "<tr>
                                                    <td>{$row['date_entree']}</td>
                                                    <td>{$row['marchandise']}</td>
                                                    <td>{$row['categorie']}</td>
                                                    <td>{$row['quantite']}</td>
                                                    <td>{$row['notes']}</td>
                                                  </tr>";
                                        }
                                    } else {
                                        echo "<tr>
                                                <td colspan='5' class='text-center'>Aucune entrée enregistrée</td>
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

    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>