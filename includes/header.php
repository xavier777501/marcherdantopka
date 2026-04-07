<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Marché Dantokpa</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap-icons.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { min-height: 100vh; background: #2c3e50; color: white; }
        .sidebar a { color: #bdc3c7; text-decoration: none; padding: 10px 20px; display: block; }
        .sidebar a:hover, .sidebar a.active { background: #34495e; color: white; }
        .main-content { padding: 20px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <div class="py-4 text-center">
                    <h4 class="navbar-brand">Dantokpa Market</h4>
                </div>
                <div class="nav flex-column">
                    <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                    <a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                        <i class="bi bi-grid me-2"></i> Catégories
                    </a>
                    <a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>">
                        <i class="bi bi-box me-2"></i> Produits
                    </a>
                    <a href="sales.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'sales.php' ? 'active' : ''; ?>">
                        <i class="bi bi-cart me-2"></i> Ventes
                    </a>
                    <?php if ($_SESSION['role'] === 'administrateur'): ?>
                    <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                        <i class="bi bi-people me-2"></i> Utilisateurs
                    </a>
                    <?php endif; ?>
                    <hr>
                    <a href="logout.php" class="text-danger">
                        <i class="bi bi-box-arrow-right me-2"></i> Déconnexion
                    </a>
                </div>
            </nav>

            <!-- Main Content Area -->
            <main class="col-md-10 main-content">
                <header class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Bienvenue, <?= $_SESSION['user_name'] ?></h2>
                    <span class="badge bg-primary"><?= ucfirst($_SESSION['role']) ?></span>
                </header>
