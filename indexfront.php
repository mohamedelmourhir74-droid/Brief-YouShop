<?php
require_once __DIR__ . '/database.php';

$stmt = $pdo->query(
    'SELECT 
    p.id,
    p.nom AS produit,
    p.description,
    p.prix,
    p.image,
    p.quantite,
    c.nom AS categorie,
    t.nom AS tag
FROM produits p
INNER JOIN categories c ON p.categorie_id = c.id
LEFT JOIN associe a ON p.id = a.produit_id
LEFT JOIN tags t ON a.tag_id = t.id'
);
$produits = $stmt->fetchAll();



?>
<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalogue — ShopManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html">ShopManager</a>
        <a class="btn btn-outline-light" href="panier.html">
            Panier <span class="badge text-bg-warning" id="compteur">0</span>
        </a>
    </div>
</nav>

<main class="container py-4">
    <div class="alert alert-success d-none" id="message" role="status"></div>
    <h1 class="h3 mb-3">Catalogue</h1>
    <form class="card card-body mb-4" id="filtres" method="get">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="search" class="form-control" name="q" placeholder="Rechercher par nom…" aria-label="Nom">
            </div>
            <div class="col-6 col-md-3">
                <select class="form-select" name="categorie" aria-label="Catégorie">
                    <option value="">Toutes les catégories</option>
                    <option value="1">Informatique</option>
                    <option value="2">Téléphonie</option>
                    <option value="3">Électroménager</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select class="form-select" name="tag" aria-label="Tag">
                    <option value="">Tous les tags</option>
                    <option value="1">Nouveau</option>
                    <option value="2">Promotion</option>
                    <option value="3">Populaire</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <a type="reset" href="./indexfront.php" class="btn btn-outline-secondary">Réinitialiser</a>
            </div>
        </div>
    </form>
    <div class="row g-4">
        <?php foreach ($produits as $produit): ?>
        <div class="col-sm-6 col-lg-4" data-produit="" data-nom="Ordinateur portable" data-categorie="1" data-tags="1">
            <div class="card h-100 shadow-sm">
                <img src="<?= htmlspecialchars($produit['image']) ?>" class="card-img-top object-fit-cover bg-secondary-subtle" height="200" alt="">
                <div class="card-body">
                    <div class="small text-secondary"><?= htmlspecialchars($produit['categorie']) ?></div>
                    <h2 class="h5 card-title"><?= htmlspecialchars($produit['produit']) ?></h2>
                    <span class="badge text-bg-info"><?= htmlspecialchars($produit['tag']) ?></span>
                    <p class="h5 mt-3 mb-0"><?= htmlspecialchars($produit['prix']) ?></p>
                </div>
                <div class="card-footer bg-white d-grid gap-2">
                    <a class="btn btn-outline-secondary" href="prod_details.php?details_id=<?= htmlspecialchars($produit['id']) ?>">Voir les détails</a>
                    <button type="button" class="btn btn-primary" data-ajouter="1">Ajouter au panier</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    
    <p class="text-center text-secondary mt-4 d-none" id="aucun">Aucun produit ne correspond à ta recherche.</p>
</main>

<footer class="text-center text-secondary small py-4">ShopManager</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>


</body></html>