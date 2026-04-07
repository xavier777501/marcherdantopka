<?php
require_once 'includes/db.php';
include 'includes/header.php';

// Access Control
if ($_SESSION['role'] !== 'administrateur') {
    echo '<div class="alert alert-danger">Accès refusé. Réservé aux administrateurs.</div>';
    include 'includes/footer.php';
    exit;
}

// Handle Deletion
if (isset($_GET['delete'])) {
    if ($_GET['delete'] != $_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE utilisateur_id = ?");
        $stmt->execute([$_GET['delete']]);
    }
    header('Location: users.php');
    exit;
}

$stmt = $pdo->query("SELECT utilisateur_id, nom, prenoms, email, role FROM utilisateurs ORDER BY nom ASC");
$users = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Gestion des Utilisateurs</h3>
    <a href="register.php" class="btn btn-primary"><i class="bi bi-person-plus"></i> Ajouter un Utilisateur</a>
</div>

<div class="card p-4">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nom & Prénoms</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['nom'] . ' ' . $u['prenoms']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="badge bg-info text-dark"><?= ucfirst($u['role']) ?></span></td>
                <td>
                    <?php if ($u['utilisateur_id'] != $_SESSION['user_id']): ?>
                    <a href="users.php?delete=<?= $u['utilisateur_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')"><i class="bi bi-person-x"></i></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
