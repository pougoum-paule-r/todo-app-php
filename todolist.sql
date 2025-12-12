-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 12 déc. 2025 à 21:44
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `todolist`
--

-- --------------------------------------------------------

--
-- Structure de la table `todo`
--

CREATE TABLE `todo` (
  `id` bigint(20) NOT NULL,
  `title` varchar(2048) NOT NULL,
  `done` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `todo`
--

INSERT INTO `todo` (`id`, `title`, `done`, `created_at`) VALUES
(1, 'Arroser les plantes', 0, '2025-12-11 01:02:20'),
(2, 'Terminer l\'activité 7 du module Approche agile', 1, '2025-12-11 01:02:20'),
(3, 'Appeler le technicien qui répare mon ancien tél', 0, '2025-12-11 01:02:20'),
(4, 'Acheter le riz et du lait', 0, '2025-12-11 01:02:20'),
(5, 'Arroser les plantes', 0, '2025-12-11 01:02:53'),
(6, 'Terminer l\'activité 7 du module Approche agile', 1, '2025-12-11 01:02:53'),
(7, 'Appeler le technicien qui répare mon ancien tél', 0, '2025-12-11 01:02:53'),
(8, 'Acheter le riz et du lait', 0, '2025-12-11 01:02:53'),
(9, 'Arroser les plantes', 1, '2025-12-11 01:05:13'),
(10, 'Terminer l\'activité 7 du module Approche agile', 0, '2025-12-11 01:05:13'),
(11, 'Appeler le technicien qui répare mon ancien tél', 0, '2025-12-11 01:05:13'),
(12, 'Acheter le riz et du lait', 0, '2025-12-11 01:05:13'),
(14, 'manger le pain chocolat', 1, '2025-12-11 01:41:32'),
(15, 'manger la nourriture de chloé', 0, '2025-12-12 11:57:21');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `todo`
--
ALTER TABLE `todo`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `todo`
--
ALTER TABLE `todo`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
