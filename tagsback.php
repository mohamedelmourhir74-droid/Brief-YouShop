<?php
require_once __DIR__ . '/database.php';

$stmt = $pdo->query(
    'SELECT t.nom AS tag,
    COUNT(a.produit_id) AS total_produits
    FROM tags t
    LEFT JOIN associe a ON a.tag_id = t.id
    GROUP BY t.id, t.nom'

    // 'SELECT t.nom AS tag,
    //         COUNT(a.produit_id) AS total_produits
    //  FROM tags t
    //  LEFT JOIN associe a ON a.tag_id = t.id
    //  GROUP BY t.id, t.nom'
);
$tags = $stmt->fetchAll();


$message = '';
if (isset($_POST['enregistrer'])) {
    $nom = trim($_POST['nom']);

    if (!empty($nom)) {
        try {
            $sql = 'INSERT INTO tags (nom) VALUES (:nom)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':nom' => $nom]);
            $message = "Tag ajouté avec succès !";
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
        }
        
    }  else {
        $message = "Veuillez remplir tous les champs.";
    }
};

?>
<!DOCTYPE html>
<html lang="fr"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tags — ShopManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<?php foreach ($tags as $tag): ?>
    <!-- <h3><?= htmlspecialchars($tag['tag']); ?></h3> -->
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
                <li class="nav-item"><a class="nav-link text-white" href="categoriesback.php">Catégories</a></li>
                <li class="nav-item"><a class="nav-link active" href="tagsback.php">Tags</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div id="message" class="alert alert-success d-none" role="status"></div>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Tags</h1>
        
    </div>
    <div class="row g-3">
        <div class="col-lg-4">
            <form class="card needs-validation" method="post" novalidate="" data-demo="">
                <div class="card-header" data-titre="">Tag</div>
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
                    <button type="submit" name="enregistrer" class="btn btn-primary">Enregistrer</button>
                    <button type="reset" class="btn btn-outline-secondary">Annuler</button>
                </div>
            </form>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Nom</th><th>Produits</th><th>Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($tags as $tag): ?>
                            <tr><td><span class="badge text-bg-info"><?= htmlspecialchars($tag['tag']); ?></span></td><td><?= htmlspecialchars($tag['total_produits']); ?></td><td class="text-nowrap"><button type="button" class="btn btn-sm btn-outline-primary" data-modifier="" data-id="1" data-nom="Nouveau" data-description="">Modifier</button> <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Nouveau">Supprimer</button></td></tr>
                            <!-- <tr><td><span class="badge text-bg-info">Promotion</span></td><td>1</td><td class="text-nowrap"><button type="button" class="btn btn-sm btn-outline-primary" data-modifier="" data-id="2" data-nom="Promotion" data-description="">Modifier</button> <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Promotion">Supprimer</button></td></tr>
                            <tr><td><span class="badge text-bg-info">Populaire</span></td><td>1</td><td class="text-nowrap"><button type="button" class="btn btn-sm btn-outline-primary" data-modifier="" data-id="3" data-nom="Populaire" data-description="">Modifier</button> <button type="button" class="btn btn-sm btn-outline-danger" data-supprimer="Populaire">Supprimer</button></td></tr> -->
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