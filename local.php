<?php
include 'includes/config.php';
include 'includes/select_local.php';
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
            <!-- Main content -->
            <div class="col-lg-10 col-md-9 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 text-dark">Local</h2>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                            <i class="bi bi-arrow-down-circle me-1"></i> Entrer
                    </button>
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
                                        <th>Nom</th>
                                        <th>Marchandises</th>
                                        <th>Prix</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                     
                                    </tr>
                                </thead>
                            <tbody>
                                <?php
                                if ($result_entrees && $result_entrees->num_rows > 0) {
                                    while ($row = $result_entrees->fetch_assoc()) {
                                        echo "<tr>
                                                <td>{$row['nom_person']}</td>
                                                <td>{$row['marchandise']}</td>
                                                <td>{$row['prix']}</td>
                                                <td>{$row['dates']}</td>
                                                <td> 
                                                    <a href='actions/delete_local.php?id_local=". $row['id_local'] ."' class='btn btn-danger btn-sm' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cette entrée ?\");'>
                                                        <i class='bi bi-trash me-1'></i> Supprimer
                                                    </a>
                                                </td>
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
    <div class="modal fade" id="addEntryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">local</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/local.php" method="POST">
    <div class="mb-3">
        <label for="entryProduct" class="form-label">Nom</label>
        <input type="text" class="form-control" id="entryQuantity" name="nom" min="1" required>
    </div>
    <div class="mb-3">
        <label for="entryProduct" class="form-label">Marchandises</label>
        <input type="text" class="form-control" id="entryQuantity" name="marchandise" min="1" required>
    </div>
    <div class="mb-3">
        <label for="entryProduct" class="form-label">Prix</label>
        <input type="number" class="form-control" id="entryQuantity" name="prix" min="1" required>
    </div>
    <div class="mb-3">
        <label for="entryProduct" class="form-label">Date</label>
        <input type="Date" class="form-control" id="entryQuantity" name="Dates" min="1" required>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" class="btn btn-success" name="submite">Enregistrer</button>
    </div>
</form>             
 </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>