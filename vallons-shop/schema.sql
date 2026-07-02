-- ============================================================
-- VALLONS — schéma de la base de données
-- Importer avec : mysql -u root -p < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS vallons_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vallons_shop;

-- ---------- Catégories ----------
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------- Produits ----------
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    sku VARCHAR(30) NOT NULL UNIQUE,
    description TEXT,
    material VARCHAR(150),
    price_cents INT NOT NULL,          -- prix en centimes pour éviter les erreurs d'arrondi
    stock INT NOT NULL DEFAULT 0,
    color VARCHAR(50),
    image_emoji VARCHAR(10) DEFAULT '🧥', -- espace réservé visuel, remplaçable par une vraie image
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

-- ---------- Tailles disponibles par produit ----------
CREATE TABLE IF NOT EXISTS product_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    size VARCHAR(10) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Commandes ----------
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_ref VARCHAR(20) NOT NULL UNIQUE,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    shipping_address TEXT NOT NULL,
    total_cents INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'en attente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL, -- copie figée au moment de la commande
    size VARCHAR(10),
    unit_price_cents INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- ============================================================
-- Données de démonstration
-- ============================================================

INSERT INTO categories (name, slug) VALUES
    ('Manteaux', 'manteaux'),
    ('Pulls', 'pulls'),
    ('Chemises', 'chemises'),
    ('Accessoires', 'accessoires');

INSERT INTO products (category_id, name, slug, sku, description, material, price_cents, stock, color, image_emoji) VALUES
    (1, 'Manteau Ferrière', 'manteau-ferriere', 'VL-MAN-001', 'Manteau long à col montant, coupe droite. Pensé pour couper le vent sans jamais alourdir la silhouette.', 'Laine mérinos 90%, cachemire 10%', 24500, 12, 'Ardoise', '🧥'),
    (1, 'Parka Belledonne', 'parka-belledonne', 'VL-MAN-002', 'Parka technique doublée, capuche ajustable. Le vestiaire de montagne repensé pour la ville.', 'Coton ciré, doublure laine recyclée', 28900, 8, 'Vert mousse', '🧥'),
    (2, 'Pull Vercors', 'pull-vercors', 'VL-PUL-001', 'Col rond épais, tricot torsadé fait à la main. Une pièce qui se porte dix ans.', 'Laine des Alpes 100%', 12900, 20, 'Écru', '🧶'),
    (2, 'Pull Chartreuse', 'pull-chartreuse', 'VL-PUL-002', 'Col roulé fin, coupe ajustée. Sobre en façade, doux au toucher.', 'Mérinos extrafin', 13900, 15, 'Ardoise', '🧶'),
    (3, 'Chemise Isère', 'chemise-isere', 'VL-CHE-001', 'Chemise en flanelle brossée, boutons en corne naturelle.', 'Coton flanelle 100%', 8900, 25, 'Larix', '👔'),
    (3, 'Chemise Oisans', 'chemise-oisans', 'VL-CHE-002', 'Popeline légère, coupe droite sans fioritures.', 'Coton popeline bio', 7900, 18, 'Glacier', '👔'),
    (4, 'Écharpe Taillefer', 'echarpe-taillefer', 'VL-ACC-001', 'Écharpe tissée à la main, frange brute.', 'Laine et lin', 4900, 30, 'Moss', '🧣'),
    (4, 'Bonnet Grand Veymont', 'bonnet-grand-veymont', 'VL-ACC-002', 'Bonnet côtelé, revers large.', 'Laine mérinos', 3200, 40, 'Ardoise', '🧢');

INSERT INTO product_sizes (product_id, size, stock) VALUES
    (1,'S',3),(1,'M',5),(1,'L',3),(1,'XL',1),
    (2,'S',2),(2,'M',3),(2,'L',2),(2,'XL',1),
    (3,'S',5),(3,'M',7),(3,'L',5),(3,'XL',3),
    (4,'S',4),(4,'M',6),(4,'L',4),(4,'XL',1),
    (5,'S',6),(5,'M',8),(5,'L',7),(5,'XL',4),
    (6,'S',4),(6,'M',6),(6,'L',5),(6,'XL',3),
    (7,'Unique',30),
    (8,'Unique',40);
