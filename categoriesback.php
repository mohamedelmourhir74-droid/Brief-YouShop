<?php
require_once __DIR__ . '/database.php';

$stmt = $pdo->query(
    'SELECT 
    c.nom AS categorie,
    c.description,
    COUNT(p.id) AS total_produits
FROM categories c
LEFT JOIN produits p ON p.categorie_id = c.id
GROUP BY c.id, c.nom, c.description'
);
$categories = $stmt->fetchAll();




$message = '';
if (isset($_POST['enregistrer'])) {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);

    if (!empty($nom) && !empty($description)) {
        try {
            $sql = 'INSERT INTO categories (nom, description) VALUES (:nom, :description)';
            $stmt = $pdo->prepare($sql);

            $stmt->execute([':nom' => $nom, ':description' => $description]);
            $message = "Categorie ajouté avec succès !";
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}

?>
<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catégories — ShopManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php foreach ($categories as $categorie): ?>
        <!-- <h3><?= htmlspecialchars($categorie['categorie']) ?></h3> -->
    <?php endforeach; ?>

<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">ShopManager</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav nav-pills ms-auto gap-md-2">
                <li class="nav-item"><a class="nav-link text-white" href="indexback.php">Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="produitsback.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link active" href="categoriesback.php">Catégories</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="tagsback.php">Tags</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div id="message" class="alert alert-success d-none" role="status"></div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Catégories</h1>
        
    </div>
    <div class="row g-3">
        <div class="col-lg-4">
            <form class="card needs-validation" method="post" novalidate="" data-demo="">
                <div class="card-header" data-titre="">Catégorie</div>
                <div class="card-body">
                    <input type="hidden" name="id">
                    <div class="mb-3">
                        <label class="form-label">Nom *</label>
                        <?php if ($message): ?>
                            <p><strong><?= htmlspecialchars($message) ?></strong></p>
                        <?php endif; ?>
                        <input type="text" class="form-control" name="nom" maxlength="225" required="">
                        <div class="invalid-feedback">Le nom est obligatoire.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" maxlength="250"></textarea>
                    </div>
                    <button type="submit" name='enregistrer' class="btn btn-primary">Enregistrer</button>
                    <button type="reset" class="btn btn-outline-secondary">Annuler</button>
                </div>
            </form>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Nom</th><th>Description</th><th>Produits</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach($categories as $categorie): ?>
                            <tr><td><?= htmlspecialchars($categorie['categorie']) ?></td><td><?= htmlspecialchars($categorie['description']) ?></td><td><?= htmlspecialchars($categorie['total_produits']) ?></td><td class="text-nowrap"><button type="button" class="btn btn-sm btn-outline-primary" data-modifier="" data-id="1" data-nom="Informatique" data-description="Ordinateurs et accessoires">Modifier</button> <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Informatique" disabled="">Supprimer</button></td></tr>
                            <!-- <tr><td>Téléphonie</td><td>Smartphones et accessoires</td><td>1</td><td class="text-nowrap"><button type="button" class="btn btn-sm btn-outline-primary" data-modifier="" data-id="2" data-nom="Téléphonie" data-description="Smartphones et accessoires">Modifier</button> <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Téléphonie" disabled="">Supprimer</button></td></tr>
                            <tr><td>Électroménager</td><td>Appareils pour la maison</td><td>1</td><td class="text-nowrap"><button type="button" class="btn btn-sm btn-outline-primary" data-modifier="" data-id="3" data-nom="Électroménager" data-description="Appareils pour la maison">Modifier</button> <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Électroménager" disabled="">Supprimer</button></td></tr> -->
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="confirmation" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmer la suppression</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">Voulez-vous vraiment supprimer « <strong id="nom-element"></strong> » ?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="btn-confirmer" data-bs-dismiss="modal">Supprimer</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>


</body></html>