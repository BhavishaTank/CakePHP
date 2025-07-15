-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 15, 2025 at 09:37 AM
-- Server version: 5.7.36
-- PHP Version: 8.1.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ck_exam`
--

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

DROP TABLE IF EXISTS `exams`;
CREATE TABLE IF NOT EXISTS `exams` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `duration` int(11) NOT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `subject_id`, `title`, `duration`, `created`, `modified`) VALUES
(1, 1, 'Pythagoras\' theorem - AQA test questions - AQA1', 1, '2023-03-20 07:01:56', '2023-03-20 12:03:40'),
(2, 2, 'English Grammar', 5, '2023-03-20 07:04:15', '2023-03-22 07:09:57');

-- --------------------------------------------------------

--
-- Table structure for table `exam_questions`
--

DROP TABLE IF EXISTS `exam_questions`;
CREATE TABLE IF NOT EXISTS `exam_questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `exam_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `exam_questions`
--

INSERT INTO `exam_questions` (`id`, `exam_id`, `question_id`, `sort_order`, `created`, `modified`) VALUES
(2, 2, 3, 1, '2023-03-20 11:57:11', '2023-03-20 11:57:11'),
(3, 2, 5, 2, '2023-03-20 11:57:11', '2023-03-20 11:57:11'),
(5, 1, 1, 1, '2024-01-16 05:35:24', '2024-01-16 05:35:24'),
(6, 1, 2, 2, '2024-01-16 05:35:24', '2024-01-16 05:35:24');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

DROP TABLE IF EXISTS `questions`;
CREATE TABLE IF NOT EXISTS `questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `topic_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `marks` int(11) NOT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `subject_id`, `topic_id`, `description`, `marks`, `created`, `modified`) VALUES
(1, 1, 7, '<p>Pythagoras\' theorem will work on which type of triangles?</p>', 5, '2023-03-20 06:16:34', '2023-03-20 06:16:34'),
(2, 1, 7, '<p>Which side of the triangle should be labelled as \'c\'?</p>', 3, '2023-03-20 06:17:50', '2023-03-20 06:17:50'),
(3, 2, 8, '<p>Which question word is used for asking about time?</p>', 2, '2023-03-20 06:19:12', '2023-03-20 06:19:12'),
(4, 2, 8, '<p>Choose the correct question word: \"I can\'t find my glasses. _______ are they?\"</p>', 1, '2023-03-20 06:20:18', '2023-03-20 06:20:18'),
(5, 2, 2, '<p>Shruti ______ to study now.</p>', 2, '2023-03-20 06:21:23', '2023-03-20 06:21:23'),
(6, 2, 2, '<p>James ____ to the market yesterday.</p>', 1, '2023-03-20 06:22:05', '2023-03-20 06:22:05');

-- --------------------------------------------------------

--
-- Table structure for table `question_options`
--

DROP TABLE IF EXISTS `question_options`;
CREATE TABLE IF NOT EXISTS `question_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `choice` varchar(255) NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0=no, 1=yes',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `question_options`
--

INSERT INTO `question_options` (`id`, `question_id`, `choice`, `is_correct`, `created`, `modified`) VALUES
(1, 1, 'Right-angled', 1, '2023-03-20 06:16:34', '2023-03-20 06:16:34'),
(2, 1, 'Isosceles', 0, '2023-03-20 06:16:34', '2023-03-20 06:16:34'),
(3, 1, 'Any type of triangle', 0, '2023-03-20 06:16:34', '2023-03-20 06:16:34'),
(4, 2, 'The base', 0, '2023-03-20 06:17:50', '2023-03-20 06:17:50'),
(5, 2, 'The height', 0, '2023-03-20 06:17:50', '2023-03-20 06:17:50'),
(6, 2, 'The hypotenuse', 1, '2023-03-20 06:17:50', '2023-03-20 06:17:50'),
(7, 3, 'where', 1, '2023-03-20 06:19:12', '2023-03-20 06:19:12'),
(8, 3, 'when', 0, '2023-03-20 06:19:12', '2023-03-20 06:19:12'),
(9, 3, 'how', 0, '2023-03-20 06:19:12', '2023-03-20 06:19:12'),
(10, 3, 'what', 0, '2023-03-20 06:19:12', '2023-03-20 06:19:12'),
(11, 4, 'What', 0, '2023-03-20 06:20:18', '2023-03-20 06:20:18'),
(12, 4, 'How', 0, '2023-03-20 06:20:18', '2023-03-20 06:20:18'),
(13, 4, 'Where', 1, '2023-03-20 06:20:18', '2023-03-20 06:20:18'),
(14, 4, 'when', 0, '2023-03-20 06:20:18', '2023-03-20 06:20:18'),
(15, 5, 'going', 0, '2023-03-20 06:21:23', '2023-03-20 06:21:23'),
(16, 5, 'is going', 1, '2023-03-20 06:21:23', '2023-03-20 06:21:23'),
(17, 5, 'will', 0, '2023-03-20 06:21:23', '2023-03-20 06:21:23'),
(18, 6, 'went', 1, '2023-03-20 06:22:05', '2023-03-20 06:22:05'),
(19, 6, 'is left', 0, '2023-03-20 06:22:05', '2023-03-20 06:22:05'),
(20, 6, 'is going', 0, '2023-03-20 06:22:05', '2023-03-20 06:22:05');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `created`, `modified`) VALUES
(1, 'Maths1', '2023-03-17 09:55:52', '2023-03-17 10:01:23'),
(2, 'English', '2023-03-17 09:56:09', '2023-03-17 09:56:09');

-- --------------------------------------------------------

--
-- Table structure for table `topics`
--

DROP TABLE IF EXISTS `topics`;
CREATE TABLE IF NOT EXISTS `topics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `subject_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `topics`
--

INSERT INTO `topics` (`id`, `subject_id`, `name`, `created`, `modified`) VALUES
(2, 2, 'Past Tense', '2023-03-18 06:13:06', '2023-03-18 06:13:06'),
(7, 1, 'Pythagoras', '2023-03-17 12:12:36', '2023-03-17 12:12:36'),
(8, 2, '\'WH\' Questions', '2023-03-17 12:15:20', '2023-03-17 12:15:20');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `confirm_pssword` varchar(100) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '1' COMMENT '0=no, 1=yes',
  `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `confirm_pssword`, `is_admin`, `created`, `modified`) VALUES
(1, 'admin@gmail.com', '$2y$10$WyvF1iC3LcuqHF0LEWbOi.H.XnUAkrDtZcSq9MXdLRzRRoQEV6bt2', '12345678', 1, '2023-03-17 06:35:25', '2023-03-17 06:35:25'),
(2, 'user1@gmail.com', '$2y$10$meSRIF6HjZKMvNHGeHNS2ueJq60vvIGbOZdWkt0VuBz.q84SUc0je', '88888888', 1, '2023-03-17 07:30:24', '2023-03-17 07:30:24');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
