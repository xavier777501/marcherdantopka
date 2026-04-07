CREATE DATABASE IF NOT EXISTS gestion_marche_dantokpa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_marche_dantokpa;

CREATE TABLE IF NOT EXISTS utilisateurs (
    utilisateur_id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenoms VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('administrateur', 'gestionnaire') DEFAULT 'gestionnaire'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    categorie_id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produits (
    produit_id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    categorie_id INT,
    prix_achat DECIMAL(10, 2) NOT NULL,
    prix_vente DECIMAL(10, 2) NOT NULL,
    quantite INT DEFAULT 0,
    statut VARCHAR(20) DEFAULT 'en stock',
    FOREIGN KEY (categorie_id) REFERENCES categories(categorie_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ventes (
    vente_id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT,
    date_vente DATETIME DEFAULT CURRENT_TIMESTAMP,
    quantite INT NOT NULL,
    montant_total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(produit_id) ON DELETE SET NULL
) ENGINE=InnoDB;
