<?php
require_once __DIR__ . '/database.php';


$stmt = $pdo->query(
    'SELECT COUNT(id) AS total_produit FROM produits'
);
$produits = $stmt->fetchColumn();

$stmt1 = $pdo->query(
    'SELECT COUNT(id) AS total_categorie FROM categories'
);
$categories = $stmt1->fetchColumn();

$stmt2 = $pdo->query(
    'SELECT COUNT(id) AS total_tag FROM tags'
);
$tags = $stmt2->fetchColumn();

$stmt3 = $pdo->query(
    'SELECT COUNT(id) AS repture_produit FROM produits WHERE quantite = 0'
);
$repture = $stmt3->fetchColumn();

$stmt4 = $pdo->query(
    'SELECT nom FROM produits WHERE quantite = 0'
);
$prdsRep = $stmt4->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Tableau de bord — ShopManager</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">ShopManager</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav nav-pills ms-auto gap-md-2">
                <li class="nav-item"><a class="nav-link active" href="indexback.php">Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="produitsback.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="categoriesback.php">Catégories</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="tagsback.php">Tags</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div id="message" class="alert alert-success d-none" role="status"></div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Tableau de bord</h1>
        
    </div>
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card text-center h-100"><div class="card-body">
                <div class="text-secondary">Produits</div><div class="display-6 "><?= htmlspecialchars($produits) ?></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card text-center h-100"><div class="card-body">
                <div class="text-secondary">Catégories</div><div class="display-6 "><?= htmlspecialchars($categories) ?></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card text-center h-100"><div class="card-body">
                <div class="text-secondary">Tags</div><div class="display-6 "><?= htmlspecialchars($tags) ?></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card text-center h-100"><div class="card-body">
                <div class="text-secondary">En rupture</div><div class="display-6 text-danger"><?= htmlspecialchars($repture) ?></div>
            </div></div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">Produits en rupture</div>
        <ul class="list-group list-group-flush">
            <?php foreach($prdsRep as $prdRep): ?>
                <li class="list-group-item d-flex justify-content-between"><?= htmlspecialchars($prdRep['nom']) ?><a href="produit-form.html?id=3">Réapprovisionner</a></li>
            <?php endforeach; ?>    
        </ul>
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