<?php
require_once __DIR__ . '/database.php';

$stmt = $pdo->query(
    'SELECT 
    p.nom AS produit,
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


$stmt1 = $pdo->query(
    'SELECT nom, id FROM categories'
);
$categoriesNom = $stmt1->fetchAll();


$stmt2 = $pdo->query(
    'SELECT nom, id FROM tags'
);
$tagsNom = $stmt2->fetchAll();



$message = "";
if (isset($_POST['confirmer'])) {
    $nom = trim($_POST['nom']);
    $description = trim($_POST['description']);
    $quantite = trim($_POST['quantite']);
    $prix = trim($_POST['prix']);
    $image = trim($_POST['image']);
    $categorie_id = $_POST['categorie_id'] ?? '';
    $tag = trim($_POST['tag']);

    if (!empty($nom) && !empty($description) && !empty($quantite) && !empty($prix) && !empty($image) && !empty($categorie_id)) {
        try {
            $sql = 'INSERT INTO produits (nom, description, quantite, prix, image, categorie_id)
            VALUES (:nom, :description, :quantite, :prix, :image, :categorie_id)';

            $stmt = $pdo->prepare($sql);

            $stmt->execute([':nom' => $nom, ':description' => $description, ':quantite' => $quantite, ':prix' => $prix, ':image' => $image, ':categorie_id' => $categorie_id]);

            $recId = $pdo->lastInsertId();
            $sqlAssocie = 'INSERT INTO associe (produit_id, tag_id) VALUES (:recId, :tag)';
            $stmtAssocie = $pdo->prepare($sqlAssocie);
            $stmtAssocie->execute([':recId' => $recId, ':tag' => $tag]);

            $message = "Produit ajouté avec succès !";
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
        }
        
    } else {
        $message = "Veuillez remplir tous les champs.";
    };
};


?>

<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produits — ShopManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php foreach ($produits as $produit): ?>
        <!-- <?= htmlspecialchars($tagNom['id']) ?> -->
        <!-- <img src="<?= htmlspecialchars($produit['image']) ?>" alt="logo" width="100"> -->
    <?php endforeach; ?>
    <!-- <br> -->
    <?php foreach ($categoriesNom as $categorieNom): ?>
        <!-- <?= htmlspecialchars($categorieNom['id']) ?> -->
        <!-- <img src="<?= htmlspecialchars($produit['image']) ?>" alt="logo" width="200"> -->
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
                <li class="nav-item"><a class="nav-link active" href="produitsback.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="categoriesback.php">Catégories</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="tagsback.php">Tags</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div id="message" class="alert alert-success d-none" role="status"></div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Produits</h1>
        <a class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ajoutProduit">+ Ajouter un produit</a>
    </div>
    <div class="card">
        <div class="card-body">
            <input type="search" class="form-control mb-3" data-recherche="" placeholder="Rechercher un produit par nom…" aria-label="Rechercher">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Nom</th><th>Catégorie</th><th>Tags</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td data-nom=""><?= htmlspecialchars($produit['produit']) ?></td>
                                <td><?= htmlspecialchars($produit['categorie']) ?></td>
                                <td><span class="badge text-bg-info"><?= htmlspecialchars($produit['tag']) ?></span></td>
                                <td class="text-nowrap"><?= htmlspecialchars($produit['prix']) ?></td>
                                <td><span class="badge text-bg-success"><?= htmlspecialchars($produit['quantite']) ?> en stock</span></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" href="produit-form.html?id=1">Modifier</a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Ordinateur portable">Supprimer</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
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









<div class="modal fade" id="ajoutProduit" tabindex="-1" aria-labelledby="nouvellePlanteModal"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nouveauParticipantModal">Ajouter une activité</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-column align-middle ">
                    <form name="formDAjout" method="post" action="">

                        <div>
                            <?php if ($message): ?>
                                <p><strong><?= htmlspecialchars($message) ?></strong></p>
                            <?php endif; ?>
                            <label for="name">Nom du produit</label>
                            <input type="text" name="nom" class="form-control" id="nom" required>
                            <span id="err-nom"></span>
                        </div>
                        <div>
                            <label for="sc-name">Description du produit</label>
                            <input type="text" name="description" class="form-control" id="scname" required>
                            <span id="err-scname"></span>
                        </div>
                        <div>
                            <label for="categorie">Quantité</label>
                            <input type="text" name="quantite" class="form-control" id="categorie" required>
                            <span id="err-categorie"></span>
                        </div>
                        <div>
                            <label for="exposition">Prix unitaire</label>
                            <input type="text" name="prix" class="form-control" id="exposition" required>
                            <span id="err-exposition"></span>
                        </div>
                        <div>
                            <label for="watering">URL image</label>
                            <input type="text" name="image" class="form-control" id="watering" required>
                            <span id="err-watering"></span>
                        </div>
                        <div>
                            <label for="quantite">Catégorie</label>
                            <select class="form-select" name="categorie_id" id="categorieSelect">
                                <?php foreach ($categoriesNom as $categorieNom): ?>
                                <option value="<?= htmlspecialchars($categorieNom['id']) ?>"><?= htmlspecialchars($categorieNom['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span id="err-quantite"></span>
                        </div>
                        <div>
                            <label for="prix-unitaire">Le Prix unitaire</label>
                            <select class="form-select" name="tag" id="tagSelect">
                                <?php foreach ($tagsNom as $tagNom): ?>
                                <option value="<?= htmlspecialchars($tagNom['id']) ?>"><?= htmlspecialchars($tagNom['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span id="err-prix"></span>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" name="confirmer" class="btn btn-success" id="confirmer-participant">Confirmer</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>











<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>


</body></html>