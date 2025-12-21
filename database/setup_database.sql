-- Streamtopia Unified Database Setup
-- This script prepares the entire 'topia' database with all necessary tables.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `topia` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `topia`;

-- --------------------------------------------------------
-- USER MANAGEMENT
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `accounts` (
  `User_id` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(30) NOT NULL,
  `Password` varchar(50) NOT NULL,
  `Email` varchar(60) NOT NULL,
  `age` int(11) NOT NULL,
  `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user',
  PRIMARY KEY (`User_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `accounts` (`Name`, `Password`, `User_id`, `Email`, `age`, `role`) VALUES
('pablo', 'lotfi', 71, 'bensalemamine60@gmail.com', 33, 'admin'),
('ghof', 'ghof', 72, 'ghofghof@gmail.com', 77, 'user'),
('assil', 'assil', 73, 'assil@gmail.com', 39, 'user'),
('mahmoud', '5644', 5555, 'mahmoud@gmail.com', 80, 'user')
ON DUPLICATE KEY UPDATE role=VALUES(role);

CREATE TABLE IF NOT EXISTS `abonnement` (
  `id_abon` int(11) NOT NULL AUTO_INCREMENT,
  `User_id` int(11) NOT NULL,
  `vod` int(11) NOT NULL DEFAULT 0,
  `audio_books` int(11) NOT NULL DEFAULT 0,
  `iptv` int(11) NOT NULL DEFAULT 0,
  `date_deb` date NOT NULL,
  `date_fin` date NOT NULL,
  PRIMARY KEY (`id_abon`),
  KEY `jointure` (`User_id`),
  CONSTRAINT `abonnement_ibfk_1` FOREIGN KEY (`User_id`) REFERENCES `accounts` (`User_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `abonnement` (`User_id`, `id_abon`, `vod`, `audio_books`, `iptv`, `date_deb`, `date_fin`) VALUES
(71, 876, 0, 1, 0, '2023-05-12', '2023-05-31'),
(72, 6756, 1, 1, 1, '2023-05-12', '2023-05-31'),
(73, 6757, 0, 0, 1, '2023-05-12', '2023-05-31')
ON DUPLICATE KEY UPDATE User_id=VALUES(User_id);

-- --------------------------------------------------------
-- CINEMA (MOVIES & ACTORS)
-- --------------------------------------------------------

CREATE TABLE `actor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `dateN` date NOT NULL,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `actor` (`id`, `nom`, `prenom`, `dateN`, `img`) VALUES
(22, 'actor1', 'a', '2023-04-12', 'téléchargement.jpeg'),
(23, 'actor2', 'z', '2023-04-08', 'ChrisEvans-2019_r.jpg');

CREATE TABLE `genre` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomg` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `genre` (`id`, `nomg`) VALUES
(7, 'Action, Adventure, Science Fiction, Drama'),
(8, 'Drama, History');

CREATE TABLE `movie` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `DescF` varchar(400) NOT NULL,
  `trailer` varchar(255) NOT NULL,
  `UrlF` varchar(255) NOT NULL,
  `duree` varchar(255) NOT NULL,
  `Released` date NOT NULL,
  `imgs` varchar(255) NOT NULL,
  `actor_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `actor_id` (`actor_id`),
  KEY `genre_id` (`genre_id`),
  CONSTRAINT `movie_ibfk_1` FOREIGN KEY (`actor_id`) REFERENCES `actor` (`id`),
  CONSTRAINT `movie_ibfk_2` FOREIGN KEY (`genre_id`) REFERENCES `genre` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `movie` (`id`, `nom`, `DescF`, `trailer`, `UrlF`, `duree`, `Released`, `imgs`, `actor_id`, `genre_id`) VALUES
(5, 'Avatar', 'In the 22nd century...', 'CM79GTEm2ps', 'ZekafEW6vJs', '162', '2009-08-10', 'avatar.jpeg', 22, 7),
(6, 'Spider-Man: Homecoming', 'Following the events...', 'rk-dF1lIbIg', 'S8ZUtWTuHT4', '133', '2017-05-07', 'spider.jpg', 23, 8),
(8, 'MADAGASCAR', 'Le film met en scène...', 'orAqhC-Hp_o', 'iIKOCMNvm70', '190', '2008-08-02', 'MADAGASCAR.jpg', 22, 8);

CREATE TABLE `rate` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rating` varchar(50) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `genre_id` (`genre_id`),
  KEY `movie_id` (`movie_id`),
  CONSTRAINT `rate_ibfk_1` FOREIGN KEY (`genre_id`) REFERENCES `genre` (`id`),
  CONSTRAINT `rate_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movie` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `rate` (`id`, `rating`, `movie_id`, `genre_id`) VALUES
(2, '5', 6, 8), (3, '3', 8, 8), (4, '5', 8, 8), (5, '1', 8, 8), (6, '4', 8, 8),
(7, '5', 8, 8), (8, '4', 5, 7), (9, '5', 5, 7), (10, '5', 8, 8), (11, '4', 6, 8);

-- --------------------------------------------------------
-- LIBRARY (BOOKS)
-- --------------------------------------------------------

CREATE TABLE `writer` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `daten` date NOT NULL,
  `img` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `writer` (`id`, `nom`, `prenom`, `daten`, `img`) VALUES
(1, 'eyaaaa', 'eya', '2001-12-12', 'avatar.jpeg');

CREATE TABLE `types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomt` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `types` (`id`, `nomt`) VALUES (1, 'History');

CREATE TABLE `books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomB` varchar(50) NOT NULL,
  `DescB` varchar(700) NOT NULL,
  `UrlB` varchar(255) NOT NULL,
  `duree` varchar(255) NOT NULL,
  `Released` date NOT NULL,
  `imgB` varchar(255) NOT NULL,
  `writer_id` int(11) NOT NULL,
  `types_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `writer_id` (`writer_id`),
  KEY `types_id` (`types_id`),
  CONSTRAINT `books_ibfk_1` FOREIGN KEY (`writer_id`) REFERENCES `writer` (`id`),
  CONSTRAINT `books_ibfk_2` FOREIGN KEY (`types_id`) REFERENCES `types` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `books` (`id`, `nomB`, `DescB`, `UrlB`, `duree`, `Released`, `imgB`, `writer_id`, `types_id`) VALUES
(1, 'eya', 'eya', 'j2_R9JHQAMs', '123', '2003-12-12', 'téléchargement.jpeg', 1, 1),
(2, 'atomic', 'asdfds', 'j2_R9JHQAMs', '231', '1996-12-13', 'spider.jpg', 1, 1),
(3, 'eya', 'eya', 'j2_R9JHQAMs', '133', '2004-12-12', 'ChrisEvans-2019_r.jpg', 1, 1);

CREATE TABLE `rates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rating` varchar(50) NOT NULL,
  `book_id` int(11) NOT NULL,
  `types_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `types_id` (`types_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `rates_ibfk_1` FOREIGN KEY (`types_id`) REFERENCES `types` (`id`),
  CONSTRAINT `rates_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `rates` (`id`, `rating`, `book_id`, `types_id`) VALUES
(1, '5', 2, 1), (2, '2', 2, 1), (3, '4', 2, 1), (4, '4', 2, 1), (5, '3', 2, 1), (6, '4', 1, 1), (7, '5', 3, 1);

-- --------------------------------------------------------
-- IPTV
-- --------------------------------------------------------

CREATE TABLE `iptv_category` (
  `id_category` int(11) NOT NULL AUTO_INCREMENT,
  `nom_category` varchar(50) NOT NULL,
  PRIMARY KEY (`id_category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `iptv_category` (`id_category`, `nom_category`) VALUES
(9, 'Tunisian'), 
(10, 'Bein Sports'), 
(11, 'Kids Channels'),
(12, 'News'),
(13, 'Entertainment'),
(14, 'Music'),
(15, 'Documentaries');

CREATE TABLE `iptv_channel` (
  `id_channel` int(11) NOT NULL AUTO_INCREMENT,
  `nom_channel` varchar(30) NOT NULL,
  `url` varchar(100) NOT NULL,
  `frame` varchar(50) NOT NULL,
  `image` text NOT NULL,
  `id_category` int(11) NOT NULL,
  `raiting` int(11) NOT NULL DEFAULT 0,
  `vote_count` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_channel`),
  KEY `id_category` (`id_category`),
  CONSTRAINT `iptv_channel_ibfk_1` FOREIGN KEY (`id_category`) REFERENCES `iptv_category` (`id_category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `iptv_channel` (`id_channel`, `nom_channel`, `url`, `frame`, `image`, `id_category`, `raiting`, `vote_count`) VALUES
-- Kids Channels
(1, 'Nickelodeon Arabia', 'https://www.youtube.com/watch?v=oQCOQmshmS', '', 'logo nickelodeon.jpg', 11, 0, 0),
(2, 'Cartoon Network', 'https://www.youtube.com/watch?v=example1', '', 'cartoon_network.png', 11, 8, 2),
(3, 'Disney Channel', 'https://www.youtube.com/watch?v=example2', '', 'disney.png', 11, 12, 3),
-- Bein Sports
(4, 'Bein Sports 1 HD', 'https://www.youtube.com/watch?v=eIjjS2M4Wxg', '', 'being sports 12.png', 10, 5, 1),
(5, 'Bein Sports 2 HD', 'https://www.youtube.com/watch?v=example3', '', 'bein2.png', 10, 10, 2),
(6, 'Bein Sports 3 HD', 'https://www.youtube.com/watch?v=example4', '', 'bein3.png', 10, 7, 2),
-- Tunisian
(7, 'Alwataneya 2 Live', 'https://www.youtube.com/watch?v=1SxvIr3Pp3U', '', 'wataneya 2.png', 9, 0, 0),
(8, 'Alwataneya 1 Live', 'https://www.youtube.com/watch?v=Bz8j9M8BuXE', '', 'alwataneya 1.png', 9, 3, 1),
(9, 'Elhiwar Ettounsi', 'https://www.youtube.com/watch?v=PGUTqEHDTAY', '', 'elhiwar ettounsi.jpg', 9, 1, 1),
(10, 'Nessma TV', 'https://www.youtube.com/watch?v=example5', '', 'nessma.png', 9, 6, 2),
-- News
(11, 'Al Jazeera', 'https://www.youtube.com/watch?v=example6', '', 'aljazeera.png', 12, 15, 4),
(12, 'BBC Arabic', 'https://www.youtube.com/watch?v=example7', '', 'bbc.png', 12, 12, 3),
(13, 'France 24', 'https://www.youtube.com/watch?v=example8', '', 'france24.png', 12, 8, 2),
-- Entertainment
(14, 'MBC 1', 'https://www.youtube.com/watch?v=example9', '', 'mbc1.png', 13, 10, 3),
(15, 'MBC Drama', 'https://www.youtube.com/watch?v=example10', '', 'mbcdrama.png', 13, 14, 4),
(16, 'Dubai One', 'https://www.youtube.com/watch?v=example11', '', 'dubai.png', 13, 5, 1),
-- Music
(17, 'Rotana Music', 'https://www.youtube.com/watch?v=example12', '', 'rotana.png', 14, 20, 5),
(18, 'Mazzika', 'https://www.youtube.com/watch?v=example13', '', 'mazzika.png', 14, 18, 4),
(19, 'MTV Arabia', 'https://www.youtube.com/watch?v=example14', '', 'mtv.png', 14, 12, 3),
-- Documentaries
(20, 'National Geographic', 'https://www.youtube.com/watch?v=example15', '', 'natgeo.png', 15, 25, 6),
(21, 'Discovery Channel', 'https://www.youtube.com/watch?v=example16', '', 'discovery.png', 15, 22, 5),
(22, 'History Channel', 'https://www.youtube.com/watch?v=example17', '', 'history.png', 15, 18, 4);

-- --------------------------------------------------------
-- FORUM
-- --------------------------------------------------------

CREATE TABLE `forum` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `title` varchar(30) NOT NULL,
  `descrep` varchar(500) NOT NULL,
  `username` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `forum` (`title`, `descrep`, `username`, `id`) VALUES
('hey2', 'hello this ', 'Afnen Ben Yakhlef', 2),
('hey hey', 'afnen', 'Afnen Ben Yakhlef', 3);

CREATE TABLE `reponses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) DEFAULT NULL,
  `rep` varchar(500) DEFAULT NULL,
  `id_forum` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_forum` (`id_forum`),
  CONSTRAINT `reponses_ibfk_1` FOREIGN KEY (`id_forum`) REFERENCES `forum` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `reponses` (`id`, `username`, `rep`, `id_forum`) VALUES
(4, NULL, 'hohohoho', 2);

-- --------------------------------------------------------
-- RECLAMATIONS
-- --------------------------------------------------------

CREATE TABLE `reclamation` (
  `idrec` int(11) NOT NULL AUTO_INCREMENT,
  `numrec` int(11) NOT NULL,
  `titrerec` varchar(20) NOT NULL,
  `description` varchar(50) NOT NULL,
  `iduser` int(11) NOT NULL,
  `status` varchar(10) NOT NULL,
  PRIMARY KEY (`idrec`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `reclamation` (`idrec`, `numrec`, `titrerec`, `description`, `iduser`, `status`) VALUES
(1, 12, 'hhh', 'la 3ad', 12, 'notdone');

CREATE TABLE `reponse` (
  `idrep` int(11) NOT NULL AUTO_INCREMENT,
  `idrec` int(11) NOT NULL,
  `iduser` int(11) NOT NULL,
  `reponse` text NOT NULL,
  PRIMARY KEY (`idrep`),
  KEY `jointure` (`idrec`),
  CONSTRAINT `jointure_reclamation` FOREIGN KEY (`idrec`) REFERENCES `reclamation` (`idrec`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
