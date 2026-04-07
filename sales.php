<?php
require_once 'includes/db.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT v.*, p.nom as produit_nom FROM ventes v JOIN produits p ON v.produit_id = p.produit_id ORDER BY v.date_vente DESC");
$sales = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Historique des Ventes</h3>
    <a href="sale_create.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Enregistrer une Vente</a>
</div>

<div class="card p-4">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Date</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Montant Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($sales as $s): ?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($s['date_vente'])) ?></td>
                <td><?= htmlspecialchars($s['produit_nom']) ?></td>
                <td><?= $s['quantite'] ?></td>
                <td><?= number_format($s['montant_total'], 0, ',', ' ') ?> FCFA</td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($sales)): ?>
            <tr>
                <td colspan="4" class="text-center">Aucune vente enregistrée.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
