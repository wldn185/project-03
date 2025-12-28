-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- 생성 시간: 24-06-20 17:44
-- 서버 버전: 8.0.36
-- PHP 버전: 8.2.20

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 데이터베이스: `wldn185`
--

-- --------------------------------------------------------

--
-- 테이블 구조 `pro3_notice`
--

CREATE TABLE `pro3_notice` (
  `id` int NOT NULL,
  `subject` varchar(255) NOT NULL DEFAULT '',
  `name` varchar(50) NOT NULL DEFAULT '',
  `memo` varchar(255) NOT NULL DEFAULT '',
  `pwd` varchar(255) NOT NULL DEFAULT '',
  `datetime` datetime NOT NULL DEFAULT (curdate()),
  `ip` varchar(255) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- 테이블의 덤프 데이터 `pro3_notice`
--

INSERT INTO `pro3_notice` (`id`, `subject`, `name`, `memo`, `pwd`, `datetime`, `ip`) VALUES
(1, '테스트 게시글입니다. 수정', '테스트', '테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 테스트 게시글 ', '$2y$10$2fSOZDLkss9ZqmVjO0./FuFT.2M/D/p1FW1WDaVRLNlrwMRyxrT62', '2024-06-20 10:31:42', '106.246.249.226'),
(2, '단양 추천 여행지', '관리자', '안녕하세요안녕하세요 안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요', '$2y$10$enhMpunyA39VOcFK68Qhtu2HLLKL.KxyV0wAaWfWvWgi/eKx3ojeW', '2024-06-20 10:38:00', '106.246.249.226'),
(3, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(4, '공지사항', '공지사항', '공지사항', '$2y$10$E631ru.yvfo3itm4LvCzCOjmHnTCiS.NOw3a/HE8XvCVZ69eJPtPO', '2024-06-20 16:35:52', '106.246.249.226'),
(6, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(7, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(8, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(9, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(10, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(11, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(12, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(13, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(14, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(15, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(16, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(17, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(18, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(19, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(20, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(21, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(22, 'test1', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(23, 'test', 'test', 'test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test test ', '$2y$10$CSAIeUBupYP1BHeNIYOTS.CfQms8VDylEG5ojzzR05oXUxwzG9Bv6', '2024-06-20 13:31:26', '106.246.249.226'),
(24, '단양 추천 여행지', '관리자', '안녕하세요안녕하세요 안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요안녕하세요', '$2y$10$enhMpunyA39VOcFK68Qhtu2HLLKL.KxyV0wAaWfWvWgi/eKx3ojeW', '2024-06-20 10:38:00', '106.246.249.226'),
(25, '공지사항', '공지사항', '공지사항', '$2y$10$E631ru.yvfo3itm4LvCzCOjmHnTCiS.NOw3a/HE8XvCVZ69eJPtPO', '2024-06-20 16:35:52', '106.246.249.226');

--
-- 덤프된 테이블의 인덱스
--

--
-- 테이블의 인덱스 `pro3_notice`
--
ALTER TABLE `pro3_notice`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `id` (`id`);

--
-- 덤프된 테이블의 AUTO_INCREMENT
--

--
-- 테이블의 AUTO_INCREMENT `pro3_notice`
--
ALTER TABLE `pro3_notice`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
