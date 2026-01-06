-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2026 at 09:21 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `movie_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `actors`
--

CREATE TABLE `actors` (
  `act_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `height` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `bio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `actors`
--

INSERT INTO `actors` (`act_id`, `name`, `height`, `dob`, `bio`) VALUES
(53, 'Leonardo DiCaprio', NULL, NULL, NULL),
(54, 'Joseph Gordon-Levitt', NULL, NULL, NULL),
(55, 'Elliot Page', NULL, NULL, NULL),
(56, 'Christian Bale', NULL, NULL, NULL),
(57, 'Heath Ledger', NULL, NULL, NULL),
(58, 'Gary Oldman', NULL, NULL, NULL),
(59, 'Matthew McConaughey', NULL, NULL, NULL),
(60, 'Anne Hathaway', NULL, NULL, NULL),
(61, 'Jessica Chastain', NULL, NULL, NULL),
(62, 'Song Kang-ho', NULL, NULL, NULL),
(63, 'Lee Sun-kyun', NULL, NULL, NULL),
(64, 'Choi Woo-shik', NULL, NULL, NULL),
(65, 'Robert Downey Jr.', NULL, NULL, NULL),
(66, 'Chris Evans', NULL, NULL, NULL),
(67, 'Mark Ruffalo', NULL, NULL, NULL),
(68, 'Keanu Reeves', NULL, NULL, NULL),
(69, 'Laurence Fishburne', NULL, NULL, NULL),
(70, 'Carrie-Anne Moss', NULL, NULL, NULL),
(71, 'Rumi Hiiragi', NULL, NULL, NULL),
(72, 'Miyu Irino', NULL, NULL, NULL),
(73, 'Mari Natsuki', NULL, NULL, NULL),
(74, 'John Travolta', NULL, NULL, NULL),
(75, 'Uma Thurman', NULL, NULL, NULL),
(76, 'Samuel L. Jackson', NULL, NULL, NULL),
(77, 'Tom Hanks', NULL, NULL, NULL),
(78, 'Robin Wright', NULL, NULL, NULL),
(79, 'Gary Sinise', NULL, NULL, NULL),
(80, 'Matthew Broderick', NULL, NULL, NULL),
(81, 'Jeremy Irons', NULL, NULL, NULL),
(82, 'James Earl Jones', NULL, NULL, NULL),
(83, 'Brad Pitt', NULL, NULL, NULL),
(84, 'Edward Norton', NULL, NULL, NULL),
(85, 'Helena Bonham Carter', NULL, NULL, NULL),
(86, 'Joaquin Phoenix', NULL, NULL, NULL),
(87, 'Robert De Niro', NULL, NULL, NULL),
(88, 'Zazie Beetz', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `user_id` int(11) NOT NULL,
  `adm_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `consumers`
--

CREATE TABLE `consumers` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `consumers`
--

INSERT INTO `consumers` (`user_id`, `name`, `email`, `password`) VALUES
(0, 'ali', 'ali@gmail.com', '$2y$10$Lg/Kd/4Uz5lcYIqC89Z7zu369a8h7tvlr9Gp4cDFoFi94NdCQonCS'),
(1, '', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `movie_id` int(11) NOT NULL,
  `act_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`movie_id`, `act_id`) VALUES
(1, 53),
(1, 54),
(1, 55),
(2, 56),
(2, 57),
(2, 58),
(3, 59),
(3, 60),
(3, 61),
(4, 62),
(4, 63),
(4, 64),
(5, 65),
(5, 66),
(5, 67),
(6, 68),
(6, 69),
(6, 70),
(7, 71),
(7, 72),
(7, 73),
(8, 74),
(8, 75),
(8, 76),
(9, 77),
(9, 78),
(9, 79),
(10, 80),
(10, 81),
(10, 82),
(11, 83),
(11, 84),
(11, 85),
(12, 86),
(12, 87),
(12, 88);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `cast` varchar(255) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL,
  `rating` varchar(10) DEFAULT NULL,
  `stars` decimal(3,1) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `poster_url` varchar(255) DEFAULT NULL,
  `views` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `description`, `cast`, `trailer_url`, `rating`, `stars`, `admin_id`, `poster_url`, `views`) VALUES
(1, 'Inception', 'A thief who steals corporate secrets through the use of dream-sharing technology.', NULL, 'https://www.youtube.com/embed/YoHD9XEInc0', 'PG-13', 4.7, NULL, 'https://m.media-amazon.com/images/M/MV5BMjAxMzY3NjcxNF5BMl5BanBnXkFtZTcwNTI5OTM0Mw@@._V1_FMjpg_UX1000_.jpg', 5),
(2, 'The Dark Knight', 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham.', NULL, 'https://www.youtube.com/embed/EXeTwQWrcwY', 'PG-13', 5.0, NULL, 'https://m.media-amazon.com/images/M/MV5BMTMxNTMwODM0NF5BMl5BanBnXkFtZTcwODAyMTk2Mw@@._V1_FMjpg_UX1000_.jpg', 2),
(3, 'Interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanitys survival.', NULL, 'https://www.youtube.com/embed/zSWdZVtXT7E', 'PG-13', 5.0, NULL, 'https://m.media-amazon.com/images/M/MV5BZjdkOTU3MDktN2IxOS00OGEyLWFmMjktY2FiMmZkNWIyODZiXkEyXkFqcGdeQXVyMTMxODk2OTU@._V1_FMjpg_UX1000_.jpg', 1),
(4, 'Parasite', 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.', NULL, 'https://www.youtube.com/embed/5xH0HfJHsaY', 'R', 5.0, NULL, 'https://m.media-amazon.com/images/M/MV5BYWZjMjk3ZTItODQ2ZC00NTY5LWE0ZDYtZTI3MjcwN2Q5NTVkXkEyXkFqcGdeQXVyODk4OTc3MTY@._V1_FMjpg_UX1000_.jpg', 0),
(5, 'Avengers: Endgame', 'After the devastating events of Infinity War, the universe is in ruins.', NULL, 'https://www.youtube.com/embed/TcMBFSGVi1c', 'PG-13', 4.5, NULL, 'https://m.media-amazon.com/images/M/MV5BMTc5MDE2ODcwNV5BMl5BanBnXkFtZTgwMzI2NzQ2NzM@._V1_FMjpg_UX1000_.jpg', 0),
(6, 'The Matrix', 'A computer hacker learns from mysterious rebels about the true nature of his reality.', NULL, 'https://www.youtube.com/embed/vKQi3bBA1y8', 'R', 4.0, NULL, 'https://m.media-amazon.com/images/M/MV5BNzQzOTk3OTAtNDQ0Zi00ZTVkLWI0MTEtMDllZjNkYzNjNTc4L2ltYWdlXkEyXkFqcGdeQXVyNjU0OTQ0OTY@._V1_FMjpg_UX1000_.jpg', 0),
(7, 'Spirited Away', 'A sullen ten-year-old girl wanders into a world ruled by gods, witches, and spirits.', NULL, 'https://www.youtube.com/embed/ByXuk9QqQkk', 'PG', 4.8, NULL, 'https://upload.wikimedia.org/wikipedia/en/d/db/Spirited_Away_Japanese_poster.png', 0),
(8, 'Pulp Fiction', 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine.', NULL, 'https://www.youtube.com/embed/s7EdQ4FqbhY', 'R', 4.0, NULL, 'https://m.media-amazon.com/images/M/MV5BNGNhMDIzZTUtNTBlZi00MTRlLWFjM2ItYzViMjE3YzI5MjljXkEyXkFqcGdeQXVyNzkwMjQ5NzM@._V1_FMjpg_UX1000_.jpg', 0),
(9, 'Forrest Gump', 'The presidencies of Kennedy and Johnson, the Vietnam War, and other events unfold through the perspective of an Alabama man.', NULL, 'https://www.youtube.com/embed/bLvqoHBptjg', 'PG-13', 5.0, NULL, 'https://m.media-amazon.com/images/M/MV5BNWIwODRlZTUtY2U3ZS00Yzg1LWJhNzYtMmZiYmEyNmU1NjMzXkEyXkFqcGdeQXVyMTQxNzMzNDI@._V1_FMjpg_UX1000_.jpg', 0),
(10, 'The Lion King', 'Lion prince Simba and his father are targeted by his bitter uncle, who wants to ascend the throne himself.', NULL, 'https://www.youtube.com/embed/7TavVZMewpY', 'G', 4.5, NULL, 'https://m.media-amazon.com/images/M/MV5BYTYxNGMyZTYtMjE3MS00MzNjLWFjNmYtMDk3N2FmM2JiM2M1XkEyXkFqcGdeQXVyNjY5NDU4NzI@._V1_FMjpg_UX1000_.jpg', 0),
(11, 'Fight Club', 'An insomniac office worker and a devil-may-care soap maker form an underground fight club.', NULL, 'https://www.youtube.com/embed/qtRKdVHc-cE', 'R', 4.7, NULL, 'https://upload.wikimedia.org/wikipedia/en/f/fc/Fight_Club_poster.jpg', 0),
(12, 'Joker', 'In Gotham City, mentally troubled comedian Arthur Fleck is disregarded and mistreated by society.', NULL, 'https://www.youtube.com/embed/zAGVQLHvwOY', 'R', 4.4, NULL, 'https://m.media-amazon.com/images/M/MV5BNGVjNWI4ZGUtNzE0MS00YTJmLWE0ZDctN2ZiYTk2YmI3NTYyXkEyXkFqcGdeQXVyMTkxNjUyNQ@@._V1_FMjpg_UX1000_.jpg', 0),
(15, 'spider man', 'Peter Parker, a shy and awkward high school student, is often bullied by people, including his best friend. His life changes when he is bitten by a genetically altered spider and gains superpowers.', NULL, 'https://www.google.com/search?sca_esv=95f66cc136df0cea&q=Spiderman+2002&stick=H4sIAAAAAAAAAONgFuLQz9U3MKssNlLiBLEMjYoNU7TkspOt9NMyc3LBRHxyRmJRYnJJapFVbn5ZZmrxIla-4ILMlNSi3MQ8BSMDA6MdrIwAFhiun0sAAAA&sa=X&ved=2ahUKEwjoj93GvveRAxVeT2cHHSvpKKoQgOQBegQIPBAG&bi', 'PG-13', 5.0, 7, 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcQpuohw0-Cgxtmdhv6fNeZeCtZIrdNrxT5gMzfq6VhKI1cEJyuP', 6),
(16, 'spider man 2', 'Peter Parker is dissatisfied with life as he loses his job, the love of his life, Mary Jane, and his powers. Amid all the chaos, he must fight Doctor Octopus who threatens to destroy New York City.', NULL, 'https://www.youtube.com/watch?v=1s9Yln0YwCw', 'PG-13', 4.0, 7, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVJwTJ6CK90tQcs1BN6VupiYZ8Mb-KnbxXx4vG6EsKi2KAHHtu', 4),
(17, 'frozen', 'animation ', NULL, '11242', 'PG-13', 0.0, 8, '12234', 2),
(18, 'minion', 'minion for the world', 'tom holland', NULL, 'G', 5.0, 8, 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQVJwTJ6CK90tQcs1BN6VupiYZ8Mb-KnbxXx4vG6EsKi2KAHHtu', 4);

-- --------------------------------------------------------

--
-- Table structure for table `movie_genres`
--

CREATE TABLE `movie_genres` (
  `movie_id` int(11) NOT NULL,
  `genre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `movie_sources`
--

CREATE TABLE `movie_sources` (
  `source_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `platform_name` varchar(50) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movie_sources`
--

INSERT INTO `movie_sources` (`source_id`, `movie_id`, `platform_name`, `url`) VALUES
(1, 1, 'Netflix', 'https://www.netflix.com'),
(2, 1, 'Amazon Prime', 'https://www.amazon.com/primevideo'),
(3, 2, 'Disney+', 'https://www.disneyplus.com');

-- --------------------------------------------------------

--
-- Table structure for table `opinions`
--

CREATE TABLE `opinions` (
  `rev_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `opinion_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `rev_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `rate_star` int(11) DEFAULT NULL CHECK (`rate_star` between 1 and 5),
  `like_count` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `review_text` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`rev_id`, `user_id`, `movie_id`, `rate_star`, `like_count`, `created_at`, `review_text`) VALUES
(12, 2, 1, 5, 0, '2026-01-06 20:51:22', 'hola'),
(13, 3, 1, 4, 0, '2026-01-06 20:52:42', 'i lost the movie in half way. ddnt unstnd wht the room was spinning. but what a fight'),
(15, 4, 1, 5, 0, '2026-01-06 21:05:12', 'why is cillian murphy so skinny :\"))\r\n\r\n'),
(17, 7, 16, 4, 0, '2026-01-07 01:04:45', 'jossss'),
(18, 8, 18, 5, 0, '2026-01-07 01:51:43', 'potato');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `join_date` date DEFAULT current_timestamp(),
  `role` varchar(20) DEFAULT 'consumer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `join_date`, `role`) VALUES
(1, 'Test User', 'test@mango.com', '12345', '2025-12-31', 'consumer'),
(2, 'ali', 'ali@gmail.com', '$2y$10$/QeH5zkuRkVGXcBXlzk4GuLxlAmAash75FsKbH2krXGzY5LZnXQjG', '2026-01-05', 'consumer'),
(3, 'alam', 'alam@gmail.com', '$2y$10$.ENmIzKopElK3Dt918tT/.1tbU45EG61C8Ltq0/a6TzpBkQWET2iG', '2026-01-06', 'consumer'),
(4, 'hridi', 'hr@gmail.com', '$2y$10$bhqMlUPXQaP0fy08MrHEWuv8s5lexxHQm5kV9z0X4RFZ1WZjazwmu', '2026-01-06', 'consumer'),
(5, 'sadia', 'sadia@gmail.com', '$2y$10$x6UrDOO2sq5kA/zvlvlmQ.uKm5LLdPY/eJSZSFIPpHJ3T1.2GweFm', '2026-01-07', 'admin'),
(6, 'soha', 'soha@gmail.com', '$2y$10$zlvyhtgDEdYLc5Z53egxJOF8tSXdhcDUXgbSYBU0/1ut9ZVSLPMYm', '2026-01-07', 'admin'),
(7, 'araf', 'araf@gmail.com', '$2y$10$CgZo4SQUuGPDNU0I/3CUIu.Qj3rTzohGX.dtJcSbUB8wIZdFSBF8q', '2026-01-07', 'admin'),
(8, 'rahman', 'rahman@gmail.com', '$2y$10$kMs1Bw4/q5xhPorV.coueuuwkmYwyPcDv04wGyha9KF2f4rHFBYo2', '2026-01-07', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `watchlists`
--

CREATE TABLE `watchlists` (
  `watch_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT 'My Watchlist',
  `create_date` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlists`
--

INSERT INTO `watchlists` (`watch_id`, `user_id`, `name`, `create_date`) VALUES
(1, 1, 'My Mango List', '2025-12-31'),
(10, 3, 'My Watchlist', '2026-01-06'),
(11, 2, 'My Watchlist', '2026-01-06'),
(12, 4, 'My Watchlist', '2026-01-06'),
(13, 5, 'My Watchlist', '2026-01-07'),
(14, 6, 'My Watchlist', '2026-01-07'),
(15, 7, 'My Watchlist', '2026-01-07'),
(16, 8, 'My Watchlist', '2026-01-07');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist_items`
--

CREATE TABLE `watchlist_items` (
  `watch_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlist_items`
--

INSERT INTO `watchlist_items` (`watch_id`, `movie_id`) VALUES
(1, 1),
(1, 3),
(1, 5),
(10, 2),
(10, 4),
(10, 5),
(11, 1),
(12, 2),
(12, 4),
(16, 1),
(16, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `actors`
--
ALTER TABLE `actors`
  ADD PRIMARY KEY (`act_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `consumers`
--
ALTER TABLE `consumers`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`movie_id`,`act_id`),
  ADD KEY `act_id` (`act_id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`),
  ADD KEY `fk_movies_users` (`admin_id`);

--
-- Indexes for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`movie_id`,`genre`);

--
-- Indexes for table `movie_sources`
--
ALTER TABLE `movie_sources`
  ADD PRIMARY KEY (`source_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `opinions`
--
ALTER TABLE `opinions`
  ADD PRIMARY KEY (`rev_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`rev_id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `fk_reviews_users` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `watchlists`
--
ALTER TABLE `watchlists`
  ADD PRIMARY KEY (`watch_id`),
  ADD KEY `fk_watchlists_users` (`user_id`);

--
-- Indexes for table `watchlist_items`
--
ALTER TABLE `watchlist_items`
  ADD PRIMARY KEY (`watch_id`,`movie_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `actors`
--
ALTER TABLE `actors`
  MODIFY `act_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `movie_sources`
--
ALTER TABLE `movie_sources`
  MODIFY `source_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `rev_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `watchlists`
--
ALTER TABLE `watchlists`
  MODIFY `watch_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `features`
--
ALTER TABLE `features`
  ADD CONSTRAINT `features_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `features_ibfk_2` FOREIGN KEY (`act_id`) REFERENCES `actors` (`act_id`) ON DELETE CASCADE;

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `fk_movies_users` FOREIGN KEY (`admin_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `movie_genres_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE;

--
-- Constraints for table `movie_sources`
--
ALTER TABLE `movie_sources`
  ADD CONSTRAINT `movie_sources_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE;

--
-- Constraints for table `opinions`
--
ALTER TABLE `opinions`
  ADD CONSTRAINT `opinions_ibfk_1` FOREIGN KEY (`rev_id`) REFERENCES `reviews` (`rev_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `opinions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `consumers` (`user_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlists`
--
ALTER TABLE `watchlists`
  ADD CONSTRAINT `fk_watchlists_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist_items`
--
ALTER TABLE `watchlist_items`
  ADD CONSTRAINT `watchlist_items_ibfk_1` FOREIGN KEY (`watch_id`) REFERENCES `watchlists` (`watch_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watchlist_items_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
