<?php
require_once 'includes/db.php';
include 'includes/header.php';

$id = $_GET['id'] ?? null;
if (!$id) { header('Location: products.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM produits WHERE produit_id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { header('Location: products.php'); exit; }

$stmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
$categories = $stmt->fetchAll();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST['nom'] ?? '';
    $categorie_id = $_POST['categorie_id'] ?: null;
    $prix_achat = $_POST['prix_achat'] ?? 0;
    $prix_vente = $_POST['prix_vente'] ?? 0;
    $quantite = $_POST['quantite'] ?? 0;

    if ($nom && $prix_achat && $prix_vente) {
        $stmt = $pdo->prepare("UPDATE produits SET nom = ?, categorie_id = ?, prix_achat = ?, prix_vente = ?, quantite = ? WHERE produit_id = ?");
        $stmt->execute([$nom, $categorie_id, $prix_achat, $prix_vente, $quantite, $id]);
        header('Location: products.php');
        exit;
    } else {
        $error = "Veuillez remplir les champs obligatoires.";
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card p-4">
            <h3>Modifier le Produit</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom du produit</label>
                        <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($product['nom']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Catégorie</label>
                        <select name="categorie_id" class="form-select">
                            <option value="">-- Sélectionner --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['categorie_id'] ?>" <?= $product['categorie_id'] == $cat['categorie_id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prix d'achat</label>
                        <input type="number" name="prix_achat" class="form-control" value="<?= $product['prix_achat'] ?>" required step="0.01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prix de vente</label>
                        <input type="number" name="prix_vente" class="form-control" value="<?= $product['prix_vente'] ?>" required step="0.01">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">Quantité en stock</label>
                        <input type="number" name="quantite" class="form-control" value="<?= $product['quantite'] ?>">
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-4">
                    <a href="products.php" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
