<?php
require_once __DIR__ . '/database.php';

$stmt = $pdo->query(
    'SELECT 
    p.id,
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
    $id  = $_POST['id_visee'] ?? '';

    if (!empty($nom) && !empty($description) && !empty($quantite) && !empty($prix) && !empty($image) && !empty($categorie_id)) {
        try {


            if ($id !== '') {
                $stmt = $pdo->prepare('UPDATE produits SET nom = :nom, description = :description, quantite = :quantite, prix = :prix, image = :image, categorie_id = :categorie_id WHERE id = :id');
                $stmt->execute([
                    ':nom' => $nom,
                    ':description' => $description,
                    ':quantite' => $quantite,
                    ':prix' => $prix,
                    ':image' => $image,
                    ':categorie_id' => $categorie_id,
                    ':id' => $id
                ]);
            }


            

            if ($id == '') {
                $sql = 'INSERT INTO produits (nom, description, quantite, prix, image, categorie_id)
                VALUES (:nom, :description, :quantite, :prix, :image, :categorie_id)';

                $stmt = $pdo->prepare($sql);

                $stmt->execute([':nom' => $nom, ':description' => $description, ':quantite' => $quantite, ':prix' => $prix, ':image' => $image, ':categorie_id' => $categorie_id]);

                $recId = $pdo->lastInsertId();
                $sqlAssocie = 'INSERT INTO associe (produit_id, tag_id) VALUES (:recId, :tag)';
                
                $stmtAssocie = $pdo->prepare($sqlAssocie);
                $stmtAssocie->execute([':recId' => $recId, ':tag' => $tag]);

                $message = "Produit ajouté avec succès !";
            }
            header('Location: produitsback.php');
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
        }
        
    } else {
        $message = "Veuillez remplir tous les champs.";
    };
};




if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmtAssoc = $pdo->prepare('DELETE FROM associe WHERE produit_id = :id');
    $stmtAssoc->execute(['id' => $id]);

    $sql1 = 'DELETE FROM produits WHERE id = :id';
    $stmt1 = $pdo->prepare($sql1);
    $stmt1->execute(['id' => $id]);
    header('Location: produitsback.php');
    exit;
}

if (isset($_GET['modifie_id'])) {
    $id = $_GET['modifie_id'];
    $sql2 = 'SELECT p.id, p.nom, p.description, p.quantite, p.prix, p.image, p.categorie_id, a.tag_id
         FROM produits p
         LEFT JOIN associe a ON a.produit_id = p.id
         WHERE p.id = :id';
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([':id' => $id]);
    $produit_modif = $stmt2->fetch(PDO::FETCH_ASSOC);
}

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
        <!-- <h3><?= htmlspecialchars($produit['nom']) ?></h3> -->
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




        <div class="col-12">
            <form class="card form-produit" method="post" action="produitsback.php">
                <div class="card-header"><h2 class="h5 mb-0">Ajouter un produit</h2></div>
                <div class="card-body p-4">
                    <?php if ($message): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>

                    <div class="row g-3">
                        <input type="hidden" name="id_visee" value="<?= htmlspecialchars($produit_modif['id']) ?? '' ?>">
                        <div class="col-md-6">
                            <label class="form-label" for="nom">Nom du produit</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?= htmlspecialchars($produit_modif['nom']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="description">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="<?= htmlspecialchars($produit_modif['description']) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="quantite">Quantité</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" value="<?= htmlspecialchars($produit_modif['quantite']) ?>" min="0" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="prix">Prix unitaire</label>
                            <input type="number" class="form-control" id="prix" name="prix" value="<?= htmlspecialchars($produit_modif['prix']) ?>" min="0" step="0.01" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="image">URL image</label>
                            <input type="text" class="form-control" id="image" name="image" value="<?= htmlspecialchars($produit_modif['image']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="categorie_id">Catégorie</label>
                            <select class="form-select" id="categorie_id" name="categorie_id" required>
                                <?php foreach ($categoriesNom as $categorieNom): ?>
                                    <option value="<?= htmlspecialchars($categorieNom['id']) ?>"><?= htmlspecialchars($categorieNom['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="tag">Tag</label>
                            <select class="form-select" id="tag" name="tag">
                                <option value="">Aucun tag</option>
                                <?php foreach ($tagsNom as $tagNom): ?>
                                    <option value="<?= htmlspecialchars($tagNom['id']) ?>"><?= htmlspecialchars($tagNom['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="reset" class="btn btn-outline-secondary">Annuler</button>
                        <button type="submit" name="confirmer" class="btn btn-success">Confirmer</button>
                    </div>
                </div>
            </form>
        </div>



    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Produits</h1>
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
                                    <a class="btn btn-sm btn-outline-primary" href="produitsback.php?modifie_id=<?= $produit['id'] ?>">Modifier</a>
                                    <a type="button" href="produitsback.php?id=<?= $produit['id'] ?>" class="btn btn-sm btn-outline-danger" data-supprimer="Ordinateur portable">Supprimer</a>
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





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>


</body></html>