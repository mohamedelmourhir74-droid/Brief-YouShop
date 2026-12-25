<?php
require_once __DIR__ . '/database.php';

$stmt = $pdo->query(
    'SELECT t.nom AS tag,
    t.id,
    COUNT(a.produit_id) AS total_produits
    FROM tags t
    LEFT JOIN associe a ON a.tag_id = t.id
    GROUP BY t.id, t.nom'
);
$tags = $stmt->fetchAll();


$message = '';
if (isset($_POST['enregistrer'])) {
    $nom = trim($_POST['nom']);
    $id  = $_POST['id_visee'] ?? '';
    if (!empty($nom)) {
        try {

            if ($id !== '') {
                $stmt = $pdo->prepare('UPDATE tags SET nom = :nom WHERE id = :id');
                $stmt->execute([':nom' => $nom, ':id' => $id]);
            }

            if ($id == '') {
                $sql = 'INSERT INTO tags (nom) VALUES (:nom)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([':nom' => $nom]);
                $message = "Tag ajouté avec succès !";
            }

            header('Location: tagsback.php');
            
        } catch (PDOException $e) {
            $message = "Erreur lors de l'ajout : " . $e->getMessage();
        }
        
    }  else {
        $message = "Veuillez remplir tous les champs.";
    }

};




if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $sql1 = 'DELETE FROM tags WHERE id = :id';
    $stmt1 = $pdo->prepare($sql1);
    $stmt1->execute(['id' => $id]);
    header('Location: tagsback.php');
    exit;
}
    




if (isset($_GET['modifie_id'])) {
    $id = $_GET['modifie_id'];
    $sql2 = 'SELECT nom, id FROM tags WHERE id = :id';
    $stmt2 = $pdo->prepare($sql2);
    $stmt2->execute([':id' => $id]);
    $tag_nom = $stmt2->fetch(PDO::FETCH_ASSOC);
}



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
                        <input type="hidden" name="id_visee" value="<?= htmlspecialchars($tag_nom['id']) ?>">
                        <input type="text" class="form-control" name="nom" maxlength="225" value="<?= htmlspecialchars($tag_nom['nom'] ?? '') ?>" required="">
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
                            <tr><td><span class="badge text-bg-info"><?= htmlspecialchars($tag['tag']); ?></span></td><td><?= htmlspecialchars($tag['total_produits']); ?></td><td class="text-nowrap"><a type="button" class="btn btn-sm btn-outline-primary" href="tagsback.php?modifie_id=<?= $tag['id'] ?>" data-nom="Nouveau" data-description="">Modifier</a> <a type="button" href="tagsback.php?delete_id=<?= $tag['id'] ?>" class="btn btn-sm btn-outline-danger" data-supprimer="Nouveau">Supprimer</a></td></tr>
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
                <a href="tagsback.php" class="btn btn-outline-secondary">Annuler</a>
                <button type="button" class="btn btn-danger" id="btn-confirmer" data-bs-dismiss="modal">Supprimer</button>
            </div>
        </div>
    </div>
</div>










<!-- <div class="modal fade" id="modificationModal" tabindex="-1" aria-labelledby="modificationModal" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modificationModal">Modifier un tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex flex-column align-middle">
                    <form name="modificationform">

                        <input type="hidden" name="id">

                        <div>
                            <label for="categorie">Nom du tag</label>
                            <input type="text" name="nom" value="<?= htmlspecialchars($tag_nom['nom']) ?>" class="form-control" id="nom" required>
                            <span id="err-categoriemodif"></span>
                        </div>
                
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" name="confirmer" class="btn btn-success" id="confirmer-participant">Confirmer</button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
</div> -->








<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="app.js"></script>


</body></html>