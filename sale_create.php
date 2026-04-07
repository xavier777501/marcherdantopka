<?php
require_once 'includes/db.php';
include 'includes/header.php';

$stmt = $pdo->query("SELECT * FROM produits WHERE quantite > 0 ORDER BY nom ASC");
$products = $stmt->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produit_id = $_POST['produit_id'] ?? null;
    $quantite_vendue = intval($_POST['quantite'] ?? 0);

    if ($produit_id && $quantite_vendue > 0) {
        // Check availability
        $stmt = $pdo->prepare("SELECT nom, quantite, prix_vente FROM produits WHERE produit_id = ?");
        $stmt->execute([$produit_id]);
        $product = $stmt->fetch();

        if ($product && $product['quantite'] >= $quantite_vendue) {
            $montant_total = $product['prix_vente'] * $quantite_vendue;
            
            try {
                $pdo->beginTransaction();

                // 1. Record sale
                $stmt = $pdo->prepare("INSERT INTO ventes (produit_id, quantite, montant_total) VALUES (?, ?, ?)");
                $stmt->execute([$produit_id, $quantite_vendue, $montant_total]);

                // 2. Decrement stock
                $stmt = $pdo->prepare("UPDATE produits SET quantite = quantite - ? WHERE produit_id = ?");
                $stmt->execute([$quantite_vendue, $produit_id]);

                $pdo->commit();
                header('Location: sales.php');
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                $error = "Une erreur est survenue lors de la transaction.";
            }
        } else {
            $error = "Quantité insuffisante en stock ! (Disponible: " . ($product['quantite'] ?? 0) . ")";
        }
    } else {
        $error = "Veuillez remplir correctement tous les champs.";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4">
            <h3>Enregistrer une Vente</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Produit</label>
                    <select name="produit_id" class="form-select" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['produit_id'] ?>"><?= htmlspecialchars($p['nom']) ?> (Stock: <?= $p['quantite'] ?>) - <?= number_format($p['prix_vente'], 0, ',', ' ') ?> FCFA</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Quantité vendue</label>
                    <input type="number" name="quantite" class="form-control" min="1" required>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="sales.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-success">Confirmer la vente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
