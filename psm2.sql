-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- 主机： localhost
-- 生成日期： 2024-07-18 09:45:57
-- 服务器版本： 10.5.20-MariaDB
-- PHP 版本： 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- 数据库： `id22317173_psm2`
--

-- --------------------------------------------------------

--
-- 表的结构 `course`
--

CREATE TABLE `course` (
  `course_id` varchar(11) NOT NULL,
  `course_name` char(50) NOT NULL,
  `course_department` char(5) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `course`
--

INSERT INTO `course` (`course_id`, `course_name`, `course_department`) VALUES
('BIC30603', 'PSM1', 'fsktm'),
('BIC30704', 'PSM2', 'fsktm'),
('BIS20303', 'Web Security', 'fsktm'),
('BIW33101', 'Testing', 'fsktm'),
('BIW33403', 'Pervasive Computing', 'fsktm'),
('BIW33503', 'Special Topics in Web Technology', 'fsktm'),
('BIW33803', 'Internet Of Things', 'fsktm'),
('UHB40102', 'English for Occupational Purposes', 'ppb');

-- --------------------------------------------------------

--
-- 表的结构 `courseslot`
--

CREATE TABLE `courseslot` (
  `course_slot_id` int(11) NOT NULL,
  `course_id` varchar(11) NOT NULL,
  `course_section` int(2) NOT NULL,
  `course_type` char(10) NOT NULL,
  `course_day` char(10) NOT NULL,
  `course_timeslot` int(11) NOT NULL,
  `course_duration` int(1) NOT NULL,
  `course_lecturer` char(100) NOT NULL,
  `course_room` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `courseslot`
--

INSERT INTO `courseslot` (`course_slot_id`, `course_id`, `course_section`, `course_type`, `course_day`, `course_timeslot`, `course_duration`, `course_lecturer`, `course_room`) VALUES
(1, 'BIW33803', 6, 'tutorial', 'Monday', 16, 2, 'Dr. Nayef', 'Msk3'),
(2, 'BIW33803', 5, 'tutorial', 'Tuesday', 9, 2, 'Dr. Nayef', 'Msk3'),
(3, 'BIW33803', 13, 'tutorial', 'Tuesday', 11, 2, 'Dr. Nayef', 'Msk3'),
(4, 'BIW33803', 5, 'lecture', 'Thursday', 8, 2, 'Dr. Nayef', 'Auditorium'),
(5, 'BIW33803', 6, 'lecture', 'Thursday', 8, 2, 'Dr. Nayef', 'Auditorium'),
(6, 'BIW33803', 13, 'lecture', 'Thursday', 8, 2, 'Dr. Nayef', 'Auditorium'),
(8, 'BIW33503', 6, 'tutorial', 'Wednesday', 9, 2, 'Dr. Zuraidin', 'Msk3'),
(9, 'BIW33503', 5, 'tutorial', 'Wednesday', 14, 2, 'Dr. Zuraidin', 'Msk3'),
(10, 'BIW33503', 5, 'lecture', 'Thursday', 16, 2, 'Dr. Zuraidin', 'Auditorium'),
(11, 'BIW33503', 6, 'lecture', 'Thursday', 16, 2, 'Dr. Zuraidin', 'Auditorium'),
(12, 'BIW33403', 5, 'lecture', 'Monday', 8, 2, 'Dr. Suhaimi', 'Bt1'),
(13, 'BIW33403', 5, 'tutorial', 'Tuesday', 11, 2, 'Dr. Suhaimi', 'Mpi'),
(14, 'BIS20303', 6, 'tutorial', 'Tuesday', 9, 2, 'Prof. Dr. Hairulnizam', 'Mtw3'),
(15, 'BIS20303', 5, 'lecture', 'Thursday', 14, 2, 'Prof. Dr. Hairulnizam', 'Bs1'),
(16, 'BIS20303', 6, 'lecture', 'Thursday', 14, 2, 'Prof. Dr. Hairulnizam', 'Bs1'),
(17, 'BIS20303', 13, 'lecture', 'Thursday', 14, 2, 'Prof. Dr. Hairulnizam', 'Bs1'),
(18, 'BIS20303', 5, 'tutorial', 'Friday', 8, 2, 'Prof. Dr. Hairulnizam', 'Mtw3'),
(19, 'BIS20303', 13, 'tutorial', 'Friday', 10, 2, 'Prof. Dr. Hairulnizam', 'Mtw3'),
(20, 'UHB40102', 12, 'lecture', 'Wednesday', 14, 3, 'Dr. Noryusliza', 'Auditorium');

-- --------------------------------------------------------

--
-- 表的结构 `student_timetable`
--

CREATE TABLE `student_timetable` (
  `student_timetable_id` int(11) NOT NULL,
  `user_id` varchar(11) NOT NULL,
  `course_slot_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `student_timetable`
--

INSERT INTO `student_timetable` (`student_timetable_id`, `user_id`, `course_slot_id`) VALUES
(43, 'ai210416', 12),
(44, 'ai210416', 14),
(45, 'ai210416', 13),
(46, 'ai210416', 16),
(47, 'ai210416', 12),
(48, 'ai210416', 1),
(49, 'ai210416', 14),
(50, 'ai210416', 13),
(51, 'ai210416', 8),
(52, 'ai210416', 20),
(53, 'ai210416', 5),
(54, 'ai210416', 16),
(55, 'ai210416', 11);

-- --------------------------------------------------------

--
-- 表的结构 `user`
--

CREATE TABLE `user` (
  `user_id` varchar(11) NOT NULL,
  `name` char(100) NOT NULL,
  `user_type` enum('admin','lecturer','user') DEFAULT NULL,
  `faculty` char(5) DEFAULT NULL,
  `programme` char(3) DEFAULT NULL,
  `year` int(8) DEFAULT NULL,
  `semester` int(1) DEFAULT NULL,
  `pak` char(100) DEFAULT NULL,
  `course_id` varchar(11) DEFAULT NULL,
  `timetable_id` int(11) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `personal_email` varchar(255) DEFAULT NULL,
  `picture` longblob DEFAULT NULL,
  `sug_section` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `user`
--

INSERT INTO `user` (`user_id`, `name`, `user_type`, `faculty`, `programme`, `year`, `semester`, `pak`, `course_id`, `timetable_id`, `phone_no`, `personal_email`, `picture`, `sug_section`) VALUES
('admin1', 'admin1', 'admin', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
('ai210416', 'Tan Hong Ming', 'user', 'fsktm', 'BIW', 20202021, 1, 'hana', NULL, NULL, NULL, NULL, NULL, NULL),
('ai210417', 'Testing 0417', 'user', 'fsktm', 'BIT', 20202021, 1, 'firkhan', NULL, NULL, NULL, NULL, NULL, NULL),
('firkhan', 'firkhan', 'lecturer', 'fsktm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sec1'),
('hana', 'hana', 'lecturer', 'fsktm', NULL, NULL, NULL, NULL, NULL, NULL, '0123456789', 'hana@email.com', NULL, 'sec6'),
('zana', 'Rozanawati Binti Darman', 'lecturer', 'fsktm', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '');

-- --------------------------------------------------------

--
-- 表的结构 `userregistration`
--

CREATE TABLE `userregistration` (
  `userRegistration_id` int(11) NOT NULL,
  `user_id` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `user_type` enum('admin','lecturer','user') DEFAULT NULL,
  `password` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- 转存表中的数据 `userregistration`
--

INSERT INTO `userregistration` (`userRegistration_id`, `user_id`, `email`, `user_type`, `password`, `status`) VALUES
(2, 'admin1', 'admin1@psm.com', 'admin', 'ee41c226e14ec6f0e9c7c2a1fc9bfa00', 'active'),
(3, 'hana', 'hana@psm.com', 'lecturer', 'c36f5913e7321b968a9860d9ea1c52a4', 'active'),
(5, 'firkhan', 'firkhan@psm.com', 'lecturer', '2b97ac2a742798d2096ab8d24c37cb97', 'active'),
(7, 'ai210416', 'ai210416@psm.com', 'user', '6f26278d2dac615b7824465b9e3ace2d', 'active'),
(8, 'ai210001', 'ai21001@psm.com', 'user', '6e145466c34e7d7526bc01e7f5f55807', 'active'),
(9, 'ai210001', 'ai210001@psm.com', 'user', '2a3a3558c3f0777f3f0f9fdf27d069b4', 'active'),
(10, 'ai210415', 'ai210415@psm.com', 'user', 'c49ebc77650dc9bcdd2b31d12ad9c942', 'active'),
(11, 'ai210414', 'ai210414@psm.com', 'user', '25f56e046434c1793ce689bc32889de9', 'active'),
(12, 'ai210417', 'ai210417@psm.com', 'user', '06c6734841855a984caf6b485eb4edef', 'active');

--
-- 转储表的索引
--

--
-- 表的索引 `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`course_id`);

--
-- 表的索引 `courseslot`
--
ALTER TABLE `courseslot`
  ADD PRIMARY KEY (`course_slot_id`);

--
-- 表的索引 `student_timetable`
--
ALTER TABLE `student_timetable`
  ADD PRIMARY KEY (`student_timetable_id`);

--
-- 表的索引 `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`);

--
-- 表的索引 `userregistration`
--
ALTER TABLE `userregistration`
  ADD PRIMARY KEY (`userRegistration_id`);

--
-- 在导出的表使用AUTO_INCREMENT
--

--
-- 使用表AUTO_INCREMENT `courseslot`
--
ALTER TABLE `courseslot`
  MODIFY `course_slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- 使用表AUTO_INCREMENT `student_timetable`
--
ALTER TABLE `student_timetable`
  MODIFY `student_timetable_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- 使用表AUTO_INCREMENT `userregistration`
--
ALTER TABLE `userregistration`
  MODIFY `userRegistration_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
