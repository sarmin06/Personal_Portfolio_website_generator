-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2026 at 10:35 AM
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
-- Database: `ritu`
--

-- --------------------------------------------------------

--
-- Table structure for table `education_skills`
--

CREATE TABLE `education_skills` (
  `id` int(11) NOT NULL,
  `cv_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ssc` varchar(100) DEFAULT NULL,
  `ssc_session` varchar(100) DEFAULT NULL,
  `ssc_college` varchar(255) DEFAULT NULL,
  `hsc` varchar(100) DEFAULT NULL,
  `hsc_session` varchar(100) DEFAULT NULL,
  `hsc_college` varchar(255) DEFAULT NULL,
  `honours` varchar(100) DEFAULT NULL,
  `honours_session` varchar(100) DEFAULT NULL,
  `honours_college` varchar(255) DEFAULT NULL,
  `masters` varchar(100) DEFAULT NULL,
  `masters_session` varchar(100) DEFAULT NULL,
  `masters_college` varchar(255) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `computer_proficiencies` text DEFAULT NULL,
  `languages` text DEFAULT NULL,
  `work_experience` text DEFAULT NULL,
  `interests` text DEFAULT NULL,
  `coding_profile` text DEFAULT NULL,
  `publications` text DEFAULT NULL,
  `reference1` text DEFAULT NULL,
  `reference2` text DEFAULT NULL,
  `reference3` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `education_skills`
--

INSERT INTO `education_skills` (`id`, `cv_id`, `user_id`, `ssc`, `ssc_session`, `ssc_college`, `hsc`, `hsc_session`, `hsc_college`, `honours`, `honours_session`, `honours_college`, `masters`, `masters_session`, `masters_college`, `skills`, `computer_proficiencies`, `languages`, `work_experience`, `interests`, `coding_profile`, `publications`, `reference1`, `reference2`, `reference3`) VALUES
(1, 1, 2, '5', '2020', 'B. K. K. M. High School', '5', '2022', 'NDC', '3.50', '2027', 'University of Barishal', '3.60', '2029', 'University of Barishal', 'HTML, CSS, JS', 'Hardware, Software, AI', 'English ', 'Different organization', 'Travelling', NULL, NULL, NULL, NULL, NULL),
(5, 5, 3, 'GPA 5.00', '2016-17', 'Dhaka Residentials', 'GPA 4.95', '2018-19', 'Dhaka College', 'B.Sc in CS', '2020-24', 'University of Dhaka', NULL, NULL, NULL, 'Graphic Design, Content Writing', 'Microsoft Office, Photoshop, Illustrator', 'English, Bengali', 'Intern at Tech Firm (2023)', 'Reading, Photography, Traveling', NULL, NULL, NULL, NULL, NULL),
(6, 6, 3, 'GPA 5.00', '2005', 'Viqarunnisa', 'GPA 5.00', '2007', 'Holy Cross', 'B.A in English', '2008-12', 'DU', 'M.A in Linguistics', '2013-14', 'Oxford', 'Educational Leadership, Curriculum Design', 'LMS Platforms, Zoom, Google Class', 'English (Native), Bengali', 'Associate Professor at DU (2020-Present)', 'Research, Literature', NULL, '1. Impact of AI on Modern Education (2022)\n2. Linguistics in Digital Age (2021)', 'Dr. Rahim, HOD, DU', 'Prof. Karim, Dean, DU', NULL),
(7, 7, 3, 'GPA 5.00', '2010', 'St. Joseph', 'GPA 5.00', '2012', 'Notre Dame', 'B.Sc in CSE', '2013-17', 'BUET', NULL, NULL, NULL, 'Full Stack Development, Microservices', 'React.js, Node.js, PHP, AWS, Docker', 'English, Bengali', 'Senior Software Engineer at GlobalTech (2018-Present)', 'Open Source, Gaming', 'GitHub: github.com/davidmiller\nLeetCode: leetcode.com/david_m', NULL, 'Tech Lead, GlobalTech', NULL, NULL),
(8, 9, 4, 'GPA 5.00', '2018', 'Central High', 'GPA 4.90', '2020', 'City College', 'BBA', '2021-25', 'State University', '', '', '', 'Public Speaking, Event Management, Writing', 'MS Office, Google Workspace, Canva', 'Bengali, English', 'Volunteered at Youth Carnival 2023', 'Photography, Debating', NULL, NULL, NULL, NULL, NULL),
(9, 10, 4, 'GPA 5.00', '2010', 'Zilla School', 'GPA 5.00', '2012', 'Govt College', 'B.A Honors', '2013-17', 'University of Arts', 'M.A English', '2018-19', 'University of Arts', 'Classroom Management, Curriculum Design', 'Zoom, Google Classroom, Turnitin', 'English, Bengali', 'Lecturer at ABC Institute (2020-Present)', 'English Literature, Classical Music', NULL, 'Modern Trends in Phonetics (2022)', NULL, NULL, NULL),
(10, 11, 4, 'GPA 5.00', '2014', 'Cantonment Public', 'GPA 5.00', '2016', 'Notre Dame', 'B.Sc in CSE', '2017-21', 'Engineering University', '', '', '', 'Data Structures, System Design, DevOps', 'React, Node.js, Python, MySQL, Docker', 'English, Bengali', 'Full Stack Developer at TechSolutions (2021-Present)', 'Open Source Contribution, Chess', 'GitHub: github.com/ritu_dev', NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_info`
--

CREATE TABLE `personal_info` (
  `id` int(11) NOT NULL,
  `cv_id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nationality` varchar(100) DEFAULT NULL,
  `religion` varchar(100) DEFAULT NULL,
  `present_address` text DEFAULT NULL,
  `permanent_address` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `personal_info`
--

INSERT INTO `personal_info` (`id`, `cv_id`, `name`, `phone`, `email`, `nationality`, `religion`, `present_address`, `permanent_address`, `image`) VALUES
(1, 1, 'Md. Readul Haque Sohan', '01533138489', 'readulsohan@gmail.com', 'BANGLADESHI', 'Islam', 'Tambaram East', 'weawfsrgrb', '1772355255_bg.jpg.jpg'),
(5, 5, 'Alex Johnson', '01712-345678', 'alex.stu@example.com', 'Bangladeshi', 'Islam', 'Dhanmondi, Dhaka', 'Mymensingh, Bangladesh', 'demo_student.png'),
(6, 6, 'Dr. Sarah Smith', '01911-987654', 'sarah.edu@example.com', 'Bangladeshi', 'Islam', 'Uttara, Dhaka', 'Comilla, Bangladesh', 'demo_teacher.png'),
(7, 7, 'Engr. David Miller', '01822-112233', 'david.tech@example.com', 'Bangladeshi', 'Christianity', 'Banani, Dhaka', 'Sylhet, Bangladesh', 'demo_engineer.png'),
(8, 9, 'Ritu (Student)', '01500-000000', 'ritu@gmail.com', 'Bangladeshi', 'Islam', 'Dhaka, Bangladesh', 'Khulna, Bangladesh', 'demo_student.png'),
(9, 10, 'Mrs. Ritu', '01500-000000', 'ritu@gmail.com', 'Bangladeshi', 'Islam', 'Dhaka, Bangladesh', 'Khulna, Bangladesh', 'demo_teacher.png'),
(10, 11, 'Engr. Ritu', '01500-000000', 'ritu@gmail.com', 'Bangladeshi', 'Islam', 'Dhaka, Bangladesh', 'Khulna, Bangladesh', 'demo_engineer.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'User',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Main Administrator', 'admin@cvmaker.com', '$2y$10$eoM.7SzHyBk3g3GPWh4oReyLkK.HxJ4tMjjJq8oS/d6rSac7CLhXO', 'Admin', '2026-03-01 08:43:17'),
(2, 'linath', 'linath@gmail.com', '$2y$10$n/SYgXZk6xoZ1BVon3s8yugZfEPIpIubt.iXqtsiHHo/hlx52wP2O', 'Student', '2026-03-01 08:51:44'),
(3, 'Ashmita', 'ashmita@gmail.com', '$2y$10$1VIuvz49EP4nLpjxfvIdJ.RQreZgpUY44/GrVTog8ZtEajOvdfnYK', 'Student', '2026-03-01 09:14:57'),
(4, 'ritu', 'ritu@gmail.com', '$2y$10$bAr.Fhb0vQd0SoBAKDmQ2u/9uTQ5G1Yj.ad3gVeCUak75KzejQBzC', 'Teacher', '2026-03-01 09:27:47');

-- --------------------------------------------------------

--
-- Table structure for table `user_cvs`
--

CREATE TABLE `user_cvs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `cv_title` varchar(255) NOT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_cvs`
--

INSERT INTO `user_cvs` (`id`, `user_id`, `role`, `cv_title`, `remarks`, `created_at`) VALUES
(1, 2, 'Student', 'My CV - 2026-03-01 09:52', NULL, '2026-03-01 08:52:00'),
(5, 3, 'Student', 'Professional Student CV', 'Demo - Template for Students', '2026-03-01 09:14:57'),
(6, 3, 'Teacher', 'Academic Lecturer CV', 'Demo - Academic Template', '2026-03-01 09:14:57'),
(7, 3, 'Engineer', 'Senior Software Engineer CV', 'Demo - Engineering Template', '2026-03-01 09:14:57'),
(8, 4, 'Student', 'My CV - 2026-03-01 10:28', NULL, '2026-03-01 09:28:09'),
(9, 4, 'Student', 'Ritu - Student CV', 'Entry level student profile', '2026-03-01 09:30:05'),
(10, 4, 'Teacher', 'Ritu - Academic CV', 'Teaching and research profile', '2026-03-01 09:30:05'),
(11, 4, 'Engineer', 'Ritu - Tech CV', 'Software engineering profile', '2026-03-01 09:30:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `education_skills`
--
ALTER TABLE `education_skills`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cv_id` (`cv_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `personal_info`
--
ALTER TABLE `personal_info`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cv_id` (`cv_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_cvs`
--
ALTER TABLE `user_cvs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `education_skills`
--
ALTER TABLE `education_skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `personal_info`
--
ALTER TABLE `personal_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `user_cvs`
--
ALTER TABLE `user_cvs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `education_skills`
--
ALTER TABLE `education_skills`
  ADD CONSTRAINT `education_skills_ibfk_1` FOREIGN KEY (`cv_id`) REFERENCES `user_cvs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `education_skills_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `personal_info`
--
ALTER TABLE `personal_info`
  ADD CONSTRAINT `personal_info_ibfk_1` FOREIGN KEY (`cv_id`) REFERENCES `user_cvs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_cvs`
--
ALTER TABLE `user_cvs`
  ADD CONSTRAINT `user_cvs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
