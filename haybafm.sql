-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : dim. 05 oct. 2025 à 17:47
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
-- Base de données : `haybafm`
--

DELIMITER $$
--
-- Procédures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `Insert1001Articles` ()   BEGIN
    DECLARE i INT DEFAULT 1;
    WHILE i <= 100 DO
        INSERT INTO `articles` (
            `statut_article_id`, 
            `categorie_article_id`, 
            `employe_id`, 
            `titre`, 
            `subtitle`, 
            `slug`, 
            `description`, 
            `image`, 
            `created_at`, 
            `updated_at`
        ) VALUES (
            1, 
            1, 
            1, 
            CONCAT('Article de test ', i), 
            CONCAT('Sous-titre article ', i), 
            CONCAT('article-test-', i), 
            CONCAT('Description de l''article de test ', i), 
            'article/image1', 
            NOW(), 
            NOW()
        );
        SET i = i + 1;
    END WHILE;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `Insert100Articles` ()   BEGIN
    DECLARE i INT DEFAULT 1;
    WHILE i <= 100 DO
        INSERT INTO `articles` (
            `statut_article_id`, 
            `categorie_article_id`, 
            `employee_id`, 
            `titre`, 
            `subtitle`, 
            `slug`, 
            `description`, 
            `image`, 
            `created_at`, 
            `updated_at`
        ) VALUES (
            1, 
            1, 
            1, 
            CONCAT('Article de test ', i), 
            CONCAT('Sous-titre article ', i), 
            CONCAT('article-test-', i), 
            CONCAT('Description de l''article de test ', i), 
            'article/image1', 
            NOW(), 
            NOW()
        );
        SET i = i + 1;
    END WHILE;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `Insert101Articles` ()   BEGIN
    DECLARE i INT DEFAULT 1;
    WHILE i <= 100 DO
        INSERT INTO `articles` (
            `statut_article_id`, 
            `categorie_article_id`, 
            `employe_id`, 
            `titre`, 
            `subtitle`, 
            `slug`, 
            `description`, 
            `image`, 
            `created_at`, 
            `updated_at`
        ) VALUES (
            1, 
            1, 
            1, 
            CONCAT('Article de test ', i), 
            CONCAT('Sous-titre article ', i), 
            CONCAT('article-test-', i), 
            CONCAT('Description de l''article de test ', i), 
            'article/image1', 
            NOW(), 
            NOW()
        );
        SET i = i + 1;
    END WHILE;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Structure de la table `abonnements`
--

CREATE TABLE `abonnements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `type_abonnement` enum('mensuel','annuel','premium') NOT NULL DEFAULT 'mensuel',
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `statut` enum('actif','expire','annule','suspendu') NOT NULL DEFAULT 'actif',
  `montant` decimal(10,2) DEFAULT NULL,
  `transaction_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `articles`
--

CREATE TABLE `articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `statut_article_id` bigint(20) UNSIGNED NOT NULL,
  `categorie_article_id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type_article_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `article_interactions`
--

CREATE TABLE `article_interactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('like','dislike','commentaire','vue') NOT NULL,
  `contenu` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `article_tags`
--

CREATE TABLE `article_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `article_id` bigint(20) UNSIGNED NOT NULL,
  `tag_article_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categorie_articles`
--

CREATE TABLE `categorie_articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categorie_media`
--

CREATE TABLE `categorie_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categorie_media`
--

INSERT INTO `categorie_media` (`id`, `libelle`, `description`, `created_at`, `updated_at`) VALUES
(1, 'politique', NULL, '2025-10-04 20:04:21', '2025-10-04 20:04:21'),
(2, 'culture', NULL, '2025-10-04 20:47:01', '2025-10-04 20:47:01'),
(3, 'music', NULL, '2025-10-04 21:00:08', '2025-10-04 21:00:08'),
(4, 'comedy', NULL, '2025-10-04 22:21:27', '2025-10-04 22:21:27'),
(5, 'podcast', NULL, '2025-10-04 22:24:43', '2025-10-04 22:24:43'),
(6, 'talk-show', NULL, '2025-10-04 23:09:59', '2025-10-04 23:09:59'),
(7, 'interview', NULL, '2025-10-04 23:18:21', '2025-10-04 23:18:21'),
(8, 'actualite', NULL, '2025-10-04 23:20:09', '2025-10-04 23:20:09'),
(9, 'international', NULL, '2025-10-04 23:21:23', '2025-10-04 23:21:23'),
(10, 'societe', NULL, '2025-10-04 23:22:39', '2025-10-04 23:22:39'),
(11, 'sport', NULL, '2025-10-04 23:25:29', '2025-10-04 23:25:29');

-- --------------------------------------------------------

--
-- Structure de la table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_contact_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `sujet` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contributions`
--

CREATE TABLE `contributions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `sujet` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `media_paths` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`media_paths`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `demande_devis`
--

CREATE TABLE `demande_devis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `entreprise` varchar(255) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(20) NOT NULL,
  `secteur` varchar(255) NOT NULL,
  `offre` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `dons`
--

CREATE TABLE `dons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `montant` decimal(10,2) NOT NULL,
  `moyen_paiement` varchar(255) NOT NULL,
  `date_dons` date NOT NULL,
  `devise` varchar(255) NOT NULL DEFAULT 'XOF',
  `reference` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en_attente',
  `date_confirmation` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `employes`
--

CREATE TABLE `employes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `statut` enum('actif','inactif','suspendu') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `employes`
--

INSERT INTO `employes` (`id`, `user_id`, `statut`, `created_at`, `updated_at`) VALUES
(1, 1, 'actif', '2025-10-04 20:02:47', '2025-10-04 20:02:47');

-- --------------------------------------------------------

--
-- Structure de la table `evenements`
--

CREATE TABLE `evenements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `objectif` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `genres`
--

CREATE TABLE `genres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `genres`
--

INSERT INTO `genres` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'admin', '2025-10-04 20:02:47', '2025-10-04 20:02:47');

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `localites`
--

CREATE TABLE `localites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `localites`
--

INSERT INTO `localites` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'abidjan', '2025-10-04 20:02:47', '2025-10-04 20:02:47');

-- --------------------------------------------------------

--
-- Structure de la table `media`
--

CREATE TABLE `media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type_media_id` bigint(20) UNSIGNED NOT NULL,
  `statut_media_id` bigint(20) UNSIGNED NOT NULL,
  `categorie_media_id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `subtitle` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `media`
--

INSERT INTO `media` (`id`, `type_media_id`, `statut_media_id`, `categorie_media_id`, `employe_id`, `titre`, `subtitle`, `slug`, `description`, `url`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 'Trump réélu : ce qui va changer | Une leçon de géopolitique | ARTE', 'La future administration de Donald Trump se dessine déjà aux Etats-Unis, dix jours après l\'élection présidentielle et la victoire du candidat républicain dans la course à la Maison Blanche', 'trump-reelu-ce-qui-va-changer-une-lecon-de-geopolitique-arte', '<div id=\"expanded\" class=\"style-scope ytd-text-inline-expander\" style=\"text-align: justify;\">La future administration de Donald Trump se dessine d&eacute;j&agrave; aux Etats-Unis, dix jours apr&egrave;s l\'&eacute;lection pr&eacute;sidentielle et la victoire du candidat r&eacute;publicain dans la course &agrave; la Maison Blanche. Que peut-on attendre de Trump ? Pour en parler, &Eacute;milie Aubry a re&ccedil;u Alexandra de Hoop Scheffer, la pr&eacute;sidente du groupe de r&eacute;flexion German Marshall Fund.</div>\r\n<div id=\"snippet\" class=\"style-scope ytd-text-inline-expander\"></div>\r\n<div class=\"style-scope ytd-watch-metadata\">\r\n<div id=\"video-summary\" class=\"style-scope ytd-structured-description-content-renderer\"></div>\r\n<div id=\"merch-shelf\" class=\"style-scope ytd-structured-description-content-renderer\"></div>\r\n<div id=\"items\" class=\"style-scope ytd-structured-description-content-renderer\">\r\n<div id=\"header\" class=\"style-scope ytd-video-description-transcript-section-renderer\"></div>\r\n</div>\r\n</div>', 'https://www.youtube.com/watch?v=inEu_Jjb8kE', '2025-10-04 20:04:21', '2025-10-04 20:23:56'),
(2, 2, 1, 3, 1, 'L’Inquisition', 'Épisode 5/5', 'linquisition', '<p><a class=\"svelte-1t7i9vq\" href=\"https://www.radiofrance.fr/franceinter/podcasts/serie-les-cathares-vrais-heretiques-ou-invention-de-l-eglise\" data-testid=\"link\">&laquo; Les cathares&nbsp;: vrais h&eacute;r&eacute;tiques ou invention de l&rsquo;&Eacute;glise&nbsp;? &raquo;</a></p>', 'https://embed.radiofrance.fr/franceinter/diffusion/e32c4536-8450-4c14-8f22-19ce3e5d142f', '2025-10-04 20:47:01', '2025-10-04 21:05:04'),
(3, 2, 1, 5, 1, 'LEGEND', 'Célébrité ou anonyme, LEGEND donne la parole à tous ceux qui ont des parcours de vie extraordinaires à partager.', 'legend', '<p>Rendez-vous toutes les semaines pour d&eacute;couvrir 4 nouvelles interviews en podcast.</p>\r\n<p>&nbsp;</p>\r\n<p>Pour toutes demandes de partenariats :&nbsp;legend@influxcrew.com</p>\r\n<p>&nbsp;</p>\r\n<p>Retrouvez-nous sur tous les r&eacute;seaux LEGEND !</p>', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', '2025-10-04 22:21:27', '2025-10-04 22:26:23'),
(4, 2, 1, 6, 1, 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'Célébrité ou anonyme, LEGEND donne la parole à tous ceux qui ont des parcours de vie extraordinaires à partager.', 'lorem-ipsum-is-simply-dummy-text-of-the-printing-and-typesetting-industry', '<p><strong>Lorem Ipsum</strong> is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3', '2025-10-04 23:03:23', '2025-10-04 23:34:58'),
(5, 2, 1, 3, 1, 'Lorem Ipsum', 'Célébrité ou anonyme, LEGEND donne la parole à tous ceux qui ont des parcours de vie extraordinaires à partager.', 'lorem-ipsum', '<p style=\"text-align: justify;\">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', '2025-10-04 23:14:21', '2025-10-04 23:15:57'),
(7, 2, 1, 7, 1, 'Lorem Ipsum3', 'Célébrité ou anonyme, LEGEND donne la parole à tous ceux qui ont des parcours de vie extraordinaires à partager.', 'lorem-ipsum3', '<div>\r\n<p style=\"text-align: justify;\">industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>\r\n</div>\r\n<div style=\"text-align: justify;\">\r\n<h2>Why do we use it?</h2>\r\n<p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>\r\n</div>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<div style=\"text-align: justify;\">\r\n<h2>Where does it come from?</h2>\r\n<p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of \"de Finibus Bonorum et Malorum\" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, \"Lorem ipsum dolor sit amet..\", comes from a line in section 1.10.32.</p>\r\n<p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from \"de Finibus Bonorum et Malorum\" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>\r\n</div>\r\n<div>\r\n<h2 style=\"text-align: justify;\">Where can I get some?</h2>\r\n<p style=\"text-align: justify;\">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don\'t look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn\'t anything embarrassing hidden in the middle of text. All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.</p>\r\n<form action=\"https://www.lipsum.com/feed/html\" method=\"post\"></form></div>', 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3', '2025-10-04 23:18:37', '2025-10-04 23:18:37'),
(8, 1, 1, 8, 1, 'La Russie, contrainte d\'augmenter la TVA pour financer sa guerre - reportage #cdanslair 02.10.2025', 'La Russie, contrainte d\'augmenter la TVA pour financer sa guerre - reportage #cdanslair 02.10.2025', 'la-russie-contrainte-daugmenter-la-tva-pour-financer-sa-guerre-reportage-cdanslair-02102025', '<p>\"La Russie est un tigre de papier\". Voil&agrave; ce qu\'a d&eacute;clar&eacute; Donald Trump. &Ccedil;a a irrit&eacute; le Kremlin, et pourtant cette phrase illustre assez bien les difficult&eacute;s de Moscou sur le terrain &eacute;conomique. La Russie, fragilis&eacute;e par les sanctions, est d&eacute;sormais contrainte d\'augmenter la TVA pour continuer de financer sa guerre. Sujet de L&eacute;a Demirdjian et Beno&icirc;t Th&eacute;baud.</p>', 'https://www.youtube.com/watch?v=nXAZcutTz0M', '2025-10-04 23:20:09', '2025-10-04 23:20:09'),
(9, 1, 1, 9, 1, 'Drones : l\'Europe panique, Poutine en rigole !｜LCI', 'Drones : l\'Europe panique, Poutine en rigole !｜LCI', 'drones-leurope-panique-poutine-en-rigole-lci', '<p>Alors que des drones ont survol&eacute; plusieurs pays europ&eacute;ens ces derniers jours, Vladimir Poutine r&eacute;agit... et en rigole ! D&eacute;cryptage en plateau avec nos experts.</p>', 'https://www.youtube.com/watch?v=eU4sVY9g9iw', '2025-10-04 23:21:23', '2025-10-04 23:21:23'),
(10, 1, 1, 10, 1, 'Didi B - BATMAN : La nuit du 13 (Official Music Video)', 'Didi B - BATMAN : La nuit du 13 (Official Music Video)', 'didi-b-batman-la-nuit-du-13-official-music-video', '<p>Director: David Nonos DOP: Mr Dyreck Executive Producer: Repat Agency Production Manager/AD: Fozie world Cam Operator: Wemmzy 1st AC: Temitope Cam Technician: Tayo Gaffer: Valour Asst Gaffer: Tosin Grip: Kelvin okeke Logistics: Mr Samson Set Photographer : EDWIN Title : NMAGS Editor / Color : David Nonos Prod by Shado Chris Location Manager: Fozie world Equipment supply: Nexthought production</p>', 'https://www.youtube.com/watch?v=c25xChh56OQ&list=RDEMPbvcbVGibiNkWU-W0kAt3g&start_radio=1', '2025-10-04 23:22:39', '2025-10-04 23:22:39'),
(11, 1, 1, 8, 1, 'Le 64\' - L\'actualité internationale du jeudi 2 octobre 2025 - TV5MONDE', 'Le 64\' - L\'actualité internationale du jeudi 2 octobre 2025 - TV5MONDE', 'le-64-lactualite-internationale-du-jeudi-2-octobre-2025-tv5monde', '<p>Retrouvez l\'actualit&eacute; internationale de ce jeudi 2 octobre 2025 sur TV5MONDE</p>', 'https://www.youtube.com/watch?v=-rADZ-ffAe8', '2025-10-04 23:24:36', '2025-10-04 23:24:36'),
(12, 1, 1, 11, 1, 'Un Paris remanié suffit pour éteindre le Barça - LDC 2025/2026 (J2)', 'Un Paris remanié suffit pour éteindre le Barça - LDC 2025/2026 (J2)', 'un-paris-remanie-suffit-pour-eteindre-le-barca-ldc-20252026-j2', '<p>La Ligue des champions se vit sur les cha&icirc;nes CANAL+ SPORT ⚽ 🔔 Abonnez-vous pour suivre toute l&rsquo;actu sport de CANAL+ !</p>', 'https://www.youtube.com/watch?v=sGrnfKt8P_g', '2025-10-04 23:25:29', '2025-10-04 23:25:29'),
(13, 1, 1, 1, 1, 'Côte d\'Ivoire : des manifestations interdites avant la présidentielle', 'Côte d\'Ivoire : des manifestations interdites avant la présidentielle', 'cote-divoire-des-manifestations-interdites-avant-la-presidentielle', '<p>C&ocirc;te d\'Ivoire : interdiction des manifestations avant la pr&eacute;sidentielle En C&ocirc;te d\'Ivoire, la tension monte &agrave; l\'approche de la pr&eacute;sidentielle du 25 octobre. Le Conseil national de s&eacute;curit&eacute; a annonc&eacute;, ce jeudi 2 octobre, l\'interdiction de toute manifestation contre l\'exclusion de candidats de l\'opposition.</p>', 'https://www.youtube.com/watch?v=0a88wkn-Pkw', '2025-10-04 23:27:15', '2025-10-04 23:27:15');

-- --------------------------------------------------------

--
-- Structure de la table `media_interactions`
--

CREATE TABLE `media_interactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `media_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `type` enum('like','dislike','commentaire','vue') NOT NULL,
  `contenu` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `media_tags`
--

CREATE TABLE `media_tags` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `media_id` bigint(20) UNSIGNED NOT NULL,
  `tag_media_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `media_tags`
--

INSERT INTO `media_tags` (`id`, `media_id`, `tag_media_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 2, 1, NULL, NULL),
(5, 2, 4, NULL, NULL),
(6, 2, 3, NULL, NULL),
(7, 3, 1, NULL, NULL),
(8, 3, 3, NULL, NULL),
(9, 3, 4, NULL, NULL),
(10, 4, 1, NULL, NULL),
(11, 4, 3, NULL, NULL),
(12, 4, 4, NULL, NULL),
(13, 5, 1, NULL, NULL),
(14, 5, 3, NULL, NULL),
(15, 5, 4, NULL, NULL),
(16, 7, 1, NULL, NULL),
(17, 7, 3, NULL, NULL),
(18, 7, 4, NULL, NULL),
(19, 8, 1, NULL, NULL),
(20, 8, 2, NULL, NULL),
(21, 8, 3, NULL, NULL),
(22, 9, 1, NULL, NULL),
(23, 9, 2, NULL, NULL),
(24, 9, 3, NULL, NULL),
(25, 10, 1, NULL, NULL),
(26, 10, 4, NULL, NULL),
(27, 10, 3, NULL, NULL),
(28, 10, 5, NULL, NULL),
(29, 11, 1, NULL, NULL),
(30, 11, 4, NULL, NULL),
(31, 11, 3, NULL, NULL),
(32, 11, 2, NULL, NULL),
(33, 12, 1, NULL, NULL),
(34, 12, 4, NULL, NULL),
(35, 12, 3, NULL, NULL),
(36, 12, 6, NULL, NULL),
(37, 13, 1, NULL, NULL),
(38, 13, 4, NULL, NULL),
(39, 13, 3, NULL, NULL),
(40, 13, 2, NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2025_09_24_120245_create_genres_table', 1),
(5, '2025_09_24_120310_create_localites_table', 1),
(6, '2025_09_24_120328_create_type_contacts_table', 1),
(7, '2025_09_24_120347_create_categorie_media_table', 1),
(8, '2025_09_24_120423_create_tags_media_table', 1),
(9, '2025_09_24_120435_create_users_table', 1),
(10, '2025_09_24_120612_create_type_media_table', 1),
(11, '2025_09_24_120635_create_statut_media_table', 1),
(12, '2025_09_24_120655_create_statut_articles_table', 1),
(13, '2025_09_24_120711_create_categorie_articles_table', 1),
(14, '2025_09_24_120733_create_tags_articles_table', 1),
(15, '2025_09_24_120808_create_type_articles_table', 1),
(16, '2025_09_24_120826_create_partenaires_table', 1),
(17, '2025_09_24_120857_create_type_publicites_table', 1),
(18, '2025_09_24_121423_create_contacts_table', 1),
(19, '2025_09_24_121726_create_employes_table', 1),
(20, '2025_09_24_121730_create_news_letters_table', 1),
(21, '2025_09_24_121731_create_clients_table', 1),
(22, '2025_09_24_122000_create_offres_table', 1),
(23, '2025_09_24_122000_create_transactions_table', 1),
(24, '2025_09_24_122007_create_abonnements_table', 1),
(25, '2025_09_24_134216_create_publicites_table', 1),
(26, '2025_09_24_134502_create_sondages_table', 1),
(27, '2025_09_24_142230_create_media_table', 1),
(28, '2025_09_24_142714_create_articles_table', 1),
(29, '2025_09_24_143127_create_media_interactions_table', 1),
(30, '2025_09_24_143329_create_article_interactions_table', 1),
(31, '2025_09_24_145006_create_sondage_utilisateurs_table', 1),
(32, '2025_09_24_145127_create_media_tags_table', 1),
(33, '2025_09_24_145426_create_article_tags_table', 1),
(34, '2025_09_24_150107_create_newsletter_abonnes_table', 1),
(35, '2025_09_25_082740_create_evenements_table', 1),
(36, '2025_09_27_181645_create_dons_table', 1),
(37, '2025_09_28_152123_create_jobs_table', 1),
(38, '2025_09_29_063906_create_youtube_videos_table', 1),
(39, '2025_09_30_195008_add_type_article_id_to_articles_table', 1),
(40, '2025_10_01_092240_create_demande_devis_table', 1),
(41, '2025_10_01_102911_create_contributions_table', 1),
(42, '2025_10_01_122222_create_contact_messages_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `newsletter_abonnes`
--

CREATE TABLE `newsletter_abonnes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `date_abonnement` timestamp NOT NULL DEFAULT current_timestamp(),
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `news_letters`
--

CREATE TABLE `news_letters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `category` varchar(255) NOT NULL,
  `send_date` datetime DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `offres`
--

CREATE TABLE `offres` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `type` varchar(255) NOT NULL,
  `prix` decimal(10,2) NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `partenaires`
--

CREATE TABLE `partenaires` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `description` longtext NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `site_web` varchar(255) DEFAULT NULL,
  `reseaux` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `secteur_activite` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `type_partenariat` varchar(255) NOT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `publicites`
--

CREATE TABLE `publicites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `partenaire_id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `fichier` varchar(255) NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sondages`
--

CREATE TABLE `sondages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employe_id` bigint(20) UNSIGNED NOT NULL,
  `titre` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `option1` varchar(255) NOT NULL,
  `option2` varchar(255) NOT NULL,
  `option3` varchar(255) DEFAULT NULL,
  `option4` varchar(255) DEFAULT NULL,
  `date_debut` timestamp NOT NULL DEFAULT current_timestamp(),
  `date_fin` timestamp NULL DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sondage_utilisateurs`
--

CREATE TABLE `sondage_utilisateurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `sondage_id` bigint(20) UNSIGNED NOT NULL,
  `option_choisie` longtext NOT NULL,
  `commentaire` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `statut_articles`
--

CREATE TABLE `statut_articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `statut_media`
--

CREATE TABLE `statut_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `statut_media`
--

INSERT INTO `statut_media` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'publie', '2025-10-04 20:04:21', '2025-10-04 20:04:21');

-- --------------------------------------------------------

--
-- Structure de la table `tags_articles`
--

CREATE TABLE `tags_articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `tags_media`
--

CREATE TABLE `tags_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `tags_media`
--

INSERT INTO `tags_media` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'actualités', '2025-10-04 20:04:21', '2025-10-04 20:04:21'),
(2, 'politique', '2025-10-04 20:04:21', '2025-10-04 20:04:21'),
(3, 'société', '2025-10-04 20:04:21', '2025-10-04 20:04:21'),
(4, 'culture', '2025-10-04 20:47:01', '2025-10-04 20:47:01'),
(5, 'musique', '2025-10-04 23:22:39', '2025-10-04 23:22:39'),
(6, 'sport', '2025-10-04 23:25:29', '2025-10-04 23:25:29');

-- --------------------------------------------------------

--
-- Structure de la table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `montant` decimal(12,2) NOT NULL,
  `devise` varchar(255) NOT NULL DEFAULT 'XOF',
  `moyen_paiement` varchar(255) NOT NULL,
  `reference` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en_attente',
  `date_validation` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `type_articles`
--

CREATE TABLE `type_articles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `type_contacts`
--

CREATE TABLE `type_contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `type_media`
--

CREATE TABLE `type_media` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `type_media`
--

INSERT INTO `type_media` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'videos', '2025-10-04 20:04:21', '2025-10-04 20:04:21'),
(2, 'audio', '2025-10-04 20:47:01', '2025-10-04 20:47:01');

-- --------------------------------------------------------

--
-- Structure de la table `type_publicites`
--

CREATE TABLE `type_publicites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `libelle` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `genre_id` bigint(20) UNSIGNED NOT NULL,
  `localite_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL,
  `date_naissance` date DEFAULT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `profession` varchar(255) DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `derniere_connexion` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `genre_id`, `localite_id`, `nom`, `prenom`, `email`, `email_verified_at`, `password`, `role`, `date_naissance`, `telephone`, `profession`, `actif`, `derniere_connexion`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'admin', 'super admin', 'admin@haybafm.com', NULL, '$2y$10$yN2FWhvDoo/pyf5ZRatOROjh5NiyRyMD6CGsmfJlCiiD7Xsc0cOuq', 'admin', '2000-01-01', '0101010101', 'administrateur principale', 1, NULL, NULL, '2025-10-04 20:02:47', '2025-10-04 20:02:47');

-- --------------------------------------------------------

--
-- Structure de la table `youtube_videos`
--

CREATE TABLE `youtube_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `youtube_id` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail_url` varchar(255) NOT NULL,
  `channel_name` varchar(255) NOT NULL,
  `duration` int(11) DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `youtube_videos`
--

INSERT INTO `youtube_videos` (`id`, `youtube_id`, `title`, `description`, `thumbnail_url`, `channel_name`, `duration`, `published_at`, `created_at`, `updated_at`) VALUES
(1, '5TySejqXMkY', 'African Women Leaders Network, Mise en place du Chapitre Comores, Intervention de Mme Diop au Gala', NULL, 'https://i.ytimg.com/vi/5TySejqXMkY/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-11-25 08:54:50', '2025-10-04 20:02:51', '2025-10-04 23:54:31'),
(2, 'gA0CM7VQ7Qo', 'Andrianoely Serena Harisoa à l&#39;African Miss Of the World 2024 au Gabon', NULL, 'https://i.ytimg.com/vi/gA0CM7VQ7Qo/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-11-25 07:52:54', '2025-10-04 20:02:51', '2025-10-04 23:54:31'),
(3, 'jhe4Y_1SaR8', 'NKWADZITSO', NULL, 'https://i.ytimg.com/vi/jhe4Y_1SaR8/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-21 14:18:01', '2025-10-04 20:02:51', '2025-10-04 23:54:31'),
(4, '80YGc_7RQjc', 'NKWADZITSO : Un dialogue national, oui pour toutes les composantes de la nation et non des candidats', NULL, 'https://i.ytimg.com/vi/80YGc_7RQjc/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-19 13:12:35', '2025-10-04 20:02:51', '2025-10-04 23:54:32'),
(5, 'NkpDqvqiXhw', 'Littérature avec le Club de Lecture de la Bibliothèque Inanga de Djongwe', NULL, 'https://i.ytimg.com/vi/NkpDqvqiXhw/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-19 12:55:56', '2025-10-04 20:02:51', '2025-10-04 23:54:32'),
(6, 'GBfk6o7B1Zk', 'Hari Embepvo yo uhulwa ha mbere na nkame ya dhahabu ? Epvanu kpvwana dhambi itso la siasa ?', NULL, 'https://i.ytimg.com/vi/GBfk6o7B1Zk/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-04-02 09:03:03', '2025-10-04 20:02:51', '2025-10-04 23:54:32'),
(7, 'bYUwOHd6UAU', 'NKWADZITSO : Wafu Puhu ? Ezahe ze avio esirikali ngwambao ?', NULL, 'https://i.ytimg.com/vi/bYUwOHd6UAU/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-29 18:50:55', '2025-10-04 20:02:51', '2025-10-04 23:54:32'),
(8, 'f8toRAEtPdg', 'Violences au Mois de Ramadan, des violences nées  de conflits politiques, foncières, sportives, ....', NULL, 'https://i.ytimg.com/vi/f8toRAEtPdg/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-28 12:13:45', '2025-10-04 20:02:51', '2025-10-04 23:54:32'),
(9, 'i2yGhcf1j7M', 'SENEGAL : Quelles leçons pour les opposants Comoriens qui veulent le changement ?', NULL, 'https://i.ytimg.com/vi/i2yGhcf1j7M/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-26 13:04:57', '2025-10-04 20:02:51', '2025-10-04 23:54:32'),
(10, 'oZyyQvflgXE', 'Nkwadzitso', NULL, 'https://i.ytimg.com/vi/oZyyQvflgXE/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-26 11:19:24', '2025-10-04 20:02:51', '2025-10-04 23:54:32');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `abonnements`
--
ALTER TABLE `abonnements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `abonnements_client_id_foreign` (`client_id`),
  ADD KEY `abonnements_transaction_id_foreign` (`transaction_id`);

--
-- Index pour la table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `articles_slug_unique` (`slug`),
  ADD KEY `articles_categorie_article_id_foreign` (`categorie_article_id`),
  ADD KEY `articles_employe_id_foreign` (`employe_id`),
  ADD KEY `articles_statut_article_id_created_at_index` (`statut_article_id`,`created_at`),
  ADD KEY `articles_type_article_id_foreign` (`type_article_id`);

--
-- Index pour la table `article_interactions`
--
ALTER TABLE `article_interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `article_interactions_client_id_foreign` (`client_id`),
  ADD KEY `article_interactions_article_id_client_id_type_index` (`article_id`,`client_id`,`type`);

--
-- Index pour la table `article_tags`
--
ALTER TABLE `article_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `article_tags_article_id_tag_article_id_unique` (`article_id`,`tag_article_id`),
  ADD KEY `article_tags_tag_article_id_foreign` (`tag_article_id`);

--
-- Index pour la table `categorie_articles`
--
ALTER TABLE `categorie_articles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `categorie_media`
--
ALTER TABLE `categorie_media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categorie_media_libelle_unique` (`libelle`);

--
-- Index pour la table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clients_user_id_foreign` (`user_id`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contacts_libelle_unique` (`libelle`),
  ADD KEY `contacts_type_contact_id_foreign` (`type_contact_id`),
  ADD KEY `contacts_user_id_foreign` (`user_id`);

--
-- Index pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contributions`
--
ALTER TABLE `contributions`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `demande_devis`
--
ALTER TABLE `demande_devis`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `dons`
--
ALTER TABLE `dons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `dons_reference_unique` (`reference`),
  ADD KEY `dons_client_id_foreign` (`client_id`);

--
-- Index pour la table `employes`
--
ALTER TABLE `employes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employes_user_id_foreign` (`user_id`);

--
-- Index pour la table `evenements`
--
ALTER TABLE `evenements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evenements_employe_id_foreign` (`employe_id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `localites`
--
ALTER TABLE `localites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `media`
--
ALTER TABLE `media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_slug_unique` (`slug`),
  ADD KEY `media_type_media_id_foreign` (`type_media_id`),
  ADD KEY `media_categorie_media_id_foreign` (`categorie_media_id`),
  ADD KEY `media_employe_id_foreign` (`employe_id`),
  ADD KEY `media_statut_media_id_created_at_index` (`statut_media_id`,`created_at`);

--
-- Index pour la table `media_interactions`
--
ALTER TABLE `media_interactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `media_interactions_client_id_foreign` (`client_id`),
  ADD KEY `media_interactions_media_id_client_id_type_index` (`media_id`,`client_id`,`type`);

--
-- Index pour la table `media_tags`
--
ALTER TABLE `media_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `media_tags_media_id_tag_media_id_unique` (`media_id`,`tag_media_id`),
  ADD KEY `media_tags_tag_media_id_foreign` (`tag_media_id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `newsletter_abonnes`
--
ALTER TABLE `newsletter_abonnes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `news_letters`
--
ALTER TABLE `news_letters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `news_letters_employe_id_foreign` (`employe_id`);

--
-- Index pour la table `offres`
--
ALTER TABLE `offres`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `partenaires`
--
ALTER TABLE `partenaires`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partenaires_email_unique` (`email`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `publicites`
--
ALTER TABLE `publicites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `publicites_partenaire_id_foreign` (`partenaire_id`),
  ADD KEY `publicites_employe_id_foreign` (`employe_id`);

--
-- Index pour la table `sondages`
--
ALTER TABLE `sondages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sondages_employe_id_foreign` (`employe_id`);

--
-- Index pour la table `sondage_utilisateurs`
--
ALTER TABLE `sondage_utilisateurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sondage_utilisateurs_client_id_sondage_id_unique` (`client_id`,`sondage_id`),
  ADD KEY `sondage_utilisateurs_sondage_id_foreign` (`sondage_id`);

--
-- Index pour la table `statut_articles`
--
ALTER TABLE `statut_articles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `statut_media`
--
ALTER TABLE `statut_media`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tags_articles`
--
ALTER TABLE `tags_articles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `tags_media`
--
ALTER TABLE `tags_media`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tags_media_libelle_unique` (`libelle`);

--
-- Index pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_reference_unique` (`reference`),
  ADD KEY `transactions_client_id_foreign` (`client_id`);

--
-- Index pour la table `type_articles`
--
ALTER TABLE `type_articles`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `type_contacts`
--
ALTER TABLE `type_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `type_media`
--
ALTER TABLE `type_media`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `type_publicites`
--
ALTER TABLE `type_publicites`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_genre_id_foreign` (`genre_id`),
  ADD KEY `users_localite_id_foreign` (`localite_id`),
  ADD KEY `users_actif_created_at_index` (`actif`,`created_at`);

--
-- Index pour la table `youtube_videos`
--
ALTER TABLE `youtube_videos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `youtube_videos_youtube_id_unique` (`youtube_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `abonnements`
--
ALTER TABLE `abonnements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `article_interactions`
--
ALTER TABLE `article_interactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `article_tags`
--
ALTER TABLE `article_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categorie_articles`
--
ALTER TABLE `categorie_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `categorie_media`
--
ALTER TABLE `categorie_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contributions`
--
ALTER TABLE `contributions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `demande_devis`
--
ALTER TABLE `demande_devis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `dons`
--
ALTER TABLE `dons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `employes`
--
ALTER TABLE `employes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `evenements`
--
ALTER TABLE `evenements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `localites`
--
ALTER TABLE `localites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `media_interactions`
--
ALTER TABLE `media_interactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `media_tags`
--
ALTER TABLE `media_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT pour la table `newsletter_abonnes`
--
ALTER TABLE `newsletter_abonnes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `news_letters`
--
ALTER TABLE `news_letters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `offres`
--
ALTER TABLE `offres`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `partenaires`
--
ALTER TABLE `partenaires`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `publicites`
--
ALTER TABLE `publicites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `sondages`
--
ALTER TABLE `sondages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `sondage_utilisateurs`
--
ALTER TABLE `sondage_utilisateurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `statut_articles`
--
ALTER TABLE `statut_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `statut_media`
--
ALTER TABLE `statut_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `tags_articles`
--
ALTER TABLE `tags_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `tags_media`
--
ALTER TABLE `tags_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `type_articles`
--
ALTER TABLE `type_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `type_contacts`
--
ALTER TABLE `type_contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `type_media`
--
ALTER TABLE `type_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `type_publicites`
--
ALTER TABLE `type_publicites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `youtube_videos`
--
ALTER TABLE `youtube_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `abonnements`
--
ALTER TABLE `abonnements`
  ADD CONSTRAINT `abonnements_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `abonnements_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `articles`
--
ALTER TABLE `articles`
  ADD CONSTRAINT `articles_categorie_article_id_foreign` FOREIGN KEY (`categorie_article_id`) REFERENCES `categorie_articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `articles_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `articles_statut_article_id_foreign` FOREIGN KEY (`statut_article_id`) REFERENCES `statut_articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `articles_type_article_id_foreign` FOREIGN KEY (`type_article_id`) REFERENCES `type_articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `article_interactions`
--
ALTER TABLE `article_interactions`
  ADD CONSTRAINT `article_interactions_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_interactions_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `article_tags`
--
ALTER TABLE `article_tags`
  ADD CONSTRAINT `article_tags_article_id_foreign` FOREIGN KEY (`article_id`) REFERENCES `articles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `article_tags_tag_article_id_foreign` FOREIGN KEY (`tag_article_id`) REFERENCES `tags_articles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD CONSTRAINT `contacts_type_contact_id_foreign` FOREIGN KEY (`type_contact_id`) REFERENCES `type_contacts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `contacts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `dons`
--
ALTER TABLE `dons`
  ADD CONSTRAINT `dons_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `employes`
--
ALTER TABLE `employes`
  ADD CONSTRAINT `employes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `evenements`
--
ALTER TABLE `evenements`
  ADD CONSTRAINT `evenements_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `media`
--
ALTER TABLE `media`
  ADD CONSTRAINT `media_categorie_media_id_foreign` FOREIGN KEY (`categorie_media_id`) REFERENCES `categorie_media` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_statut_media_id_foreign` FOREIGN KEY (`statut_media_id`) REFERENCES `statut_media` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_type_media_id_foreign` FOREIGN KEY (`type_media_id`) REFERENCES `type_media` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `media_interactions`
--
ALTER TABLE `media_interactions`
  ADD CONSTRAINT `media_interactions_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_interactions_media_id_foreign` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `media_tags`
--
ALTER TABLE `media_tags`
  ADD CONSTRAINT `media_tags_media_id_foreign` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `media_tags_tag_media_id_foreign` FOREIGN KEY (`tag_media_id`) REFERENCES `tags_media` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `news_letters`
--
ALTER TABLE `news_letters`
  ADD CONSTRAINT `news_letters_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `publicites`
--
ALTER TABLE `publicites`
  ADD CONSTRAINT `publicites_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `publicites_partenaire_id_foreign` FOREIGN KEY (`partenaire_id`) REFERENCES `partenaires` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sondages`
--
ALTER TABLE `sondages`
  ADD CONSTRAINT `sondages_employe_id_foreign` FOREIGN KEY (`employe_id`) REFERENCES `employes` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `sondage_utilisateurs`
--
ALTER TABLE `sondage_utilisateurs`
  ADD CONSTRAINT `sondage_utilisateurs_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sondage_utilisateurs_sondage_id_foreign` FOREIGN KEY (`sondage_id`) REFERENCES `sondages` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_genre_id_foreign` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `users_localite_id_foreign` FOREIGN KEY (`localite_id`) REFERENCES `localites` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
