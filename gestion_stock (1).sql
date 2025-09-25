-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 22 sep. 2025 à 08:28
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_stock`
--

-- --------------------------------------------------------

--
-- Structure de la table `admine`
--

DROP TABLE IF EXISTS `admine`;
CREATE TABLE IF NOT EXISTS `admine` (
  `id_admine` int NOT NULL AUTO_INCREMENT,
  `username` varchar(250) NOT NULL,
  `pssw` varchar(250) NOT NULL,
  PRIMARY KEY (`id_admine`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `admines`
--

DROP TABLE IF EXISTS `admines`;
CREATE TABLE IF NOT EXISTS `admines` (
  `username` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `PASSWORDS` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `admines`
--

INSERT INTO `admines` (`username`, `PASSWORDS`) VALUES
('JwManjakarivo', 'fity012');

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`, `description`, `created_at`) VALUES
(1, 'boisson', 'toute les boisson', '2025-09-03 09:31:20');

-- --------------------------------------------------------

--
-- Structure de la table `entrees_stock`
--

DROP TABLE IF EXISTS `entrees_stock`;
CREATE TABLE IF NOT EXISTS `entrees_stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `marchandise_id` int NOT NULL,
  `quantite` int NOT NULL,
  `date_entree` date NOT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `marchandise_id` (`marchandise_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `entrees_stock`
--

INSERT INTO `entrees_stock` (`id`, `marchandise_id`, `quantite`, `date_entree`, `notes`, `created_at`) VALUES
(1, 1, 6, '2025-09-03', 'cocola', '2025-09-03 09:32:17'),
(2, 1, 7, '2025-09-03', '', '2025-09-03 09:55:02'),
(3, 1, 4, '2025-09-03', 'entre', '2025-09-03 10:47:03');

--
-- Déclencheurs `entrees_stock`
--
DROP TRIGGER IF EXISTS `after_entree_stock`;
DELIMITER $$
CREATE TRIGGER `after_entree_stock` AFTER INSERT ON `entrees_stock` FOR EACH ROW BEGIN
    UPDATE marchandises 
    SET quantite = quantite + NEW.quantite 
    WHERE id = NEW.marchandise_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `locals`
--

DROP TABLE IF EXISTS `locals`;
CREATE TABLE IF NOT EXISTS `locals` (
  `id_local` int NOT NULL AUTO_INCREMENT,
  `nom_person` varchar(200) NOT NULL,
  `marchandise` varchar(250) NOT NULL,
  `prix` int NOT NULL,
  `dates` date NOT NULL,
  PRIMARY KEY (`id_local`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `locals`
--

INSERT INTO `locals` (`id_local`, `nom_person`, `marchandise`, `prix`, `dates`) VALUES
(2, 'Saralucia', 'Vary', 14, '2025-09-19');

-- --------------------------------------------------------

--
-- Structure de la table `marchandises`
--

DROP TABLE IF EXISTS `marchandises`;
CREATE TABLE IF NOT EXISTS `marchandises` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `categorie_id` int NOT NULL,
  `quantite` int DEFAULT '0',
  `seuil_alerte` int DEFAULT '10',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `categorie_id` (`categorie_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `marchandises`
--

INSERT INTO `marchandises` (`id`, `nom`, `categorie_id`, `quantite`, `seuil_alerte`, `created_at`, `updated_at`) VALUES
(1, 'fanta', 1, 28, 10, '2025-09-03 09:31:45', '2025-09-03 11:25:03');

-- --------------------------------------------------------

--
-- Structure de la table `pivot`
--

DROP TABLE IF EXISTS `pivot`;
CREATE TABLE IF NOT EXISTS `pivot` (
  `id_pv` int NOT NULL AUTO_INCREMENT,
  `produit` varchar(100) NOT NULL,
  `quantite_initial` int NOT NULL,
  `quantite_restante` int NOT NULL,
  `repartition` varchar(100) DEFAULT NULL,
  `destination` varchar(100) DEFAULT NULL,
  `quantite_repartie` int DEFAULT '0',
  `date_operation` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pv`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `pivot`
--

INSERT INTO `pivot` (`id_pv`, `produit`, `quantite_initial`, `quantite_restante`, `repartition`, `destination`, `quantite_repartie`, `date_operation`) VALUES
(1, 'PN', 52, 37, 'Carton', 'Fasitsara', 11, '2025-09-09 11:29:28');

-- --------------------------------------------------------

--
-- Structure de la table `sorties_stock`
--

DROP TABLE IF EXISTS `sorties_stock`;
CREATE TABLE IF NOT EXISTS `sorties_stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `marchandise_id` int NOT NULL,
  `quantite` int NOT NULL,
  `destination` varchar(255) NOT NULL DEFAULT 'Ambohimanga',
  `date_sortie` date NOT NULL,
  `motif` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `marchandise_id` (`marchandise_id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `sorties_stock`
--

INSERT INTO `sorties_stock` (`id`, `marchandise_id`, `quantite`, `destination`, `date_sortie`, `motif`, `created_at`) VALUES
(1, 1, 7, 'Ambohimanga', '2025-09-03', 'sortie', '2025-09-03 09:32:39');

--
-- Déclencheurs `sorties_stock`
--
DROP TRIGGER IF EXISTS `after_sortie_stock`;
DELIMITER $$
CREATE TRIGGER `after_sortie_stock` AFTER INSERT ON `sorties_stock` FOR EACH ROW BEGIN
    UPDATE marchandises 
    SET quantite = quantite - NEW.quantite 
    WHERE id = NEW.marchandise_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `trac`
--

DROP TABLE IF EXISTS `trac`;
CREATE TABLE IF NOT EXISTS `trac` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(250) NOT NULL,
  `retrait` int NOT NULL,
  `dates` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `trac`
--

INSERT INTO `trac` (`id`, `nom`, `retrait`, `dates`) VALUES
(2, 'alpha', 25000, '2025-09-22');

-- --------------------------------------------------------

--
-- Structure de la table `trosa`
--

DROP TABLE IF EXISTS `trosa`;
CREATE TABLE IF NOT EXISTS `trosa` (
  `id_tr` int NOT NULL AUTO_INCREMENT,
  `Nom` varchar(100) NOT NULL,
  `Sommes` decimal(10,2) NOT NULL,
  `Dates` date NOT NULL,
  `DateRemboursement` date NOT NULL,
  `TauxInteret` decimal(5,2) DEFAULT '10.00',
  `SommeAvecInteret` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id_tr`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `trosa`
--

INSERT INTO `trosa` (`id_tr`, `Nom`, `Sommes`, `Dates`, `DateRemboursement`, `TauxInteret`, `SommeAvecInteret`) VALUES
(1, 'Tokyo', 2000.00, '2025-09-09', '2025-10-09', 10.00, 2200.00);

-- --------------------------------------------------------

--
-- Doublure de structure pour la vue `vue_stock`
-- (Voir ci-dessous la vue réelle)
--
DROP VIEW IF EXISTS `vue_stock`;
CREATE TABLE IF NOT EXISTS `vue_stock` (
`categorie` varchar(100)
,`created_at` timestamp
,`etat_stock` varchar(7)
,`id` int
,`marchandise` varchar(255)
,`quantite` int
,`seuil_alerte` int
,`updated_at` timestamp
);

-- --------------------------------------------------------

--
-- Structure de la vue `vue_stock`
--
DROP TABLE IF EXISTS `vue_stock`;

DROP VIEW IF EXISTS `vue_stock`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vue_stock`  AS SELECT `m`.`id` AS `id`, `m`.`nom` AS `marchandise`, `c`.`nom` AS `categorie`, `m`.`quantite` AS `quantite`, `m`.`seuil_alerte` AS `seuil_alerte`, (case when (`m`.`quantite` <= 0) then 'Rupture' when (`m`.`quantite` <= `m`.`seuil_alerte`) then 'Alerte' else 'Normal' end) AS `etat_stock`, `m`.`created_at` AS `created_at`, `m`.`updated_at` AS `updated_at` FROM (`marchandises` `m` join `categories` `c` on((`m`.`categorie_id` = `c`.`id`))) ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
