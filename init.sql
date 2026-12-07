CREATE DATABASE IF NOT EXISTS e_commerce
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
 
USE e_commerce;

CREATE USER IF NOT EXISTS 'web_user'@'localhost' IDENTIFIED BY 'masterApp2809';
GRANT SELECT, INSERT, UPDATE, DELETE ON e_commerce.* TO 'web_user'@'localhost';
FLUSH PRIVILEGES;

-- -----------------------------------------------------
-- Catégories
-- -----------------------------------------------------
CREATE TABLE categorie (
  categorie_id  INT AUTO_INCREMENT,
  libelle_c     VARCHAR(100) NOT NULL,
  taxe_c        DECIMAL(5,4) NOT NULL DEFAULT 0.2000,
  PRIMARY KEY (categorie_id),
  UNIQUE KEY uq_categorie_libelle (libelle_c)
);
 
-- -----------------------------------------------------
-- Produits
-- promo_p : pourcentage de promotion, NULL = pas de promo
-- url_image_p : NULL = afficher l'image générique
-- -----------------------------------------------------
CREATE TABLE produit (
  p_id           INT AUTO_INCREMENT,
  designation_p  VARCHAR(255) NOT NULL,
  date_in        DATE NOT NULL,
  times_in       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  stock_p        INT NOT NULL DEFAULT 0,
  url_image_p    TEXT NULL,
  promo_p        TINYINT UNSIGNED NULL,
  categorie_id   INT NOT NULL,
  is_deleted     TINYINT NOT NULL DEFAULT 0,
  PRIMARY KEY (p_id),
  CONSTRAINT chk_stock CHECK (stock_p >= 0),
  CONSTRAINT chk_promo CHECK (promo_p IS NULL OR promo_p BETWEEN 1 AND 100),
  CONSTRAINT fk_produit_categorie FOREIGN KEY (categorie_id)
    REFERENCES categorie (categorie_id) ON DELETE RESTRICT
);
 
-- -----------------------------------------------------
-- Historique des prix (le prix courant = ligne la plus récente)
-- -----------------------------------------------------
CREATE TABLE prix_historique (
  prix_id     INT AUTO_INCREMENT,
  p_id        INT NOT NULL,
  prix_ht     DECIMAL(10,2) NOT NULL,
  date_debut  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (prix_id),
  INDEX idx_prix_produit_date (p_id, date_debut),
  CONSTRAINT chk_prix CHECK (prix_ht >= 0),
  CONSTRAINT fk_prix_produit FOREIGN KEY (p_id)
    REFERENCES produit (p_id) ON DELETE CASCADE
);
 
-- -----------------------------------------------------
-- Rôles
-- -----------------------------------------------------
CREATE TABLE role (
  id_role       INT AUTO_INCREMENT,
  libelle_role  VARCHAR(30) NOT NULL,
  PRIMARY KEY (id_role),
  UNIQUE KEY uq_role_libelle (libelle_role)
);
 
-- -----------------------------------------------------
-- Utilisateurs (authentification)
-- user_password : stocker le résultat de password_hash()
-- -----------------------------------------------------
CREATE TABLE `user` (
  user_id          INT AUTO_INCREMENT,
  user_login       VARCHAR(50)  NOT NULL,
  user_password    VARCHAR(255) NOT NULL,
  user_mail        VARCHAR(255) NOT NULL,
  user_date_new    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  user_date_login  DATETIME NULL,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_user_login (user_login),
  UNIQUE KEY uq_user_mail (user_mail)
);

-- -----------------------------------------------------
-- Comptes clients
-- -----------------------------------------------------
CREATE TABLE compte (
  user_id       INT AUTO_INCREMENT,
  prenom_c             VARCHAR(100) NOT NULL,
  nom_c                VARCHAR(100) NOT NULL,
  adresse_livraison_c  TEXT NULL,
  telephone_c          VARCHAR(20) NULL,
  PRIMARY KEY (user_id),
  CONSTRAINT fk_user_id FOREIGN KEY (user_id)
    REFERENCES `user` (user_id) ON DELETE CASCADE
);
 
 
-- -----------------------------------------------------
-- Droits : lien utilisateur <-> rôle
-- -----------------------------------------------------
CREATE TABLE droit (
  user_id  INT NOT NULL,
  id_role  INT NOT NULL,
  PRIMARY KEY (user_id, id_role),
  CONSTRAINT fk_droit_user FOREIGN KEY (user_id)
    REFERENCES `user` (user_id) ON DELETE CASCADE,
  CONSTRAINT fk_droit_role FOREIGN KEY (id_role)
    REFERENCES role (id_role) ON DELETE CASCADE
);

-- -----------------------------------------------------
-- Commandes et lignes de commande
-- -----------------------------------------------------
CREATE TABLE commande (
  commande_id       INT AUTO_INCREMENT,
  numero_commande   VARCHAR(32) NOT NULL,
  user_id           INT NOT NULL,
  statut            ENUM('payee', 'annulee') NOT NULL DEFAULT 'payee',
  adresse_livraison TEXT NOT NULL,
  telephone         VARCHAR(20) NULL,
  total_ht          DECIMAL(10,2) NOT NULL,
  total_tva         DECIMAL(10,2) NOT NULL,
  frais_expedition  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total_ttc         DECIMAL(10,2) NOT NULL,
  mode_paiement     VARCHAR(30) NOT NULL DEFAULT 'carte',
  carte_fin         CHAR(4) NULL,
  date_commande     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (commande_id),
  UNIQUE KEY uq_commande_numero (numero_commande),
  INDEX idx_commande_user_date (user_id, date_commande),
  CONSTRAINT fk_commande_user FOREIGN KEY (user_id)
    REFERENCES `user` (user_id) ON DELETE RESTRICT
);

CREATE TABLE ligne_commande (
  ligne_id          INT AUTO_INCREMENT,
  commande_id       INT NOT NULL,
  p_id              INT NULL,
  designation       VARCHAR(255) NOT NULL,
  quantite          INT NOT NULL,
  prix_unitaire_ht  DECIMAL(10,2) NOT NULL,
  taux_tva          DECIMAL(5,4) NOT NULL,
  total_ligne_ttc   DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (ligne_id),
  INDEX idx_ligne_commande (commande_id),
  CONSTRAINT chk_ligne_quantite CHECK (quantite > 0),
  CONSTRAINT fk_ligne_commande FOREIGN KEY (commande_id)
    REFERENCES commande (commande_id) ON DELETE CASCADE,
  CONSTRAINT fk_ligne_produit FOREIGN KEY (p_id)
    REFERENCES produit (p_id) ON DELETE SET NULL
);
 
-- -----------------------------------------------------
-- Données initiales
-- -----------------------------------------------------
INSERT INTO role (libelle_role) VALUES ('client'), ('admin');
 
INSERT INTO categorie (categorie_id, libelle_c, taxe_c) VALUES
  (1, 'Smartphone', 0.20),
  (2, 'Ordinateur portable', 0.20),
  (3, 'Casque audio', 0.20),
  (4, 'Montre connectée', 0.20),
  (5, 'Tablette', 0.20),
  (6, 'Caméra', 0.20);

-- -----------------------------------------------------
-- Compte administrateur par défaut
-- Identifiant : admin
-- Mot de passe : Admin1234!2026  (À CHANGER après la première connexion)
-- -----------------------------------------------------
INSERT IGNORE INTO `user` (user_login, user_password, user_mail) VALUES
  ('admin',
   '$argon2id$v=19$m=65536,t=4,p=1$a2U1aEdiWVhHVkZCTGFrRw$uDgt/0MMSmb5AeAoXzsdIZksJj0E33ddTQsuPIbZIqM',
   'admin@example.com');

INSERT IGNORE INTO compte (user_id, prenom_c, nom_c)
SELECT user_id, 'Admin', 'Admin' FROM `user` WHERE user_login = 'admin';

INSERT IGNORE INTO droit (user_id, id_role)
SELECT u.user_id, r.id_role
FROM `user` u
INNER JOIN role r ON r.libelle_role = 'admin'
WHERE u.user_login = 'admin';
