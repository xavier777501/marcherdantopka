<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Handle Search
$search = $_GET['search'] ?? '';

// Handle Deletion
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM produits WHERE produit_id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: products.php');
    exit;
}

$query = "SELECT p.*, c.nom as categorie_nom FROM produits p LEFT JOIN categories c ON p.categorie_id = c.categorie_id";
if ($search) {
    $query .= " WHERE p.nom LIKE ? OR c.nom LIKE ?";
    $stmt = $pdo->prepare($query);
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query($query);
}
$products = $stmt->fetchAll();

// Function to get status class
function getStatusBadge($qty) {
    if ($qty == 0) return '<span class="badge bg-danger">Rupture</span>';
    if ($qty <= 5) return '<span class="badge bg-warning text-dark">Faible</span>';
    return '<span class="badge bg-success">En stock</span>';
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Gestion des Produits</h3>
    <a href="product_create.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Ajouter un Produit</a>
</div>

<div class="card p-4 mb-4">
    <form class="row g-3" method="GET">
        <div class="col-md-10">
            <input type="text" name="search" class="form-control" placeholder="Rechercher un produit ou une catégorie..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Rechercher</button>
        </div>
    </form>
</div>

<div class="card p-4">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Catégorie</th>
                <th>Prix Achat</th>
                <th>Prix Vente</th>
                <th>Quantité</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['nom']) ?></td>
                <td><?= htmlspecialchars($p['categorie_nom'] ?? 'Sans catégorie') ?></td>
                <td><?= number_format($p['prix_achat'], 0, ',', ' ') ?></td>
                <td><?= number_format($p['prix_vente'], 0, ',', ' ') ?></td>
                <td><?= $p['quantite'] ?></td>
                <td><?= getStatusBadge($p['quantite']) ?></td>
                <td>
                    <a href="product_edit.php?id=<?= $p['produit_id'] ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                    <a href="products.php?delete=<?= $p['produit_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce produit ?')"><i class="bi bi-trash"></i></a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($products)): ?>
            <tr>
                <td colspan="7" class="text-center">Aucun produit trouvé.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
