<?php  
include 'includes/config.php';
// if (!isset($_SESSION['username']) || !isset($_SESSION['PASSWORDS'])) {
//     header('Location: login.php');
//     exit();
// }
?>
<?php
// Messages de confirmation
if(isset($_GET['succes_modification'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Produit modifié avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if(isset($_GET['succes_suppression'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            Produit supprimé avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}

if(isset($_GET['erreur'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            Une erreur s\'est produite. Veuillez réessayer.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Stock - Marchandises</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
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
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 col-md-3 p-0 sidebar">
                <div class="d-flex flex-column p-3">
                    <ul class="nav nav-pills flex-column mb-auto">
                        <li class="nav-item">
                            <a href="#" class="nav-link active">
                                <i class="bi bi-speedometer2"></i> Tableau de bord
                            </a>
                        </li>
                        <li>
                            <a href="entrees.php" class="nav-link">
                                <i class="bi bi-arrow-down-circle"></i> Entrées
                            </a>
                        </li>
                        <li>
                            <a href="sorties.php" class="nav-link">
                                <i class="bi bi-arrow-up-circle"></i> Sorties
                            </a>
                        </li>
                        <li>
                            <a href="local.php" class="nav-link">
                                <i class="bi bi-list-check"></i>Local
                            </a>
                        </li>
                        <li>
                            <a href="sommes.php" class="nav-link">
                                <i class="bi bi-graph-up"></i>Sommes
                            </a>
                        </li>
                        <li>
                            <a href="pivot.php" class="nav-link">
                                <i class="bi bi-people"></i>Pivot
                            </a>
                        </li>
                        <li>
                            <a href="tracteur.php" class="nav-link">
                                <i class="bi bi-people"></i>Tracteur
                            </a>
                        </li>
                    </ul>
                    <div class="mt-auto text-center p-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <small>GestionStock Pro v1.0</small>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-lg-10 col-md-9 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0 text-dark">Tableau de bord</h2>
                    <div>
                        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="bi bi-plus-circle me-1"></i> Nouveau produit
                        </button>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEntryModal">
                            <i class="bi bi-arrow-down-circle me-1"></i> Entrée stock
                        </button>
                        <button class="btn btn-warning ms-2" data-bs-toggle="modal" data-bs-target="#addExitModal">
                            <i class="bi bi-arrow-up-circle me-1"></i> Sortie stock
                        </button>
                    </div>
                </div>

                <!-- Dashboard stats -->
                <div class="row mb-4">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card card-dashboard card-primary text-white">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs fw-bold text-uppercase mb-1">Produits en stock</div>
                                        <div class="h5 mb-0 fw-bold">142</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-box-seam stats-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card card-dashboard card-success text-white">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs fw-bold text-uppercase mb-1">Entrées ce mois</div>
                                        <div class="h5 mb-0 fw-bold">24</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-arrow-down-circle stats-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card card-dashboard card-warning text-white">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs fw-bold text-uppercase mb-1">Sorties ce mois</div>
                                        <div class="h5 mb-0 fw-bold">18</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-arrow-up-circle stats-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card card-dashboard card-danger text-white">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <div class="text-xs fw-bold text-uppercase mb-1">Produits en alerte</div>
                                        <div class="h5 mb-0 fw-bold">7</div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="bi bi-exclamation-triangle stats-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stock table -->
                <!-- Stock table -->
<div class="card shadow mb-4 border-0">
    <div class="card-header py-3 d-flex justify-content-between align-items-center" style="background: linear-gradient(to right, var(--primary-light), var(--secondary)); color: white;">
        <h5 class="m-0 font-weight-bold">État du stock</h5>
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
                        <th>Catégorie</th>
                        <th>Quantité</th>
                        <th>Seuil d'alerte</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php include 'includes/select.php'; ?>
                </tbody>
            </table>
        </div>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-end">
                <li class="page-item disabled">
                    <a class="page-link" href="#" tabindex="-1">Précédent</a>
                </li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item">
                    <a class="page-link" href="#">Suivant</a>
                </li>
            </ul>
        </nav>
    </div>
</div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addProductModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Ajouter un nouveau produit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/product.php" method="POST">
    <div class="mb-3">
        <label for="productName" class="form-label">Nom du produit</label>
        <input type="text" class="form-control" id="productName" name="nom" required>
    </div>
    <div class="mb-3">
        <label for="productCategory" class="form-label">Catégorie</label>
        <select class="form-select" id="productCategory" name="categorie_id" required>
            <option value="">Sélectionner une catégorie</option>
            <?php
            // Récupérer les catégories depuis la base de données
            $categories = $conn->query("SELECT * FROM categories ORDER BY nom");
            while($cat = $categories->fetch_assoc()):
            ?>
            <option value="<?= $cat['id'] ?>"><?= $cat['nom'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="initialQuantity" class="form-label">Quantité initiale</label>
        <input type="number" class="form-control" id="initialQuantity" name="quantite" min="0" required>
    </div>
    <div class="mb-3">
        <label for="alertThreshold" class="form-label">Seuil d'alerte</label>
        <input type="number" class="form-control" id="alertThreshold" name="seuil_alerte" min="0" value="10" required>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" class="btn btn-primary" name="ajouter_produit">Enregistrer</button>
    </div>
</form>
          </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addEntryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle entrée en stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="actions/entree.php" method="POST">
    <div class="mb-3">
        <label for="entryProduct" class="form-label">Produit</label>
        <select class="form-select" id="entryProduct" name="marchandise_id" required>
            <option value="">Sélectionner un produit</option>
            <?php
            // Récupérer les marchandises depuis la base de données
            $marchandises = $conn->query("SELECT * FROM marchandises ORDER BY nom");
            while($m = $marchandises->fetch_assoc()):
            ?>
            <option value="<?= $m['id'] ?>"><?= $m['nom'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="entryQuantity" class="form-label">Quantité</label>
        <input type="number" class="form-control" id="entryQuantity" name="quantite" min="1" required>
    </div>
    <div class="mb-3">
        <label for="entryDate" class="form-label">Date d'entrée</label>
        <input type="date" class="form-control" id="entryDate" name="date_entree" required>
    </div>
    <div class="mb-3">
        <label for="entryNotes" class="form-label">Notes (optionnel)</label>
        <textarea class="form-control" id="entryNotes" name="notes" rows="2"></textarea>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" class="btn btn-success" name="ajouter">Enregistrer l'entrée</button>
    </div>
</form>             
 </div>
            </div>
        </div>
    </div>

    <!-- Add Exit Modal -->
    <div class="modal fade" id="addExitModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nouvelle sortie de stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                <form action="actions/sortie.php" method="POST">
    <div class="mb-3">
        <label for="exitProduct" class="form-label">Produit</label>
        <select class="form-select" id="exitProduct" name="marchandise_id" required>
            <option value="">Sélectionner un produit</option>
            <?php
            // Récupérer les marchandises depuis la base de données
            $marchandises = $conn->query("SELECT * FROM marchandises ORDER BY nom");
            while($m = $marchandises->fetch_assoc()):
            ?>
            <option value="<?= $m['id'] ?>"><?= $m['nom'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="exitQuantity" class="form-label">Quantité</label>
        <input type="number" class="form-control" id="exitQuantity" name="quantite" min="1" required>
    </div>
    <div class="mb-3">
        <label for="exitDestination" class="form-label">Destination</label>
        <input type="text" class="form-control" id="exitDestination" name="destination" value="Ambohimanga" required>
    </div>
    <div class="mb-3">
        <label for="exitDate" class="form-label">Date de sortie</label>
        <input type="date" class="form-control" id="exitDate" name="date_sortie" required>
    </div>
    <div class="mb-3">
        <label for="exitReason" class="form-label">Motif de sortie</label>
        <textarea class="form-control" id="exitReason" name="motif" rows="2" required></textarea>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button type="submit" class="btn btn-warning" name="ajouter_sortie">Enregistrer la sortie</button>
    </div>
</form>
                </div>
            </div>
        </div>
    </div>
<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="actions/up.php" method="POST">
                    <input type="hidden" id="editProductId" name="id">
                    <div class="mb-3">
                        <label for="editProductName" class="form-label">Nom du produit</label>
                        <input type="text" class="form-control" id="editProductName" name="nom" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductCategory" class="form-label">Catégorie</label>
                        <select class="form-select" id="editProductCategory" name="categorie_id" required>
                            <option value="">Sélectionner une catégorie</option>
                            <?php
                            // Récupérer les catégories depuis la base de données
                            $categories = $conn->query("SELECT * FROM categories ORDER BY nom");
                            while($cat = $categories->fetch_assoc()):
                            ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['nom'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editProductQuantity" class="form-label">Quantité</label>
                        <input type="number" class="form-control" id="editProductQuantity" name="quantite" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="editProductSeuil" class="form-label">Seuil d'alerte</label>
                        <input type="number" class="form-control" id="editProductSeuil" name="seuil_alerte" min="0" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary" name="modifier_produit">Modifier</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Product Modal -->
<div class="modal fade" id="deleteProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Supprimer le produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir supprimer le produit : <strong id="deleteProductName"></strong> ?</p>
                <p class="text-danger"><strong>Attention :</strong> Cette action est irréversible.</p>
                <form action="actions/delete.php" method="POST">
                    <input type="hidden" id="deleteProductId" name="id">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger" name="supprimer_produit">Supprimer</button>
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
        // Initialisation des tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Script pour gérer les dates par défaut dans les modales
        document.addEventListener('DOMContentLoaded', function() {
            // Définir la date du jour comme valeur par défaut pour les champs de date
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('entryDate').value = today;
            document.getElementById('exitDate').value = today;
        });
    </script> 
    <script>
    // Script pour remplir les modales avec les données du produit
    document.addEventListener('DOMContentLoaded', function() {
        // Modal d'édition
        var editProductModal = document.getElementById('editProductModal');
        editProductModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var nom = button.getAttribute('data-nom');
            var categorie = button.getAttribute('data-categorie');
            var quantite = button.getAttribute('data-quantite');
            var seuil = button.getAttribute('data-seuil');
            
            var modal = this;
            modal.querySelector('#editProductId').value = id;
            modal.querySelector('#editProductName').value = nom;
            modal.querySelector('#editProductCategory').value = categorie;
            modal.querySelector('#editProductQuantity').value = quantite;
            modal.querySelector('#editProductSeuil').value = seuil;
        });
        
        // Modal de suppression
        var deleteProductModal = document.getElementById('deleteProductModal');
        deleteProductModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var nom = button.getAttribute('data-nom');
            
            var modal = this;
            modal.querySelector('#deleteProductId').value = id;
            modal.querySelector('#deleteProductName').textContent = nom;
        });
    });
</script>
</body>
</html>