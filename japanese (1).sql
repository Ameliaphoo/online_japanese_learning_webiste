-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2024 at 10:39 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `japanese`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `level` enum('N1','N2','N3','N4','N5','Basic') NOT NULL,
  `price` int(11) NOT NULL,
  `course_photo` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `description`, `level`, `price`, `course_photo`) VALUES
(2, 'Beginner Level', 'Really suitable for starter level. This course includes basic writing of Japanese Alphabet Hiragana, Katakana and the pronunciation. Learn also counting in Japanses and basic phrases. After this learn N5 Level', 'Basic', 150000, 'n5.jpg'),
(3, 'N5 Level', 'After basic level study the N5 Level. N5 lessons includes most basic words for daily life. It also includes basic writing kanji and basic conversation. Mostly basic grammar included. ', 'N5', 150000, 'n5.jpg'),
(4, 'N4 Level', 'After taking N5 level course perfectly, move to the N4 Level. It will include honorific words in Japanese and verb patterns. If you finished this course, you can talk daily conversation. ', 'N4', 200000, 'n4.jpg'),
(5, 'N3 Level', 'If you finished Level N4, continue N3 Level. N3 Level can be called as intermediate level. If you finished N3 level, you can read road sign language, read curry recipe and  most useful daily life words. ', 'N3', 250000, 'n3.jpg'),
(6, 'N2 Level', 'N2 Level is advanced level. In N2 Level, it includes many political words, business words and cultural words. After finishing N2 Level, you can listen and reads some news and can watch simple anime without subtitle. ', 'N2', 250000, 'n2.jpg'),
(7, 'N1 Level', 'N1 is the highest level according to the Japanese Proficiency Level Determination. After finishing N1 level, you can do interpretation, translation and business communication. Although it says highest, there is another Japanese Level of Business Japanese Subject (BJT).', 'N1', 300000, 'n1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `lesson_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `lesson_title` varchar(100) NOT NULL,
  `lesson_content` text DEFAULT NULL,
  `video_file` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`lesson_id`, `course_id`, `lesson_title`, `lesson_content`, `video_file`) VALUES
(1, 2, 'Beginner-DAY1', 'Learn alphabet with songs', 'alphabet.mp4'),
(2, 2, 'Beginner-DAY2', 'Learn words with alphabet', 'alpahbetsong.mp4'),
(3, 3, 'N5-Day 1', 'Grammar for beginner', 'n5_1.mp4'),
(4, 3, 'N5-Day 2', 'Let\'s learn Basic Grammar sentence structure', 'n5_2.mp4'),
(5, 4, 'N4-Day1', 'Parts of Knaji', 'n4_1.mp4'),
(6, 4, 'N4-Day2', 'Kanji about apartment', 'n4_2.mp4'),
(7, 5, 'N3-DAY1', 'Learn the vocabulary about conjunction', 'n3_1.mp4'),
(8, 5, 'N3-DAY2', 'Vocabulary which contains 何（なに）', 'n3_2.mp4'),
(9, 5, 'N3-DAY3', 'Vocabulary which have negative meaning（否定表現）', 'n3_3.mp4'),
(10, 6, 'N2-DAY1', 'Kanji Master （第　一課）with flashcards', 'n2_1.mp4'),
(11, 6, 'N2-DAY2', 'Learn Kanji with flash card', 'n2_2.mp4'),
(12, 7, 'N1-Day1', 'Learn grammar with anime', 'n1_1.mp4'),
(13, 6, 'N2Kanji-quiz', 'Train Kanji with quiz', 'n2-quiz.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `purchase_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `purchase_date` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`purchase_id`, `user_id`, `course_id`, `payment_method`, `purchase_date`) VALUES
(1, 11, 2, 'credit_card', '2024-08-01'),
(2, 11, 2, 'credit_card', '2024-08-01'),
(3, 15, 2, 'credit_card', '2024-08-01'),
(4, 14, 2, 'paypal', '2024-08-02'),
(5, 16, 2, 'credit_card', '2024-08-02'),
(6, 17, 2, 'credit_card', '2024-08-03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `role`) VALUES
(3, 'Aye Myat Phoo Khine', 'ayemyat@gmail.com', '$2y$10$iWPcuqIAqQmm02spUqMvk.i7trtVBddqOGHrxizban.J0O.v.Z7S6', 'student'),
(7, 'Soe Min', 'soemoe@gmail.com', '$2y$10$Tj42G3tYGcAfq6fqWPGMX.utHH.GitmeJL7l.DfrZDuE1Y1jRu1QK', 'student'),
(9, 'Admin', 'admin@gmail.com', '$2y$10$5jbHjn23aJ5xgB3E..2BvuHDKqQrSNgrqjLpujVKsN50QUUwBlwG.', 'admin'),
(10, 'Hsu Marry', 'hsumarry@gmail.com', '$2y$10$Uv/LEzbObrOGRb8j9ye.reHbkhexmPQfLw8XBceKOwTXFqWsvFnzC', 'student'),
(11, 'Kit Kit', 'kitkit@gmail.com', '$2y$10$u/DxLfvBsWY7F2xeqgxedOD8x0IWod1Ni4s/IT1egyQHs7AE0.00.', 'student'),
(12, 'Admin', 'admin@admin.com', 'admin', 'admin'),
(13, 'Phoo Phoo', 'phoo@gmail.com', '$2y$10$EEBiPh8rLYi.w9wti4igl.F/aloS64UUCT/qT1crHjWTK5EQyi0DC', 'admin'),
(14, 'MayZin', 'mayzin@gmail.com', '$2y$10$3toHrwixlsuUK8i4G/RbX.vOAI.GzkdTSrS6Uoriy4b0L1xoyjf0S', 'student'),
(15, 'mama', 'mama@gmail.com', '$2y$10$EEzeKNU0nWqEOsoUefBek.X9hm5M03QjLIhUCekQF0u8IvR2Xlx.G', 'student'),
(16, 'Kyi Sin', 'kyisin@gmail.com', '$2y$10$9K3uP/yqsvv4gxvgXU5Q.OLSf4Qv62efBVwR8/M3jbrFfDlgOb6my', 'student'),
(17, 'Yu Yu', 'yuyu@gmail.com', '$2y$10$jTmyoV0KqkJkyrCXxofG6.s1Ikj04I4h4Gw8U2I9D/5cfsNb89Afu', 'student');

-- --------------------------------------------------------

--
-- Table structure for table `user_review`
--

CREATE TABLE `user_review` (
  `review_id` int(11) NOT NULL,
  `review_text` text DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_review`
--

INSERT INTO `user_review` (`review_id`, `review_text`, `name`, `email`) VALUES
(1, 'This is really great application to learn Japanese Language. I highly recommend it.', 'Soe Moe', 'soemoe@gmail.com'),
(4, 'They give PDF file free. Course fee is suitable. It is good for both beginner and advanced level.', 'Aye Myat Phoo Khine', 'ayemyat@gamil.com'),
(5, 'I really recommend this website. It is helpful in my study journey of learning Japanese!!!', 'Kaung Khant Kyaw', 'kkk@gmail.com'),
(6, 'I &#039;m really impress their teaching techniques. They have clear curriculum and teaching skill. We can understand easily.', 'Phoo Phoo', 'khinephoo3@gmail.com'),
(7, 'I think it is great application.  Learning is not boring and it is fun and happy thing.', 'Kay Khine', 'kay@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`lesson_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`purchase_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_review`
--
ALTER TABLE `user_review`
  ADD PRIMARY KEY (`review_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `lesson_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `purchase_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_review`
--
ALTER TABLE `user_review`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `lessons_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `purchases_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
