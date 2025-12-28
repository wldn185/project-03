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
-- 테이블 구조 `pro3_member`
--

CREATE TABLE `pro3_member` (
  `mb_no` int NOT NULL,
  `mb_id` varchar(20) NOT NULL DEFAULT '',
  `mb_password` varchar(255) NOT NULL DEFAULT '',
  `mb_name` varchar(255) NOT NULL DEFAULT '',
  `mb_level` varchar(11) NOT NULL DEFAULT '',
  `mb_tel` varchar(20) NOT NULL DEFAULT '',
  `mb_email` varchar(255) NOT NULL DEFAULT '',
  `mb_hobby` varchar(255) NOT NULL DEFAULT '',
  `mb_job` varchar(255) NOT NULL DEFAULT '',
  `mb_datetime` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- 테이블의 덤프 데이터 `pro3_member`
--

INSERT INTO `pro3_member` (`mb_no`, `mb_id`, `mb_password`, `mb_name`, `mb_level`, `mb_tel`, `mb_email`, `mb_hobby`, `mb_job`, `mb_datetime`) VALUES
(1, 'wldn185', '$2y$10$hgUm2wij/QxZdAND6gAtmuMahmFGpQPNf/ts30wkBwlg52/X18C9.', '#mb_name', '1', '01011111111', 'wldn185@gmail.com', '', '', '2024-06-20 10:30:10'),
(2, 'girls1231', '$2y$10$Bbyewkgimkmaxo0J4XIuQe.qHfniM9qPwzwnsQq6fnLWcrGeNNUiO', '#mb_name', '1', '01056301234', 'girls1231@naver.com', '', '', '2024-06-20 16:37:03'),
(3, 'admin123', '$2y$10$uk2B7cv/RUbPypN1Ljh04.aW/5g36ejsMkzVJa5JTVCJCxYgUCbHq', '#mb_name', '1', '01012341234', 'test123@gmail.com', '', '', '2024-06-20 17:03:56');

--
-- 덤프된 테이블의 인덱스
--

--
-- 테이블의 인덱스 `pro3_member`
--
ALTER TABLE `pro3_member`
  ADD PRIMARY KEY (`mb_no`),
  ADD UNIQUE KEY `mb_id` (`mb_id`),
  ADD KEY `mb_datetime` (`mb_datetime`);

--
-- 덤프된 테이블의 AUTO_INCREMENT
--

--
-- 테이블의 AUTO_INCREMENT `pro3_member`
--
ALTER TABLE `pro3_member`
  MODIFY `mb_no` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
