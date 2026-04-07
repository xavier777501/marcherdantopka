<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Stats logic
$stmt = $pdo->query("SELECT COUNT(*) FROM produits");
$total_products = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM categories");
$total_categories = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT SUM(montant_total) FROM ventes");
$total_sales = $stmt->fetchColumn() ?: 0;

$stmt = $pdo->query("SELECT COUNT(*) FROM produits WHERE quantite <= 5 AND quantite > 0");
$low_stock = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM produits WHERE quantite = 0");
$out_of_stock = $stmt->fetchColumn();
?>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-center p-3 text-primary">
            <i class="bi bi-box h1"></i>
            <h3><?= $total_products ?></h3>
            <p class="mb-0 text-muted">Produits</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 text-success">
            <i class="bi bi-cash-stack h1"></i>
            <h3><?= number_format($total_sales, 0, ',', ' ') ?> FCFA</h3>
            <p class="mb-0 text-muted">Ventes Totales</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 text-warning">
            <i class="bi bi-exclamation-triangle h1"></i>
            <h3><?= $low_stock ?></h3>
            <p class="mb-0 text-muted">Stock Faible</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3 text-danger">
            <i class="bi bi-x-circle h1"></i>
            <h3><?= $out_of_stock ?></h3>
            <p class="mb-0 text-muted">Rupture de Stock</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card p-4">
            <h5 class="mb-3">Ventes Récentes</h5>
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Quantité</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT v.*, p.nom as produit_nom FROM ventes v JOIN produits p ON v.produit_id = p.produit_id ORDER BY v.date_vente DESC LIMIT 5");
                    while ($row = $stmt->fetch()): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($row['date_vente'])) ?></td>
                        <td><?= $row['produit_nom'] ?></td>
                        <td><?= $row['quantite'] ?></td>
                        <td><?= number_format($row['montant_total'], 0, ',', ' ') ?> FCFA</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <h5 class="mb-3">Quick Actions</h5>
            <div class="d-grid gap-2">
                <a href="product_create.php" class="btn btn-outline-primary"><i class="bi bi-plus-circle me-1"></i> Ajouter un Produit</a>
                <a href="sale_create.php" class="btn btn-outline-success"><i class="bi bi-cart-plus me-1"></i> Enregistrer une Vente</a>
                <a href="categories.php" class="btn btn-outline-secondary"><i class="bi bi-tag me-1"></i> Gérer les Catégories</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
