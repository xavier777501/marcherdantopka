<?php
require_once 'includes/db.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: categories.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM categories WHERE categorie_id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();
if (!$category) { header('Location: categories.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $description = $_POST['description'] ?? '';

    if ($nom) {
        $stmt = $pdo->prepare("UPDATE categories SET nom = ?, description = ? WHERE categorie_id = ?");
        $stmt->execute([$nom, $description, $id]);
        header('Location: categories.php');
        exit;
    } else {
        $error = "Le nom est obligatoire.";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h3>Modifier la Catégorie</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nom de la catégorie</label>
                    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($category['nom']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category['description']) ?></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="categories.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
