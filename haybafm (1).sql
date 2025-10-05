-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 03 oct. 2025 à 20:11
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

--
-- Déchargement des données de la table `articles`
--

INSERT INTO `articles` (`id`, `statut_article_id`, `categorie_article_id`, `employe_id`, `titre`, `subtitle`, `slug`, `description`, `image`, `created_at`, `updated_at`, `type_article_id`) VALUES
(1, 1, 1, 1, 'Communiqué du Conseil National de Sécurité (CNS) du jeudi 2 octobre 2025', 'Réunion du Conseil national de sécurité Une réunion du Conseil National de Sécurité (CNS) s\'est tenue ce jeudi 02 octobre 2025, au Palais de la Présidence de la République, sous la Présidence du Chef de l\'Etat, S.E.M Alassane OUATTARA.', 'communique-du-conseil-national-de-securite-cns-du-jeudi-2-octobre-2025', '<p style=\"text-align: justify;\">Le Pr&eacute;sident de la R&eacute;publique, Son Excellence Monsieur Alassane OUATTARA, a pr&eacute;sid&eacute;, ce jeudi 2 octobre 2025, au Palais de la Pr&eacute;sidence de la R&eacute;publique, une r&eacute;union du Conseil National de S&eacute;curit&eacute;, qui a port&eacute; sur la situation s&eacute;curitaire g&eacute;n&eacute;rale.</p>\r\n<p style=\"text-align: justify;\">Au terme des &eacute;changes, il est apparu que la situation s&eacute;curitaire de notre pays conna&icirc;t une am&eacute;lioration continue sur l&rsquo;ensemble du territoire national.</p>\r\n<p style=\"text-align: justify;\">Concernant le point sp&eacute;cifique des pr&eacute;paratifs des prochaines &eacute;ch&eacute;ances &eacute;lectorales, le Conseil National de S&eacute;curit&eacute; se f&eacute;licite de la mise en place de l&rsquo;op&eacute;ration de s&eacute;curisation de l&rsquo;&eacute;lection pr&eacute;sidentielle du 25 octobre 2025, d&eacute;nomm&eacute;e &laquo; Esp&eacute;rance &raquo;.</p>\r\n<p style=\"text-align: justify;\">Cette op&eacute;ration, qui mobilise 44 000 &eacute;l&eacute;ments des Forces de D&eacute;fense et de S&eacute;curit&eacute;, vise &agrave; garantir un scrutin s&eacute;curis&eacute; et apais&eacute;, &agrave; travers le d&eacute;ploiement de patrouilles mixtes, p&eacute;destres et motoris&eacute;es, sur toute l&rsquo;&eacute;tendue du territoire national.</p>\r\n<p style=\"text-align: justify;\">Dans ce contexte, le Conseil National de S&eacute;curit&eacute; se r&eacute;jouit de la r&eacute;ussite de l&rsquo;exercice de simulation, effectu&eacute; en septembre 2025, en pr&eacute;lude &agrave; l&rsquo;op&eacute;ration &laquo; Esp&eacute;rance &raquo;, et dont l&rsquo;objectif &eacute;tait de renforcer la synergie d&rsquo;action des diff&eacute;rentes unit&eacute;s qui seront d&eacute;ploy&eacute;es sur le terrain, durant la p&eacute;riode &eacute;lectorale.</p>\r\n<p style=\"text-align: justify;\">Le Pr&eacute;sident de la R&eacute;publique, satisfait des activit&eacute;s pr&eacute;paratoires de nos Forces de D&eacute;fense et de S&eacute;curit&eacute;, a adress&eacute; ses f&eacute;licitations aux Ministres en charge de la D&eacute;fense et de la S&eacute;curit&eacute;, aux Grands Commandements, ainsi qu&rsquo;&agrave; l&rsquo;ensemble des acteurs impliqu&eacute;s dans la s&eacute;curisation de notre pays et, notamment, de l&rsquo;&eacute;lection pr&eacute;sidentielle. Il les a, par ailleurs, encourag&eacute;s &agrave; poursuivre leurs efforts pour la tenue, le 25 octobre 2025, du scrutin pr&eacute;sidentiel, dans un climat apais&eacute; et s&eacute;curis&eacute;.</p>\r\n<p style=\"text-align: justify;\">Le Conseil National de S&eacute;curit&eacute; constate, cependant, que depuis la publication, le 8 septembre 2025, par le Conseil Constitutionnel, de la liste d&eacute;finitive des candidats &agrave; l&rsquo;&eacute;lection pr&eacute;sidentielle d&rsquo;octobre prochain, plusieurs individus, dont des responsables politiques, tiennent des propos &agrave; caract&egrave;re x&eacute;nophobe, haineux et subversif, et diffusent de fausses informations de nature &agrave; troubler l&rsquo;ordre public.</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Le Conseil National de S&eacute;curit&eacute;, tout en condamnant fermement ces propos et comportements, qui vont &agrave; l&rsquo;encontre de l&rsquo;esprit de paix et de responsabilit&eacute; qui doit pr&eacute;valoir particuli&egrave;rement en p&eacute;riode &eacute;lectorale, tient &agrave; rappeler que, conform&eacute;ment &agrave; l&rsquo;article 138 de la Constitution : &laquo; Les d&eacute;cisions du 2</p>\r\n<p style=\"text-align: justify;\">Conseil Constitutionnel ne sont susceptibles d&rsquo;aucun recours. Elles s&rsquo;imposent aux pouvoirs publics, &agrave; toute autorit&eacute; administrative, juridictionnelle, militaire et &agrave; toute personne physique ou morale. &raquo;</p>\r\n<p style=\"text-align: justify;\">Par cons&eacute;quent, toute contestation des d&eacute;cisions du Conseil Constitutionnel, de quelque nature qu&rsquo;elle soit, est ill&eacute;gale et expose ses auteurs aux sanctions pr&eacute;vues par la loi.</p>\r\n<p style=\"text-align: justify;\">&Agrave; cet &eacute;gard, les Ministres en charge de la Justice et de la S&eacute;curit&eacute; ont &eacute;t&eacute; instruits &agrave; l&rsquo;effet de prendre toutes les dispositions n&eacute;cessaires pour maintenir l&rsquo;ordre et la s&eacute;curit&eacute;, y compris l&rsquo;interdiction des meetings et manifestations publiques visant &agrave; contester les d&eacute;cisions du Conseil Constitutionnel.</p>\r\n<p style=\"text-align: justify;\">Le Chef de l&rsquo;&Eacute;tat tient, par ailleurs, &agrave; adresser ses f&eacute;licitations &agrave; l&rsquo;ensemble des acteurs engag&eacute;s dans l&rsquo;apaisement du processus &eacute;lectoral. Il f&eacute;licite, en particulier, la Chambre Nationale des Rois et Chefs Traditionnels de C&ocirc;te d&rsquo;Ivoire, pour sa r&eacute;cente tourn&eacute;e de sensibilisation et d&rsquo;&eacute;coute des populations, effectu&eacute;e sur toute l&rsquo;&eacute;tendue du territoire national, pour une &eacute;lection pr&eacute;sidentielle apais&eacute;e.</p>\r\n<p style=\"text-align: justify;\">Le Pr&eacute;sident de la R&eacute;publique f&eacute;licite &eacute;galement les Guides religieux et les acteurs de la soci&eacute;t&eacute; civile pour les actions men&eacute;es en vue de la pr&eacute;servation de la paix, dans notre pays. Le Chef de l&rsquo;&Eacute;tat a, en outre, invit&eacute; ces diff&eacute;rents acteurs &agrave; poursuivre leurs initiatives.</p>\r\n<p style=\"text-align: justify;\">&Agrave; l&rsquo;issue de la r&eacute;union, le Pr&eacute;sident de la R&eacute;publique a r&eacute;it&eacute;r&eacute; ses f&eacute;licitations et encouragements &agrave; l&rsquo;ensemble des personnes, Institutions et structures engag&eacute;es dans la s&eacute;curisation du territoire national. Il a, enfin, tenu &agrave; rassurer les Ivoiriennes et les Ivoiriens, ainsi que les populations &eacute;trang&egrave;res vivant en C&ocirc;te d&rsquo;Ivoire, du bon d&eacute;roulement du processus &eacute;lectoral, dans la qui&eacute;tude et la s&eacute;curit&eacute;.</p>\r\n<p style=\"text-align: justify;\">Fait &agrave; Abidjan, le jeudi 2 octobre 2025</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">M. Fid&egrave;le SARASSORO,</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Ministre, Secr&eacute;taire Ex&eacute;cutif du Conseil National de S&eacute;curit&eacute;</p>', 'articles/article-1-1759489276.jpg', '2025-10-03 11:01:16', '2025-10-03 11:01:16', 1),
(2, 1, 2, 1, 'Côte d’Ivoire/ Présidentielle : l’ordre de passage des 05 candidats dans les médias publics connu après un tirage au sort à l\'ANP', 'Côte d\'Ivoire/Présidentielle 2025 : le Conseil Constitutionnel valide les candidatures d’Alassane Ouattara, Jean-Louis Billon, Ahoua Don Mello, Simone Gbagbo et Henriette Lagou', 'cote-divoire-presidentielle-lordre-de-passage-des-05-candidats-dans-les-medias-publics-connu-apres-un-tirage-au-sort-a-lanp', '<p style=\"text-align: justify;\">L&rsquo;Autorit&eacute; nationale de la presse ( ANP), l&rsquo;organe de r&eacute;gulation des m&eacute;dias imprim&eacute;s et num&eacute;riques en C&ocirc;te d&rsquo;Ivoire, a proc&eacute;d&eacute; au tirage au sort devant d&eacute;terminer l&rsquo;ordre de passage des cinq candidats &agrave; l&rsquo;&eacute;lection pr&eacute;sidentielle dans les organes officiels de presse que sont le quotidien pro-gouvernemental Fraternit&eacute; Matin et l&rsquo;Agence ivoirienne de presse ( AIP).</p>\r\n<p style=\"text-align: justify;\">Cette c&eacute;r&eacute;monie de tirage au sort s\'est d&eacute;roul&eacute;e le jeudi 02 octobre 2025 au si&egrave;ge de l&rsquo;ANP &agrave; Angr&eacute; dans l&rsquo;Est d&rsquo;Abidjan en pr&eacute;sence des repr&eacute;sentants des candidats Alassane Ouattara, Simone Ehivet &Eacute;pouse Gbagbo, Jean-Louis Billon, Ahoua Don Mello et Henriette Lagou.</p>\r\n<p style=\"text-align: justify;\">Ainsi, apr&egrave;s le tirage au sort, le candidat Ahoua Don Mello est le premier choisi &agrave; utiliser les colonnes et les antennes de ces deux organes officiels de presse le 10 octobre prochain.</p>\r\n<p style=\"text-align: justify;\">Il est suivi du pr&eacute;sident sortant Alassane Ouattara dont le passage est pr&eacute;vu le 11 octobre 2025. Le troisi&egrave;me candidat dans cet ordre de passage dans ces deux organes de presse est le candidat Jean-Louis Billon le 13 octobre prochain. Le quatri&egrave;me dans l&rsquo;ordre de passage est la candidate Henriette Lagou le 14 octobre prochain et la candidate Simone Ehivet &eacute;pouse Gbagbo, la cinqui&egrave;me dont le passage est pr&eacute;vu le 15 octobre prochain.</p>\r\n<p style=\"text-align: justify;\">&lsquo;&rsquo; L&rsquo;ANP est &agrave; votre disposition pour que vous puissiez transmettre &agrave; nos concitoyens vos messages essentiels pendant la campagne. Nous sommes &agrave; votre disposition en ce sens que vous aurez nos contacts et en cas de dysfonctionnement avec les m&eacute;dias de service public, vous nous saisissez automatiquement pour que nous puissions r&eacute;agir et rectifier les dysfonctionnements constat&eacute;s. Les points focaux que vous mettrez &agrave; la disposition des m&eacute;dias de service public, il faut que ces points focaux soient actifs&rsquo;&rsquo;, a dit Samba Kon&eacute;, le pr&eacute;sident de l&rsquo;ANP aux repr&eacute;sentants des candidats.</p>\r\n<p style=\"text-align: justify;\">Poursuivant M. Kon&eacute; a insist&eacute; sur la n&eacute;cessit&eacute; de l&rsquo;&eacute;gal acc&egrave;s des candidats &agrave; la presse publique ivoirienne.</p>\r\n<p style=\"text-align: justify;\">&lsquo;&rsquo; C&rsquo;est avec beaucoup de bonheur que nous avons particip&eacute; &agrave; cette s&eacute;ance de travail qui consacre l&rsquo;&eacute;galit&eacute; des chances et l&rsquo;acc&egrave;s &eacute;gal aux m&eacute;dias publics &agrave; tous les candidats pendant cette p&eacute;riode de campagne qui va s&rsquo;ouvrir. Ce sont des modalit&eacute;s d&rsquo;un acc&egrave;s &eacute;gal et des modalit&eacute;s d&rsquo;un traitement de l&rsquo;information ,notamment en direction des organes de presse officiels de service public. Nous avons pris bonne note des indications qui nous ont &eacute;t&eacute; donn&eacute;es. Nous allons nous y conformer et faire en sorte que cette campagne soit festive et belle&rsquo;&rsquo;, a promis en retour, Claude Sahi, le directeur de campagne adjoint du candidat Alassane Ouattara charg&eacute; de la communication.</p>\r\n<p style=\"text-align: justify;\">&lsquo;&rsquo; Le candidat Ahoua Don Mello est heureux de participer &agrave; cette rencontre. Nous avons re&ccedil;u toutes les informations. L&rsquo;ANP aussi nous a communiqu&eacute; les modalit&eacute;s d&rsquo;acc&egrave;s aux organes officiels de la presse. Nous allons nous conformer &agrave; cela. Nous avons pris bonne note du tirage au sort. Nous ferons tout pour pouvoir respecter ces diff&eacute;rentes exigences&rsquo;&rsquo;, a indiqu&eacute;, &agrave; son tour, Fernand Ahil&eacute;, le directeur de communication du candidat Ahoua Don Mello.</p>\r\n<p style=\"text-align: justify;\">L&rsquo;&eacute;lection du pr&eacute;sident de la R&eacute;publique de C&ocirc;te d&rsquo;Ivoire est pr&eacute;vue le 25 octobre prochain.</p>\r\n<p style=\"text-align: justify;\">Les cinq candidats en lice sont Alassane Ouattara, Simone Gbagbo, Ahoua Don Mello, Henriette Lagou et Jean-Louis-Billon.</p>', 'articles/article-2-1759490345.jpg', '2025-10-03 11:19:05', '2025-10-03 11:19:05', 2),
(3, 1, 2, 1, 'Présidentielle 2025/ Alassane Ouattara après l\'investiture de son équipe de campagne :  \" nous ne rentrerons pas dans les injures \"', 'Le président Alassane Ouattara a présidé ce jeudi 02 octobre 2025 à Cocody, la cérémonie d\'investiture de l\'équipe de campagne du parti le Rassemblement des houphouëtistes pour la démocratie et la paix (RHDP).', 'presidentielle-2025-alassane-ouattara-apres-linvestiture-de-son-equipe-de-campagne-nous-ne-rentrerons-pas-dans-les-injures', '<p style=\"text-align: justify;\">Les membres de la direction nationale de campagne du pr&eacute;sident ivoirien Alassane Ouattara, candidat du parti au pouvoir ( RHDP) &agrave; la prochaine &eacute;lection pr&eacute;sidentielle en C&ocirc;te d\'Ivoire, ont &eacute;t&eacute; investis le jeudi 02 septembre 2025 au Sofitel H&ocirc;tel Ivoire d&rsquo;Abidjan au cours d\'une c&eacute;r&eacute;monie festive.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Cette c&eacute;r&eacute;monie d\'investiture pr&eacute;sid&eacute;e par le pr&eacute;sident-candidat lui-m&ecirc;me, a enregistr&eacute; la pr&eacute;sence de la haute&nbsp;direction du RHDP et d\'une foule de partisans du parti pr&eacute;sidentiel ivoirien.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">A cette occasion, le candidat Alassane Ouattara qui a d&eacute;nonc&eacute;&nbsp;\" des injures et la haine \" pr&eacute;f&eacute;r&eacute;es par certains acteurs politiques, a demand&eacute; &agrave; son &eacute;quipe de campagne de \" ne pas rentrer dans les injures \" pendant la campagne &eacute;lectorale.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">\" Nous ne rentrerons pas dans les injures. On entend les injures et la haine prof&eacute;r&eacute;es, mais n\'en tenez pas compte. Nous pr&eacute;senterons aux ivoiriens notre projet. Nous d&eacute;fendrons ensemble notre le bilan de notre gouvernance\", a dit M. Ouattara au personnel politique du RHDP et &agrave;&nbsp;ses militants.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">De l\'avis du pr&eacute;sident sortant, son bilan &agrave; la t&ecirc;te de la C&ocirc;te d&rsquo;Ivoire \" est inattaquable \".</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">\" Notre bilan est inattaquable. Le RHDP doit &ecirc;tre le socle d\'une C&ocirc;te d\'Ivoire stable. Je voudrais compter sur vous pour une campagne sereine et une victoire &eacute;clatante d&egrave;s le premier tour\", a dit le pr&eacute;sident-candidat &agrave; \" ses Hommes \".</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Poursuivant, M. Ouattara a exhort&eacute; ses militants &agrave;&nbsp;participer massivement au scrutin pr&eacute;sidentiel du 25 octobre prochain estimant que \" c\'est en cela que vous montrerez que le RHDP est un grand parti\".</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Dans la foul&eacute;e, le candidat du RHDP a indiqu&eacute; que sa candidature &agrave; l\'&eacute;lection pr&eacute;sidentielle est celle des femmes et des jeunes.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">\" J\'ouvre ma campagne le samedi ( 11 octobre 2025) &agrave;&nbsp;Daloa \", a annonc&eacute; M. Ouattara soulignant que \" le quinquennat qui vient est celui de la transmission g&eacute;n&eacute;rationelle\".</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Dans le m&ecirc;me &eacute;lan, le Premier ministre Robert Beugr&eacute; Mamb&eacute;, par ailleurs, directeur national de campagne charg&eacute; des structures techniques, a lui-aussi appel&eacute; les militants du parti au pouvoir &agrave; une campagne &eacute;lectorale apais&eacute;e.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">\" 2025 sera l\'ann&eacute;e de la consolidation de nos acquis.&nbsp;Nous resterons concentr&eacute;s sur notre objectif. Notre but est de remporter la pr&eacute;sidentielle du 25 octobre prochain d&egrave;s le 1er tour \", a fait savoir M. Mamb&eacute;.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Avant lui, Gilbert Kafana Kon&eacute;, le pr&eacute;sident du directoire du RHDP, par ailleurs directeur national de campagne charg&eacute; de la coordination g&eacute;n&eacute;rale de la campagne, a affirm&eacute; que la candidature de M. Ouattara est celle de l\'esp&eacute;rance partag&eacute;e \".</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">\" Tout le parti constitue un rempart autour de vous. Soyez tranquille et toujours serein comme vous &ecirc;tes. Le peuple ivoirien est fier de vous. L\'histoire reconna&icirc;tra votre don de soi \", a dit M. Kafana au candidat du RHDP.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">\" Nous sommes comme toujours &agrave; l\'&eacute;coute de toutes les recommandations que vous voudrez nous adresser. La direction nationale de campagne est en ordre de bataille. Elle est pr&ecirc;te &agrave; d&eacute;fendre votre candidature \", a promis M. Kafana au candidat Alassane Ouattara.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">L\'&eacute;lection pr&eacute;sidentielle ivoirienne est pr&eacute;vue le 25 octobre 2025.</p>\r\n<p style=\"text-align: justify;\">Cinq candidatures ont &eacute;t&eacute; retenues par le Conseil constitutionnel.</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">Il s\'agit de celles d\'Alassane Ouattara, Simone Ehivet &Eacute;pouse Gbagbo, Ahoua Don Mello, Jean-Louis Billon et Henriette Lagou.&nbsp;</p>\r\n<p style=\"text-align: justify;\">&nbsp;</p>\r\n<p style=\"text-align: justify;\">La campagne &eacute;lectorale pour l\'&eacute;lection du pr&eacute;sident de la R&eacute;publique du 25 octobre 2025 se d&eacute;roulera du 10 au 23 octobre 2025.</p>', 'articles/article-3-1759490451.jpg', '2025-10-03 11:20:51', '2025-10-03 11:20:51', 1);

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

--
-- Déchargement des données de la table `article_tags`
--

INSERT INTO `article_tags` (`id`, `article_id`, `tag_article_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 2, NULL, NULL),
(3, 1, 3, NULL, NULL),
(4, 2, 1, NULL, NULL),
(5, 2, 2, NULL, NULL),
(6, 2, 3, NULL, NULL),
(7, 3, 1, NULL, NULL),
(8, 3, 2, NULL, NULL),
(9, 3, 3, NULL, NULL);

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

--
-- Déchargement des données de la table `categorie_articles`
--

INSERT INTO `categorie_articles` (`id`, `libelle`, `description`, `created_at`, `updated_at`) VALUES
(1, 'societe', NULL, '2025-10-03 11:01:16', '2025-10-03 11:01:16'),
(2, 'politique', NULL, '2025-10-03 11:19:05', '2025-10-03 11:19:05');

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
(1, 'podcast', NULL, '2025-10-03 11:06:59', '2025-10-03 11:06:59'),
(2, 'talk-show', NULL, '2025-10-03 11:07:38', '2025-10-03 11:07:38'),
(3, 'music', NULL, '2025-10-03 11:08:15', '2025-10-03 11:08:15'),
(4, 'culture', NULL, '2025-10-03 11:08:54', '2025-10-03 11:08:54'),
(5, 'interview', NULL, '2025-10-03 11:09:26', '2025-10-03 11:09:26'),
(6, 'actualite', NULL, '2025-10-03 11:10:33', '2025-10-03 11:10:33'),
(7, 'technologie', NULL, '2025-10-03 11:13:30', '2025-10-03 11:13:30'),
(8, 'politique', NULL, '2025-10-03 11:14:09', '2025-10-03 11:14:09'),
(9, 'sport', NULL, '2025-10-03 16:44:19', '2025-10-03 16:44:19');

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

--
-- Déchargement des données de la table `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-10-03 11:01:58', '2025-10-03 11:01:58');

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

--
-- Déchargement des données de la table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `nom`, `email`, `sujet`, `message`, `created_at`, `updated_at`) VALUES
(1, 'gilbert', 'gilberkouame@gmail.com', 'demande d\'infos', 'hello', '2025-10-03 17:34:59', '2025-10-03 17:34:59');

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

--
-- Déchargement des données de la table `contributions`
--

INSERT INTO `contributions` (`id`, `nom`, `sujet`, `description`, `media_paths`, `created_at`, `updated_at`) VALUES
(1, 'toure topogo', 'distraction', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum', '[\"contributions\\/contribution-1.jpg\"]', '2025-10-03 11:16:46', '2025-10-03 11:16:46');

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
(1, 1, 'actif', '2025-10-03 10:58:56', '2025-10-03 10:58:56');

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
(1, 'admin', '2025-10-03 10:58:56', '2025-10-03 10:58:56'),
(2, 'homme', '2025-10-03 11:01:58', '2025-10-03 11:01:58');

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
(1, 'abidjan', '2025-10-03 10:58:56', '2025-10-03 10:58:56'),
(2, 'cocody', '2025-10-03 11:01:58', '2025-10-03 11:01:58');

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
(12, 1, 1, 3, 1, 'mon titre', 'mon sous titre', 'mon-titre', '<p>mon contenu</p>', 'audios/audio-12-1759511303.mp3', '2025-10-03 17:08:23', '2025-10-03 17:08:23'),
(13, 2, 1, 6, 1, 'ma video', 'mon sous titre', 'ma-video', '<p>mon contenu media</p>', 'videos/video-1759511368.mp4', '2025-10-03 17:09:28', '2025-10-03 17:09:28'),
(14, 1, 1, 2, 1, 'mon audio 2', 'mon sous titre 2', 'mon-audio-2', '<p>ma description</p>', 'audios/audio-14-1759513721.mp3', '2025-10-03 17:48:41', '2025-10-03 17:48:41'),
(15, 2, 1, 9, 1, 'ma vidéo 2', 'mon sous titre 2', 'ma-video-2', '<p>mon contenu 2</p>', 'videos/video-1759513755.mp4', '2025-10-03 17:49:15', '2025-10-03 17:49:15');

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
(35, 12, 1, NULL, NULL),
(36, 12, 3, NULL, NULL),
(37, 12, 2, NULL, NULL),
(38, 13, 1, NULL, NULL),
(39, 13, 4, NULL, NULL),
(40, 13, 2, NULL, NULL),
(41, 14, 1, NULL, NULL),
(42, 14, 3, NULL, NULL),
(43, 14, 2, NULL, NULL),
(44, 15, 1, NULL, NULL),
(45, 15, 4, NULL, NULL),
(46, 15, 2, NULL, NULL);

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

--
-- Déchargement des données de la table `sondages`
--

INSERT INTO `sondages` (`id`, `employe_id`, `titre`, `description`, `option1`, `option2`, `option3`, `option4`, `date_debut`, `date_fin`, `actif`, `created_at`, `updated_at`) VALUES
(1, 1, 'élection présidentielle', '<p>A l&rsquo;approche de la pr&eacute;sidentielle, le Procureur de la R&eacute;publique se montre plus mena&ccedil;ant quant aux d&eacute;rives sur les r&eacute;seaux sociaux. Qu&rsquo;en pensez-vous ?</p>', 'D\'ACCORD', 'PAS D\'ACCORD', 'SANS AVIS', NULL, '2025-10-03 11:02:00', '2025-10-10 11:02:00', 1, '2025-10-03 11:02:52', '2025-10-03 11:02:52');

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

--
-- Déchargement des données de la table `sondage_utilisateurs`
--

INSERT INTO `sondage_utilisateurs` (`id`, `client_id`, `sondage_id`, `option_choisie`, `commentaire`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'SANS AVIS', NULL, '2025-10-03 11:03:33', '2025-10-03 11:03:33');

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

--
-- Déchargement des données de la table `statut_articles`
--

INSERT INTO `statut_articles` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'publie', '2025-10-03 11:01:16', '2025-10-03 11:01:16');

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
(1, 'publie', '2025-10-03 11:06:59', '2025-10-03 11:06:59');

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

--
-- Déchargement des données de la table `tags_articles`
--

INSERT INTO `tags_articles` (`id`, `libelle`, `description`, `created_at`, `updated_at`) VALUES
(1, 'actualités', NULL, '2025-10-03 11:01:16', '2025-10-03 11:01:16'),
(2, 'société', NULL, '2025-10-03 11:01:16', '2025-10-03 11:01:16'),
(3, 'politique', NULL, '2025-10-03 11:01:16', '2025-10-03 11:01:16');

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
(1, 'actualités', '2025-10-03 11:06:59', '2025-10-03 11:06:59'),
(2, 'société', '2025-10-03 11:06:59', '2025-10-03 11:06:59'),
(3, 'politique', '2025-10-03 11:06:59', '2025-10-03 11:06:59'),
(4, 'culture', '2025-10-03 16:38:10', '2025-10-03 16:38:10'),
(5, 'musique', '2025-10-03 16:45:20', '2025-10-03 16:45:20');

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

--
-- Déchargement des données de la table `type_articles`
--

INSERT INTO `type_articles` (`id`, `libelle`, `created_at`, `updated_at`) VALUES
(1, 'reportage', '2025-10-03 11:01:16', '2025-10-03 11:01:16'),
(2, 'tribune', '2025-10-03 11:19:05', '2025-10-03 11:19:05');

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
(1, 'audio', '2025-10-03 11:06:59', '2025-10-03 11:06:59'),
(2, 'videos', '2025-10-03 11:10:33', '2025-10-03 11:10:33');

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
(1, 1, 1, 'admin', 'super admin', 'admin@haybafm.com', NULL, '$2y$10$u0kltb05WSwF88IAxozth.fd6arCATTOnm/ORu1Cgmeea59fbSY2G', 'admin', '2000-01-01', '0101010101', 'administrateur principale', 1, NULL, NULL, '2025-10-03 10:58:56', '2025-10-03 10:58:56'),
(2, 2, 2, 'sounan', 'sylvestre', 'sylvestresounan34@gmail.com', NULL, '$2y$10$ZRcrWO3zjBerVTe84qUsj.K9mGmeAyXifvhxciTsGtaMZ6Bye7Nh6', 'user', '2005-12-31', '+2250101001001', 'developpeur', 1, NULL, NULL, '2025-10-03 11:01:58', '2025-10-03 11:01:58');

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
(1, '5TySejqXMkY', 'African Women Leaders Network, Mise en place du Chapitre Comores, Intervention de Mme Diop au Gala', NULL, 'https://i.ytimg.com/vi/5TySejqXMkY/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-11-25 08:54:50', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(2, 'gA0CM7VQ7Qo', 'Andrianoely Serena Harisoa à l&#39;African Miss Of the World 2024 au Gabon', NULL, 'https://i.ytimg.com/vi/gA0CM7VQ7Qo/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-11-25 07:52:54', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(3, 'jhe4Y_1SaR8', 'NKWADZITSO', NULL, 'https://i.ytimg.com/vi/jhe4Y_1SaR8/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-21 14:18:01', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(4, '80YGc_7RQjc', 'NKWADZITSO : Un dialogue national, oui pour toutes les composantes de la nation et non des candidats', NULL, 'https://i.ytimg.com/vi/80YGc_7RQjc/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-19 13:12:35', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(5, 'NkpDqvqiXhw', 'Littérature avec le Club de Lecture de la Bibliothèque Inanga de Djongwe', NULL, 'https://i.ytimg.com/vi/NkpDqvqiXhw/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-19 12:55:56', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(6, 'GBfk6o7B1Zk', 'Hari Embepvo yo uhulwa ha mbere na nkame ya dhahabu ? Epvanu kpvwana dhambi itso la siasa ?', NULL, 'https://i.ytimg.com/vi/GBfk6o7B1Zk/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-04-02 09:03:03', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(7, 'bYUwOHd6UAU', 'NKWADZITSO : Wafu Puhu ? Ezahe ze avio esirikali ngwambao ?', NULL, 'https://i.ytimg.com/vi/bYUwOHd6UAU/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-29 18:50:55', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(8, 'f8toRAEtPdg', 'Violences au Mois de Ramadan, des violences nées  de conflits politiques, foncières, sportives, ....', NULL, 'https://i.ytimg.com/vi/f8toRAEtPdg/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-28 12:13:45', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(9, 'i2yGhcf1j7M', 'SENEGAL : Quelles leçons pour les opposants Comoriens qui veulent le changement ?', NULL, 'https://i.ytimg.com/vi/i2yGhcf1j7M/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-26 13:04:57', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(10, 'oZyyQvflgXE', 'Nkwadzitso', NULL, 'https://i.ytimg.com/vi/oZyyQvflgXE/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-26 11:19:24', '2025-10-03 11:01:24', '2025-10-03 11:03:15'),
(11, 'dfhZFB6xmkE', 'Affrontement  entre  Zelensky et Trump à la Maison Blanche,  Quelles Leçons  pour le Monde?', NULL, 'https://i.ytimg.com/vi/dfhZFB6xmkE/mqdefault.jpg', 'HaYbaJumla', NULL, '2025-03-01 15:23:36', '2025-10-03 11:37:00', '2025-10-03 11:37:00'),
(12, 'V4--DA6D5oE', 'Danse du Tari à Mvuni - Ngazidja (Comores)', NULL, 'https://i.ytimg.com/vi/V4--DA6D5oE/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-23 04:36:48', '2025-10-03 11:37:00', '2025-10-03 11:37:00'),
(13, 'aw6XxBQkLok', 'NKWADZITSO : La Loi des Quartiers, La Passivité de l&#39;Etat', NULL, 'https://i.ytimg.com/vi/aw6XxBQkLok/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-22 12:33:21', '2025-10-03 11:37:00', '2025-10-03 11:37:00'),
(14, 'pYl93NuqBfs', 'NKWADZITSO du Jour', NULL, 'https://i.ytimg.com/vi/pYl93NuqBfs/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-06-20 14:05:18', '2025-10-03 11:37:00', '2025-10-03 11:37:00'),
(15, 'fBAEiJrfXuI', 'Fermeture du Magasin Energy +, le fait  d&#39;une administrations incompétentes et Corrompues!', NULL, 'https://i.ytimg.com/vi/fBAEiJrfXuI/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-25 12:45:00', '2025-10-03 15:36:31', '2025-10-03 15:36:31'),
(16, 'rTVxjXO-9PU', 'Journée Mondiale de la santé bucco-dentaire,', NULL, 'https://i.ytimg.com/vi/rTVxjXO-9PU/mqdefault.jpg', 'HaYbaJumla', NULL, '2024-03-22 09:50:10', '2025-10-03 15:36:31', '2025-10-03 15:36:31');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `article_interactions`
--
ALTER TABLE `article_interactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `article_tags`
--
ALTER TABLE `article_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `categorie_articles`
--
ALTER TABLE `categorie_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `categorie_media`
--
ALTER TABLE `categorie_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `contributions`
--
ALTER TABLE `contributions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `localites`
--
ALTER TABLE `localites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `media`
--
ALTER TABLE `media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT pour la table `media_interactions`
--
ALTER TABLE `media_interactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `media_tags`
--
ALTER TABLE `media_tags`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `sondage_utilisateurs`
--
ALTER TABLE `sondage_utilisateurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `statut_articles`
--
ALTER TABLE `statut_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `statut_media`
--
ALTER TABLE `statut_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `tags_articles`
--
ALTER TABLE `tags_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `tags_media`
--
ALTER TABLE `tags_media`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `type_articles`
--
ALTER TABLE `type_articles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `youtube_videos`
--
ALTER TABLE `youtube_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
