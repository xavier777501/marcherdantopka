<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Handle Deletion
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE categorie_id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: categories.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
$categories = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Gestion des Catégories</h3>
    <a href="category_create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter une Catégorie</a>
</div>

<div class="card p-4">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['categorie_id'] ?></td>
                <td><?= htmlspecialchars($cat['nom']) ?></td>
                <td><?= htmlspecialchars($cat['description']) ?></td>
                <td>
                    <a href="category_edit.php?id=<?= $cat['categorie_id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                    <a href="categories.php?delete=<?= $cat['categorie_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette catégorie ?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
            <tr>
                <td colspan="4" class="text-center">Aucune catégorie trouvée.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
