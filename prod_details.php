<?php 
require_once __DIR__ . '/database.php';

if (isset($_GET['details_id'])) {
    $id_details = $_GET['details_id'];

    $stmt = $pdo->prepare(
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
        LEFT JOIN tags t ON a.tag_id = t.id
        WHERE p.id = ?'
    );
    $stmt->execute([$id_details]);
    $details_prod = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>
<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails du produit — ShopManager</title>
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
    <a href="indexfront.php" class="btn btn-link px-0 mb-3">← Retour au catalogue</a>
    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-5">
                <img id="p-image" class="img-fluid rounded-start w-100 h-100 object-fit-cover bg-secondary-subtle" style="min-height:280px" src="<?= htmlspecialchars($details_prod['image']) ?>" alt="">
            </div>
            <div class="col-md-7">
                <div class="card-body p-4">
                    <div class="text-secondary" id="p-categorie"><?= htmlspecialchars($details_prod['categorie']) ?></div>
                    <h1 class="h3" id="p-nom"><?= htmlspecialchars($details_prod['produit']) ?></h1>
                    <span class="badge text-bg-info" id="p-tag"><?= htmlspecialchars($details_prod['tag']) ?></span>
                    <p class="h3 my-3" id="p-prix"><?= htmlspecialchars($details_prod['prix']) ?> DH</p>
                    <p id="p-stock"><?= htmlspecialchars($details_prod['quantite']) ?> en stock</p>
                    <button type="button" class="btn btn-primary" id="p-ajouter">Ajouter au panier</button>
                </div>
            </div>
        </div>
        <div class="card-body border-top p-4">
            <h2 class="h5">Description complète</h2>
            <p id="p-description"><?= htmlspecialchars($details_prod['description']) ?></p>
        </div>
    </div>

    
</div>



</main>

<footer class="text-center text-secondary small py-4">ShopManager</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>


</body>
</html>