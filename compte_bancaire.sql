-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 13 mars 2026 à 11:53
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `compte_bancaire`
--

-- --------------------------------------------------------

--
-- Structure de la table `audit_compte`
--

CREATE TABLE `audit_compte` (
  `id_audit` int(11) NOT NULL,
  `type_action` varchar(20) DEFAULT NULL,
  `date_mise_a_jour` datetime DEFAULT NULL,
  `numero_compte` int(11) DEFAULT NULL,
  `nom_client` varchar(100) DEFAULT NULL,
  `solde_ancien` decimal(10,2) DEFAULT NULL,
  `solde_nouveau` decimal(10,2) DEFAULT NULL,
  `utilisateur` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `audit_compte`
--

INSERT INTO `audit_compte` (`id_audit`, `type_action`, `date_mise_a_jour`, `numero_compte`, `nom_client`, `solde_ancien`, `solde_nouveau`, `utilisateur`) VALUES
(20, 'ajout', '2026-03-12 10:23:52', 8, 'coco', NULL, 30000.00, 'caisse1'),
(24, 'supprimer', '2026-03-12 10:29:25', 9, 'rado', 10000.00, NULL, NULL),
(25, 'modifier', '2026-03-12 10:29:49', 8, 'coco', 30000.00, 600000.00, 'caisse2'),
(26, 'supprimer', '2026-03-12 10:30:48', 8, 'coco', 600000.00, NULL, 'admin'),
(27, 'ajout', '2026-03-12 10:31:24', 10, 'augy', NULL, 80000.00, 'admin'),
(28, 'ajout', '2026-03-12 18:13:29', 11, 'faobe', NULL, 200000.00, 'admin');

-- --------------------------------------------------------

--
-- Structure de la table `compte`
--

CREATE TABLE `compte` (
  `numero_compte` int(11) NOT NULL,
  `nom_client` varchar(100) DEFAULT NULL,
  `solde` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `compte`
--

INSERT INTO `compte` (`numero_compte`, `nom_client`, `solde`) VALUES
(10, 'augy', 80000.00),
(11, 'faobe', 200000.00);

--
-- Déclencheurs `compte`
--
DELIMITER $$
CREATE TRIGGER `tr_compte_delete` AFTER DELETE ON `compte` FOR EACH ROW INSERT INTO audit_compte
(type_action,date_mise_a_jour,numero_compte,nom_client,solde_ancien,solde_nouveau,utilisateur)
VALUES
('supprimer',NOW(),OLD.numero_compte,OLD.nom_client,OLD.solde,NULL,@utilisateur)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_compte_insert` AFTER INSERT ON `compte` FOR EACH ROW INSERT INTO audit_compte
(type_action,date_mise_a_jour,numero_compte,nom_client,solde_ancien,solde_nouveau,utilisateur)
VALUES
('ajout',NOW(),NEW.numero_compte,NEW.nom_client,NULL,NEW.solde,@utilisateur)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `tr_compte_update` AFTER UPDATE ON `compte` FOR EACH ROW INSERT INTO audit_compte
(type_action,date_mise_a_jour,numero_compte,nom_client,solde_ancien,solde_nouveau,utilisateur)
VALUES
('modifier',NOW(),NEW.numero_compte,NEW.nom_client,OLD.solde,NEW.solde,@utilisateur)
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', 'admin'),
(2, 'caisse1', 'dfa20ae35407c33220be0d23cfb4a456', 'caissier'),
(3, 'caisse2', 'e889416c3d0bdab6fd712e6e16b0fa67', 'caissier');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `audit_compte`
--
ALTER TABLE `audit_compte`
  ADD PRIMARY KEY (`id_audit`);

--
-- Index pour la table `compte`
--
ALTER TABLE `compte`
  ADD PRIMARY KEY (`numero_compte`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `audit_compte`
--
ALTER TABLE `audit_compte`
  MODIFY `id_audit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT pour la table `compte`
--
ALTER TABLE `compte`
  MODIFY `numero_compte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
