<?php
include 'includes/config.php';
include 'includes/select_sommes.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Prêts - TROSA</title>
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
            --danger: #dc3545;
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
        
        .total-row {
            background-color: #e8f5e9;
            font-weight: bold;
        }
        
        .interest-col {
            background-color: #fff8e1;
        }
        
        .total-interest-col {
            background-color: #fff3cd;
        }
        
        .card-header {
            background: linear-gradient(to right, var(--primary-light), var(--secondary));
            color: white;
        }
        
        .action-buttons {
            white-space: nowrap;
        }
        
        .currency {
            font-size: 0.85em;
            color: #6c757d;
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                font-size: 0.8rem;
            }
            
            .action-buttons .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.75rem;
            }
            
            .card-dashboard .card-body {
                padding: 1rem;
            }
            
            .card-dashboard h2 {
                font-size: 1.25rem;
            }
            
            .currency {
                font-size: 0.75em;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-cash-coin me-2"></i>
                <strong>GestionPrêts TROSA</strong>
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
            <div class="col-12 p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 text-dark">Gestion des Prêts TROSA <span class="currency">(en Ariary)</span></h2>
                    <div>
                        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                            <i class="bi bi-plus-circle me-1"></i> <span class="d-none d-md-inline">Nouveau Prêt</span>
                        </button>
                        <a href="local.php" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> <span class="d-none d-md-inline">Retour</span>
                        </a>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-primary h-100">
                            <div class="card-body p-2 p-md-3">
                                <h5 class="card-title fs-6 fs-md-5">Total Prêté</h5>
                                <h2 class="card-text fs-5 fs-md-4">
                                    <?php
                                    $total_sommes = 0;
                                    $total_interets = 0;
                                    if ($result_entrees && $result_entrees->num_rows > 0) {
                                        $result_entrees->data_seek(0);
                                        while ($row = $result_entrees->fetch_assoc()) {
                                            $total_sommes += $row['Sommes'];
                                            $total_interets += $row['Sommes'] * ($row['TauxInteret'] / 100);
                                        }
                                        echo number_format($total_sommes, 0, ',', ' ') . " <span class='currency'>MGA</span>";
                                    } else {
                                        echo "0 <span class='currency'>MGA</span>";
                                    }
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-warning h-100">
                            <div class="card-body p-2 p-md-3">
                                <h5 class="card-title fs-6 fs-md-5">Total Intérêts</h5>
                                <h2 class="card-text fs-5 fs-md-4">
                                    <?php echo number_format($total_interets, 0, ',', ' ') . " <span class='currency'>MGA</span>"; ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-success h-100">
                            <div class="card-body p-2 p-md-3">
                                <h5 class="card-title fs-6 fs-md-5">Total à Rembourser</h5>
                                <h2 class="card-text fs-5 fs-md-4">
                                    <?php echo number_format($total_sommes + $total_interets, 0, ',', ' ') . " <span class='currency'>MGA</span>"; ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3 mb-3">
                        <div class="card card-dashboard text-white bg-info h-100">
                            <div class="card-body p-2 p-md-3">
                                <h5 class="card-title fs-6 fs-md-5">Nombre de Prêts</h5>
                                <h2 class="card-text fs-5 fs-md-4">
                                    <?php
                                    if ($result_entrees && $result_entrees->num_rows > 0) {
                                        echo $result_entrees->num_rows;
                                    } else {
                                        echo "0";
                                    }
                                    ?>
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Prêts table -->
                <div class="card shadow mb-4 border-0">
                    <div class="card-header py-3 d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <h5 class="m-0 font-weight-bold">Historique des prêts <span class="currency">(en Ariary)</span></h5>
                        <div class="d-flex mt-2 mt-md-0">
                            <input type="text" id="searchInput" class="form-control form-control-sm me-2" placeholder="Rechercher...">
                            <button class="btn btn-sm btn-light" id="filterButton">
                                <i class="bi bi-filter"></i> <span class="d-none d-md-inline">Filtrer</span>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover" id="loansTable">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Somme prêtée <span class="currency">(MGA)</span></th>
                                        <th>Date du prêt</th>
                                        <th>Taux d'intérêt</th>
                                        <th>Intérêt <span class="currency">(MGA)</span></th>
                                        <th>Total à rembourser <span class="currency">(MGA)</span></th>
                                        <th>Date de remboursement</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                $total_sommes = 0;
                                $total_interets = 0;
                                $total_avec_interets = 0;
                                
                                if ($result_entrees && $result_entrees->num_rows > 0) {
                                    $result_entrees->data_seek(0);
                                    while ($row = $result_entrees->fetch_assoc()) {
                                        $somme = $row['Sommes'];
                                        $interet = $somme * ($row['TauxInteret'] / 100);
                                        $somme_avec_interet = $somme + $interet;
                                        
                                        $total_sommes += $somme;
                                        $total_interets += $interet;
                                        $total_avec_interets += $somme_avec_interet;
                                        
                                        // Vérifier si la date de remboursement est dépassée
                                        $today = new DateTime();
                                        $remboursement = new DateTime($row['DateRemboursement']);
                                        $isLate = $today > $remboursement;
                                        
                                        echo "<tr>
                                                <td>{$row['Nom']}</td>
                                                <td>" . number_format($somme, 0, ',', ' ') . "</td>
                                                <td>{$row['Dates']}</td>
                                                <td>{$row['TauxInteret']}%</td>
                                                <td class='interest-col'>" . number_format($interet, 0, ',', ' ') . "</td>
                                                <td class='total-interest-col'>" . number_format($somme_avec_interet, 0, ',', ' ') . "</td>
                                                <td" . ($isLate ? " class='text-danger fw-bold'" : "") . ">{$row['DateRemboursement']}" . ($isLate ? " ⚠ En retard" : "") . "</td>
                                                <td class='action-buttons'>
                                                    <button class='btn btn-sm btn-outline-primary edit-btn' data-id='{$row['id_tr']}' data-bs-toggle='modal' data-bs-target='#editEntryModal'>
                                                        <i class='bi bi-pencil'></i>
                                                    </button>
                                                    <button class='btn btn-sm btn-outline-danger delete-btn' data-id='{$row['id_tr']}' data-name='{$row['Nom']}' data-bs-toggle='modal' data-bs-target='#deleteConfirmModal'>
                                                        <i class='bi bi-trash'></i>
                                                    </button>
                                                </td>
                                              </tr>";
                                    }
                                    
                                    // Ligne de total
                                    echo "<tr class='total-row'>
                                            <td><strong>Total</strong></td>
                                            <td><strong>" . number_format($total_sommes, 0, ',', ' ') . "</strong></td>
                                            <td colspan='2'></td>
                                            <td class='interest-col'><strong>" . number_format($total_interets, 0, ',', ' ') . "</strong></td>
                                            <td class='total-interest-col'><strong>" . number_format($total_avec_interets, 0, ',', ' ') . "</strong></td>
                                            <td colspan='2'></td>
                                          </tr>";
                                } else {
                                    echo "<tr>
                                            <td colspan='8' class='text-center'>Aucun prêt enregistré</td>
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
    
    <!-- Modal pour ajouter un nouveau prêt -->
    <div class="modal fade" id="addEntryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouveau Prêt <span class="currency">(en Ariary)</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/somme.php" method="POST">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de l'emprunteur *</label>
                            <input type="text" class="form-control" id="nom" name="nom" required>
                        </div>
                        <div class="mb-3">
                            <label for="prix" class="form-label">Somme prêtée (Ariary) *</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="prix" name="prix" min="1" required>
                                <span class="input-group-text">MGA</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="Dates" class="form-label">Date du prêt *</label>
                            <input type="date" class="form-control" id="Dates" name="Dates" required>
                        </div>
                        <div class="mb-3">
                            <label for="tauxInteret" class="form-label">Taux d'intérêt (%) *</label>
                            <input type="number" class="form-control" id="tauxInteret" name="tauxInteret" value="10.00" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> La date de remboursement sera calculée automatiquement (30 jours après la date du prêt).
                            </div>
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

    <!-- Modal pour modifier un prêt -->
    <div class="modal fade" id="editEntryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier le Prêt <span class="currency">(en Ariary)</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/update_somme.php" method="POST">
                        <input type="hidden" id="edit_id" name="id">
                        <div class="mb-3">
                            <label for="edit_nom" class="form-label">Nom de l'emprunteur *</label>
                            <input type="text" class="form-control" id="edit_nom" name="nom" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_prix" class="form-label">Somme prêtée (Ariary) *</label>
                            <div class="input-group">
                                <input type="number" class="form-control" id="edit_prix" name="prix" min="1" required>
                                <span class="input-group-text">MGA</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit_Dates" class="form-label">Date du prêt *</label>
                            <input type="date" class="form-control" id="edit_Dates" name="Dates" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_tauxInteret" class="form-label">Taux d'intérêt (%) *</label>
                            <input type="number" class="form-control" id="edit_tauxInteret" name="tauxInteret" step="0.01" min="0" max="100" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_DateRemboursement" class="form-label">Date de remboursement *</label>
                            <input type="date" class="form-control" id="edit_DateRemboursement" name="DateRemboursement" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" name="update">Mettre à jour</button>
                        </div>
                    </form>             
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le prêt de <span id="delete_name" class="fw-bold"></span> ?</p>
                    <p class="text-danger">Cette action est irréversible.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form action="actions/delete_somme.php" method="POST" class="d-inline">
                        <input type="hidden" id="delete_id" name="id">
                        <button type="submit" class="btn btn-danger">Supprimer</button>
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
            // Fonction de recherche
            $("#searchInput").on("keyup", function() {
                var value = $(this).val().toLowerCase();
                $("#loansTable tbody tr").filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
            
            // Pré-remplir la date du jour dans le formulaire
            var today = new Date();
            var dd = String(today.getDate()).padStart(2, '0');
            var mm = String(today.getMonth() + 1).padStart(2, '0');
            var yyyy = today.getFullYear();
            today = yyyy + '-' + mm + '-' + dd;
            document.getElementById('Dates').value = today;
            
            // Calcul automatique de l'intérêt
            $('#prix, #tauxInteret').on('input', function() {
                var somme = parseFloat($('#prix').val()) || 0;
                var taux = parseFloat($('#tauxInteret').val()) || 0;
                var interet = somme * (taux / 100);
                var total = somme + interet;
                
                $('.interest-preview').remove();
                $('#addEntryModal .modal-body').append(`
                    <div class="alert alert-warning interest-preview">
                        <i class="bi bi-calculator"></i> 
                        Intérêt: ${formatNumber(interet)} MGA | 
                        Total à rembourser: ${formatNumber(total)} MGA
                    </div>
                `);
            });
            
            // Gestion des boutons d'édition
            $('.edit-btn').click(function() {
                var id = $(this).data('id');
                
                // Récupérer les données via AJAX
                $.ajax({
                    url: 'actions/get_loan.php',
                    type: 'POST',
                    data: {id: id},
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('#edit_id').val(response.data.id_tr);
                            $('#edit_nom').val(response.data.Nom);
                            $('#edit_prix').val(response.data.Sommes);
                            $('#edit_Dates').val(response.data.Dates);
                            $('#edit_tauxInteret').val(response.data.TauxInteret);
                            $('#edit_DateRemboursement').val(response.data.DateRemboursement);
                        } else {
                            alert('Erreur lors du chargement des données');
                        }
                    }
                });
            });
            
            // Gestion des boutons de suppression
            $('.delete-btn').click(function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                
                $('#delete_id').val(id);
                $('#delete_name').text(name);
            });
            
            // Fonction pour formater les nombres avec séparateurs de milliers
            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ");
            }
        });
    </script>
</body>
</html>