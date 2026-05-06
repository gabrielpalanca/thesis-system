-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 21, 2026 at 06:21 AM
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
-- Database: `evaluation_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_rules`
--

CREATE TABLE `academic_rules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rule_code` varchar(50) NOT NULL,
  `rule_name` varchar(255) NOT NULL,
  `rule_type` enum('Progression','Retention','Graduation','Academic Load','Prerequisite','Grade Requirement','GPA Requirement','Curriculum Compliance') NOT NULL DEFAULT 'Progression',
  `applicable_to` varchar(100) NOT NULL DEFAULT 'All Students',
  `description` text NOT NULL,
  `condition_logic` text NOT NULL,
  `condition_type` enum('SQL','PHP','JSON') NOT NULL DEFAULT 'PHP',
  `parameters` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`parameters`)),
  `evaluation_action` enum('ALLOW_PROCEED','CONDITIONAL_PROCEED','DELAY_PROCEED','REQUIRE_SUMMER','ACADEMIC_PROBATION','BLOCK_ENROLLMENT','RECOMMEND_SHIFT','WARNING') NOT NULL DEFAULT 'ALLOW_PROCEED',
  `violation_message` text NOT NULL,
  `recommendation` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `priority` int(11) NOT NULL DEFAULT 1,
  `effective_date` date DEFAULT NULL,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_rules`
--

INSERT INTO `academic_rules` (`id`, `rule_code`, `rule_name`, `rule_type`, `applicable_to`, `description`, `condition_logic`, `condition_type`, `parameters`, `evaluation_action`, `violation_message`, `recommendation`, `is_active`, `priority`, `effective_date`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 'RULE-001-BSCS', 'Minimum Grade Requirement', 'Grade Requirement', 'BSCS', 'Student must obtain at least 75% in all enrolled subjects.', 'return $grade >= 75;', 'PHP', '\"{\\\"min_grade\\\":75}\"', 'DELAY_PROCEED', 'You have failed one or more subjects. You must retake them.', 'Retake failed subjects in the next offering.', 1, 1, NULL, NULL, '2026-03-07 02:55:02', '2026-04-07 23:41:42'),
(2, 'RULE-002', 'Maximum Failed Units per Semester', 'Progression', 'All Students', 'Student cannot proceed if they have more than 9 failed units in the current semester.', 'return $failedUnits <= 9;', 'PHP', '\"{\\\"max_failed_units\\\":9}\"', 'BLOCK_ENROLLMENT', 'You have exceeded the maximum allowed failed units (9).', 'Take summer classes to reduce failed units.', 1, 2, NULL, NULL, '2026-03-07 02:55:02', '2026-03-25 04:37:09'),
(3, 'RULE-003', 'Prerequisite Compliance', 'Prerequisite', 'All Students', 'Student must pass all prerequisite subjects before enrolling in advanced subjects.', 'return $this->checkPrerequisites($student, $subject);', 'PHP', '\"[]\"', 'BLOCK_ENROLLMENT', 'Missing prerequisite requirements for one or more subjects.', 'Complete the prerequisite subjects first.', 1, 3, NULL, NULL, '2026-03-07 02:55:02', '2026-03-25 04:37:09'),
(4, 'RULE-004', 'GPA Below 75%', 'GPA Requirement', 'All Students', 'Student with GPA below 75% is placed on probation.', 'return $numericGpa > 3.0;', 'PHP', '\"{\\\"min_gpa\\\":3}\"', 'ACADEMIC_PROBATION', 'Your cumulative GPA is below 75%.', 'Improve academic performance next semester to avoid dismissal.', 1, 4, NULL, NULL, '2026-03-07 02:55:02', '2026-03-25 04:37:09'),
(5, 'RULE-005', 'Maximum Academic Load', 'Academic Load', 'All Students', 'Regular students cannot enroll in more than 24 units per semester.', 'return $totalUnits <= 24;', 'PHP', '\"{\\\"max_units\\\":24}\"', 'WARNING', 'Your academic load exceeds the recommended limit.', 'Consider reducing your course load.', 1, 5, NULL, NULL, '2026-03-07 02:55:02', '2026-03-25 04:37:09'),
(6, 'RULE-001-BSBA HR', 'Minimum Grade Requirement (83%)', 'Grade Requirement', 'BSBA-HR', 'Student must obtain a minimum of 83% in all Enrolled Subjects.', 'return $grade >= $subject->passing_grade;', 'PHP', NULL, 'DELAY_PROCEED', 'You have failed one or more subjects. You must retake them.', 'Must Retake.', 1, 1, NULL, NULL, '2026-04-07 23:36:23', '2026-04-07 23:36:23'),
(7, 'RULE-001-BSBA MM', 'Minimum Grade Requirement (83%)', 'Grade Requirement', 'BSBA-MM', 'Student must obtain a minimum Grade Of 83%.', 'return $grade >= $subject->passing_grade;', 'PHP', NULL, 'DELAY_PROCEED', 'You have failed one or more subjects. You must retake them.', 'Must Retake When Available.', 1, 1, NULL, NULL, '2026-04-07 23:37:31', '2026-04-07 23:37:31');

-- --------------------------------------------------------

--
-- Table structure for table `academic_years`
--

CREATE TABLE `academic_years` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `school_year` varchar(20) NOT NULL,
  `semester` int(11) NOT NULL,
  `year_level` int(11) NOT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `enrollment_start` date DEFAULT NULL,
  `enrollment_end` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_years`
--

INSERT INTO `academic_years` (`id`, `school_year`, `semester`, `year_level`, `is_current`, `start_date`, `end_date`, `enrollment_start`, `enrollment_end`, `created_at`, `updated_at`) VALUES
(2, '2026-2027', 1, 1, 0, NULL, NULL, NULL, NULL, '2026-03-17 07:03:13', '2026-03-16 23:03:35'),
(4, '2027-2028', 1, 1, 0, NULL, NULL, NULL, NULL, '2026-03-25 06:33:38', '2026-03-25 06:33:38'),
(5, '2028-2029', 1, 1, 0, NULL, NULL, NULL, NULL, '2026-03-25 06:38:33', '2026-03-25 06:38:33'),
(6, '2029-2030', 1, 1, 0, NULL, NULL, NULL, NULL, '2026-03-25 06:49:35', '2026-03-25 06:49:35'),
(7, '2023-2024', 1, 1, 1, '2023-08-01', '2023-12-15', NULL, NULL, '2026-03-26 07:02:16', '2026-03-26 07:02:16');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Super Admin','Registrar','Faculty','Advisor') NOT NULL DEFAULT 'Registrar',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `role`, `is_active`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@evaluationsystem.edu', '$2y$12$Hstt1PUt2taa.h4s9zv1EeZtPB7gpGLo90DFVwNeF/jbeOrldRIDa', 'Super Admin', 1, NULL, '2026-03-07 02:55:02', '2026-03-07 02:55:02'),
(2, 'System Administrator', 'admin@shc.edu.ph', '$2y$12$lbx0boaNF4baldOQgIRmq.CiOu01DRx2JVNngUcKxXRirs.EUrNsO', 'Super Admin', 1, NULL, '2026-03-17 22:13:48', '2026-03-17 22:13:48');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `total_units_required` int(11) NOT NULL DEFAULT 180,
  `duration_years` int(11) NOT NULL DEFAULT 4,
  `curriculum_version` varchar(50) NOT NULL DEFAULT 'AY 2022-2023',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_code`, `course_name`, `total_units_required`, `duration_years`, `curriculum_version`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'BSCS', 'Bachelor of Science in Computer Science', 180, 4, 'AY 2022-2023', 1, '2026-04-07 23:34:14', '2026-04-07 23:34:14'),
(2, 'BSBA-MM', 'Bachelor of Science in Business Administration Major in Marketing Management', 155, 4, 'AY 2022-2023', 1, '2026-03-11 02:18:10', '2026-03-11 02:54:16'),
(3, 'BSBA-HR', 'Bachelor of Science in Business Administration Major in Human Resource Development Management', 165, 4, 'AY 2022-2023', 1, '2026-03-11 02:54:06', '2026-03-11 02:54:06');

-- --------------------------------------------------------

--
-- Table structure for table `curriculum_structure`
--

CREATE TABLE `curriculum_structure` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_code` varchar(20) NOT NULL,
  `year_level` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `is_core_requirement` tinyint(1) NOT NULL DEFAULT 1,
  `min_grade_required` decimal(5,2) NOT NULL DEFAULT 75.00,
  `max_attempts_allowed` int(11) NOT NULL DEFAULT 3,
  `sequence_order` int(11) DEFAULT NULL,
  `prerequisite_of` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `curriculum_structure`
--

INSERT INTO `curriculum_structure` (`id`, `course_code`, `year_level`, `semester`, `subject_code`, `is_core_requirement`, `min_grade_required`, `max_attempts_allowed`, `sequence_order`, `prerequisite_of`, `created_at`, `updated_at`) VALUES
(60, 'BSCS', 1, 1, 'RE 101', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(61, 'BSCS', 1, 1, 'CS 110', 1, 80.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(62, 'BSCS', 1, 1, 'CS 111', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(63, 'BSCS', 1, 1, 'GE 1', 1, 75.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(64, 'BSCS', 1, 1, 'PE 1', 1, 75.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(65, 'BSCS', 1, 1, 'NSTP 1', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(66, 'BSCS', 1, 2, 'RE 102', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(67, 'BSCS', 1, 2, 'CS 324', 1, 80.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(68, 'BSCS', 1, 2, 'CS 123A', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(69, 'BSCS', 1, 2, 'CS 312A', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(70, 'BSCS', 1, 2, 'PE 2', 1, 75.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(71, 'BSCS', 1, 2, 'NSTP 2', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(72, 'BSCS', 2, 1, 'RE 103', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(73, 'BSCS', 2, 1, 'GE 4', 1, 75.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(74, 'BSCS', 2, 1, 'CS 122A', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(75, 'BSCS', 2, 1, 'CS 210', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(76, 'BSCS', 2, 1, 'CS 222A', 1, 80.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(77, 'BSCS', 2, 1, 'PE 3', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(78, 'BSCS', 2, 1, 'GE 7', 1, 75.00, 3, 7, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(79, 'BSCS', 2, 2, 'RE 104', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(80, 'BSCS', 2, 2, 'CS 211A', 1, 80.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(81, 'BSCS', 2, 2, 'CS 221A', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(82, 'BSCS', 2, 2, 'CS 121A', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(83, 'BSCS', 2, 2, 'GE 10', 1, 75.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(84, 'BSCS', 2, 2, 'PE 4', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(85, 'BSCS', 2, 2, 'GE 8', 1, 75.00, 3, 7, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(86, 'BSCS', 3, 1, 'RE 105', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(87, 'BSCS', 3, 1, 'CS 413A', 1, 80.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(88, 'BSCS', 3, 1, 'CS 410', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(89, 'BSCS', 3, 1, 'CS 323A', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(90, 'BSCS', 3, 1, 'CS 325', 1, 80.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(91, 'BSCS', 3, 1, 'GE 5', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(92, 'BSCS', 3, 1, 'GE 12', 1, 75.00, 3, 7, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(93, 'BSCS', 3, 2, 'RE 106', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(94, 'BSCS', 3, 2, 'Math 2', 1, 75.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(95, 'BSCS', 3, 2, 'CS 316', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(96, 'BSCS', 3, 2, 'CS 220', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(97, 'BSCS', 3, 2, 'CS 422A', 1, 80.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(98, 'BSCS', 3, 2, 'CS 420A', 1, 80.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(99, 'BSCS', 3, 2, 'CS 327', 1, 80.00, 3, 7, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(100, 'BSCS', 3, 2, 'CS 321', 1, 80.00, 3, 8, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(101, 'BSCS', 3, 3, 'PRACTicum', 1, 80.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(102, 'BSCS', 4, 1, 'RE 107', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(103, 'BSCS', 4, 1, 'GE 3', 1, 75.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(104, 'BSCS', 4, 1, 'CS 412', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(105, 'BSCS', 4, 1, 'CS 416A', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(106, 'BSCS', 4, 1, 'GE 9', 1, 75.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(107, 'BSCS', 4, 1, 'GE 2', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(108, 'BSCS', 4, 1, 'CS 417', 1, 80.00, 3, 7, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(109, 'BSCS', 4, 1, 'CS 427', 1, 80.00, 3, 8, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(110, 'BSCS', 4, 2, 'GE 6', 1, 75.00, 3, 1, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(111, 'BSCS', 4, 2, 'CS 421', 1, 80.00, 3, 2, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(112, 'BSCS', 4, 2, 'CS 426A', 1, 80.00, 3, 3, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(113, 'BSCS', 4, 2, 'CS 411A', 1, 80.00, 3, 4, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(114, 'BSCS', 4, 2, 'Fil 101 A', 1, 75.00, 3, 5, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(115, 'BSCS', 4, 2, 'GE 11', 1, 75.00, 3, 6, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(116, 'BSCS', 4, 2, 'CS 428', 1, 80.00, 3, 7, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(117, 'BSCS', 4, 2, 'CS 429', 1, 80.00, 3, 8, NULL, '2026-03-10 02:50:34', '2026-03-10 02:50:34'),
(118, 'BSBA-MM', 1, 1, 'RE 101', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(119, 'BSBA-MM', 1, 1, 'GE2', 1, 75.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(120, 'BSBA-MM', 1, 1, 'GE3', 1, 75.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(121, 'BSBA-MM', 1, 1, 'GE4', 1, 75.00, 3, 4, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(122, 'BSBA-MM', 1, 1, 'PE 1', 1, 75.00, 3, 5, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(123, 'BSBA-MM', 1, 1, 'NSTP 1', 1, 75.00, 3, 6, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(124, 'BSBA-MM', 1, 1, 'GE5', 1, 75.00, 3, 7, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(125, 'BSBA-MM', 1, 1, 'Fil 101A', 1, 75.00, 3, 8, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(126, 'BSBA-MM', 1, 2, 'RE 102', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(127, 'BSBA-MM', 1, 2, 'GE6', 1, 75.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(128, 'BSBA-MM', 1, 2, 'GE12', 1, 75.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(129, 'BSBA-MM', 1, 2, 'GE7', 1, 75.00, 3, 4, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(130, 'BSBA-MM', 1, 2, 'GE8', 1, 75.00, 3, 5, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(131, 'BSBA-MM', 1, 2, 'PE 2', 1, 75.00, 3, 6, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(132, 'BSBA-MM', 1, 2, 'NSTP 2', 1, 75.00, 3, 7, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(133, 'BSBA-MM', 1, 2, 'GE1', 1, 75.00, 3, 8, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(134, 'BSBA-MM', 2, 1, 'RE 103', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(135, 'BSBA-MM', 2, 1, 'GE11', 1, 75.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(136, 'BSBA-MM', 2, 1, 'BA Core Course 2', 1, 80.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(137, 'BSBA-MM', 2, 1, 'BA Core Course 1', 1, 80.00, 3, 4, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(138, 'BSBA-MM', 2, 1, 'PROF3', 1, 80.00, 3, 5, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(139, 'BSBA-MM', 2, 1, 'PE 3', 1, 75.00, 3, 6, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(140, 'BSBA-MM', 2, 1, 'Elect 1', 1, 80.00, 3, 7, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(141, 'BSBA-MM', 2, 2, 'RE 104', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(142, 'BSBA-MM', 2, 2, 'GE10', 1, 75.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(143, 'BSBA-MM', 2, 2, 'BA Core Course 4', 1, 80.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(144, 'BSBA-MM', 2, 2, 'Elect 2', 1, 80.00, 3, 4, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(145, 'BSBA-MM', 2, 2, 'PROF 6', 1, 80.00, 3, 5, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(146, 'BSBA-MM', 2, 2, 'PE 4', 1, 75.00, 3, 6, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(147, 'BSBA-MM', 2, 2, 'GE9', 1, 75.00, 3, 7, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(148, 'BSBA-MM', 3, 1, 'RE 105', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(149, 'BSBA-MM', 3, 1, 'BA Core Course 3', 1, 80.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(150, 'BSBA-MM', 3, 1, 'BA Core Course 5', 1, 80.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(151, 'BSBA-MM', 3, 1, 'BA Core Course 6', 1, 80.00, 3, 4, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(152, 'BSBA-MM', 3, 1, 'PROF 8', 1, 80.00, 3, 5, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(153, 'BSBA-MM', 3, 1, 'CBMEC1', 1, 80.00, 3, 6, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(154, 'BSBA-MM', 3, 1, 'AC101', 1, 80.00, 3, 7, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(155, 'BSBA-MM', 3, 1, 'BA Core Course 7', 1, 80.00, 3, 8, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(156, 'BSBA-MM', 3, 2, 'RE 106', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(157, 'BSBA-MM', 3, 2, 'CBMEC 2', 1, 80.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(158, 'BSBA-MM', 3, 2, 'Prof. 7', 1, 80.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(159, 'BSBA-MM', 3, 2, 'PROF5', 1, 80.00, 3, 4, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(160, 'BSBA-MM', 3, 2, 'PROF1', 1, 80.00, 3, 5, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(161, 'BSBA-MM', 3, 2, 'Elect 3', 1, 80.00, 3, 6, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(162, 'BSBA-MM', 3, 2, 'BA Core Course 8', 1, 80.00, 3, 7, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(163, 'BSBA-MM', 3, 2, 'PROF4', 1, 80.00, 3, 8, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(164, 'BSBA-MM', 3, 3, 'OJT', 1, 80.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(165, 'BSBA-MM', 4, 1, 'RE 107', 1, 75.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(166, 'BSBA-MM', 4, 1, 'PROF 9', 1, 80.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(167, 'BSBA-MM', 4, 1, 'PROF2', 1, 80.00, 3, 3, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(168, 'BSBA-MM', 4, 2, 'PROF10', 1, 80.00, 3, 1, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(169, 'BSBA-MM', 4, 2, 'Elect 4', 1, 80.00, 3, 2, NULL, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(271, 'BSBA-HR', 1, 1, 'RE 101', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(272, 'BSBA-HR', 1, 1, 'GE 2', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(273, 'BSBA-HR', 1, 1, 'GE 3', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(274, 'BSBA-HR', 1, 1, 'GE 4', 1, 83.00, 3, 4, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(275, 'BSBA-HR', 1, 1, 'PE 1', 1, 83.00, 3, 5, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(276, 'BSBA-HR', 1, 1, 'NSTP 1', 1, 83.00, 3, 6, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(277, 'BSBA-HR', 1, 1, 'GE 5', 1, 83.00, 3, 7, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(278, 'BSBA-HR', 1, 1, 'Fili 101A', 1, 83.00, 3, 8, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(279, 'BSBA-HR', 1, 2, 'Eng 2', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(280, 'BSBA-HR', 1, 2, 'RE 102', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(281, 'BSBA-HR', 1, 2, 'GE 6', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(282, 'BSBA-HR', 1, 2, 'GE 7', 1, 83.00, 3, 4, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(283, 'BSBA-HR', 1, 2, 'GE 8', 1, 83.00, 3, 5, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(284, 'BSBA-HR', 1, 2, 'PE 2', 1, 83.00, 3, 6, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(285, 'BSBA-HR', 1, 2, 'NSTP 2', 1, 83.00, 3, 7, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(286, 'BSBA-HR', 1, 2, 'GE 1', 1, 83.00, 3, 8, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(287, 'BSBA-HR', 2, 1, 'RE 103', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(288, 'BSBA-HR', 2, 1, 'GE 11', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(289, 'BSBA-HR', 2, 1, 'BA Core Course 2', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(290, 'BSBA-HR', 2, 1, 'Elect 1', 1, 83.00, 3, 4, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(291, 'BSBA-HR', 2, 1, 'BA Core Course 5', 1, 83.00, 3, 5, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(292, 'BSBA-HR', 2, 1, 'PE 3', 1, 83.00, 3, 6, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(293, 'BSBA-HR', 2, 1, 'BA Core Course 1', 1, 83.00, 3, 7, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(294, 'BSBA-HR', 2, 2, 'RE 104', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(295, 'BSBA-HR', 2, 2, 'BA Core Coursee 4', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(296, 'BSBA-HR', 2, 2, 'PROF 1', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(297, 'BSBA-HR', 2, 2, 'PROF 3', 1, 83.00, 3, 4, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(298, 'BSBA-HR', 2, 2, 'PE 4', 1, 83.00, 3, 5, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(299, 'BSBA-HR', 2, 2, 'GE 12', 1, 83.00, 3, 6, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(300, 'BSBA-HR', 2, 2, 'GE 10', 1, 83.00, 3, 7, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(301, 'BSBA-HR', 2, 2, 'GE 9', 1, 83.00, 3, 8, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(302, 'BSBA-HR', 3, 1, 'CBMEC 1', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(303, 'BSBA-HR', 3, 1, 'RE 105', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(304, 'BSBA-HR', 3, 1, 'BA Core Course 4', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(305, 'BSBA-HR', 3, 1, 'BA Core Course 6', 1, 83.00, 3, 4, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(306, 'BSBA-HR', 3, 1, 'PROF 4', 1, 83.00, 3, 5, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(307, 'BSBA-HR', 3, 1, 'AC 101', 1, 83.00, 3, 6, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(308, 'BSBA-HR', 3, 1, 'Elect 3', 1, 83.00, 3, 7, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(309, 'BSBA-HR', 3, 1, 'BA Core Course 7', 1, 83.00, 3, 8, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(310, 'BSBA-HR', 3, 2, 'PROF6', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(311, 'BSBA-HR', 3, 2, 'RE 106', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(312, 'BSBA-HR', 3, 2, 'BA Core Course 8', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(313, 'BSBA-HR', 3, 2, 'PROF 8', 1, 83.00, 3, 4, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(314, 'BSBA-HR', 3, 2, 'Elect 2', 1, 83.00, 3, 5, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(315, 'BSBA-HR', 3, 2, 'PROF 2', 1, 83.00, 3, 6, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(316, 'BSBA-HR', 3, 2, 'Elect 4', 1, 83.00, 3, 7, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(317, 'BSBA-HR', 3, 2, 'CBMEC 2', 1, 83.00, 3, 8, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(318, 'BSBA-HR', 3, 3, 'OJT', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(319, 'BSBA-HR', 4, 1, 'RE 107', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(320, 'BSBA-HR', 4, 1, 'PROF 9', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(321, 'BSBA-HR', 4, 1, 'PROF 5', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(322, 'BSBA-HR', 4, 2, 'PROF 10', 1, 83.00, 3, 1, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(323, 'BSBA-HR', 4, 2, 'Wil 102', 1, 83.00, 3, 2, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(324, 'BSBA-HR', 4, 2, 'PROF 7', 1, 83.00, 3, 3, NULL, '2026-03-28 20:22:10', '2026-03-28 20:22:10');

-- --------------------------------------------------------

--
-- Table structure for table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `evaluation_code` varchar(50) NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `evaluated_for_school_year` varchar(20) DEFAULT NULL,
  `evaluated_for_semester` int(11) DEFAULT NULL,
  `evaluated_for_year_level` int(11) DEFAULT NULL,
  `evaluation_date` date NOT NULL,
  `evaluated_by` bigint(20) UNSIGNED DEFAULT NULL,
  `evaluation_type` enum('Automatic','Manual','Batch') NOT NULL DEFAULT 'Automatic',
  `overall_status` enum('QUALIFIED_TO_PROCEED','CONDITIONAL_PROCEED','NOT_QUALIFIED','ACADEMIC_PROBATION','FOR_DISMISSAL','FOR_GRADUATION') NOT NULL DEFAULT 'QUALIFIED_TO_PROCEED',
  `cumulative_gpa` decimal(5,2) DEFAULT NULL,
  `semester_gpa` decimal(5,2) DEFAULT NULL,
  `total_units_earned` int(11) DEFAULT NULL,
  `total_units_enrolled` int(11) DEFAULT NULL,
  `total_units_passed` int(11) DEFAULT NULL,
  `total_units_failed` int(11) DEFAULT NULL,
  `failed_subjects` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`failed_subjects`)),
  `missing_prerequisites` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`missing_prerequisites`)),
  `incomplete_subjects` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`incomplete_subjects`)),
  `at_risk_subjects` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`at_risk_subjects`)),
  `total_rules_evaluated` int(11) NOT NULL DEFAULT 0,
  `passed_rules` int(11) NOT NULL DEFAULT 0,
  `failed_rules` int(11) NOT NULL DEFAULT 0,
  `recommendation` text DEFAULT NULL,
  `next_steps` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluations`
--

INSERT INTO `evaluations` (`id`, `evaluation_code`, `student_id`, `evaluated_for_school_year`, `evaluated_for_semester`, `evaluated_for_year_level`, `evaluation_date`, `evaluated_by`, `evaluation_type`, `overall_status`, `cumulative_gpa`, `semester_gpa`, `total_units_earned`, `total_units_enrolled`, `total_units_passed`, `total_units_failed`, `failed_subjects`, `missing_prerequisites`, `incomplete_subjects`, `at_risk_subjects`, `total_rules_evaluated`, `passed_rules`, `failed_rules`, `recommendation`, `next_steps`, `remarks`, `created_at`, `updated_at`) VALUES
(174, 'EVAL-20260326-dbHCp7', 53, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'FOR_DISMISSAL', 0.00, 0.00, 0, 17, 0, 0, NULL, NULL, '\"[{\\\"subject_code\\\":\\\"CS 110\\\",\\\"subject_name\\\":\\\"Introduction to Computing\\\",\\\"deadline\\\":\\\"2027-03-26\\\",\\\"days_remaining\\\":364,\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"CS 111\\\",\\\"subject_name\\\":\\\"Computer Programming I (Fundamentals of Programming)\\\",\\\"deadline\\\":\\\"2027-03-26\\\",\\\"days_remaining\\\":364,\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE 1\\\",\\\"subject_name\\\":\\\"Understanding the Self\\\",\\\"deadline\\\":\\\"2027-03-26\\\",\\\"days_remaining\\\":364,\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"deadline\\\":\\\"2027-03-26\\\",\\\"days_remaining\\\":364,\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"deadline\\\":\\\"2027-03-26\\\",\\\"days_remaining\\\":364,\\\"units\\\":\\\"2.0\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"deadline\\\":\\\"2027-03-26\\\",\\\"days_remaining\\\":364,\\\"units\\\":\\\"3.0\\\"}]\"', NULL, 5, 4, 1, '🚨 CRITICAL: Student is at risk of ACADEMIC DISMISSAL due to GPA below 60%. Immediate intervention required. Schedule meeting with Department Chair.', NULL, NULL, '2026-03-26 03:42:32', '2026-03-26 03:42:32'),
(175, 'EVAL-20260326-xF7JcW', 54, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'QUALIFIED_TO_PROCEED', 80.00, 80.00, 3, 3, 3, 0, NULL, NULL, NULL, NULL, 5, 5, 0, '✅ Student is qualified to proceed to the next semester/year level. No academic issues detected.', NULL, NULL, '2026-03-26 04:10:43', '2026-03-26 04:10:43'),
(176, 'EVAL-20260326-TNoogt', 54, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'FOR_DISMISSAL', 80.00, 80.00, 11, 26, 11, 15, '\"[{\\\"subject_code\\\":\\\"Fil 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE2\\\",\\\"subject_name\\\":\\\"Readings in Philippine History\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE3\\\",\\\"subject_name\\\":\\\"The Contemporary World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"}]\"', NULL, NULL, NULL, 5, 2, 2, '🚨 CRITICAL: Student is at risk of ACADEMIC DISMISSAL due to Failed 15 units. Immediate intervention required. Schedule meeting with Department Chair.', NULL, NULL, '2026-03-26 05:42:07', '2026-03-26 05:42:07'),
(177, 'EVAL-20260326-ZxE8K0', 54, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'QUALIFIED_TO_PROCEED', 82.65, 82.65, 26, 26, 26, 0, NULL, NULL, NULL, NULL, 5, 4, 0, '✅ Student is qualified to proceed to the next semester/year level. No academic issues detected.', NULL, NULL, '2026-03-26 05:43:08', '2026-03-26 05:43:08'),
(178, 'EVAL-20260326-y0HPF8', 55, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'NOT_QUALIFIED', 82.36, 81.27, 14, 26, 14, 12, '\"[{\\\"subject_code\\\":\\\"Fil 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE2\\\",\\\"subject_name\\\":\\\"Readings in Philippine History\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE3\\\",\\\"subject_name\\\":\\\"The Contemporary World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"units\\\":\\\"3.0\\\"}]\"', NULL, NULL, NULL, 5, 2, 2, '❌ Student is NOT QUALIFIED to proceed due to 4 failed subject(s): Fil 101A, GE2, GE3, GE4. Academic advising strongly recommended.', NULL, NULL, '2026-03-26 05:43:43', '2026-03-26 05:43:43'),
(179, 'EVAL-20260326-qSAdjL', 55, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'QUALIFIED_TO_PROCEED', 82.65, 82.65, 26, 26, 26, 0, NULL, NULL, NULL, NULL, 5, 4, 0, '✅ Student is qualified to proceed to the next semester/year level. No academic issues detected.', NULL, NULL, '2026-03-26 05:43:59', '2026-03-26 05:43:59'),
(180, 'EVAL-20260326-BH6Ipa', 56, '2026-2027', 1, 1, '2026-03-26', 2, 'Automatic', 'QUALIFIED_TO_PROCEED', 80.00, 80.00, 17, 17, 17, 0, NULL, NULL, NULL, NULL, 5, 5, 0, '✅ Student is qualified to proceed to the next semester/year level. No academic issues detected.', NULL, NULL, '2026-03-26 05:44:56', '2026-03-26 05:44:56'),
(181, 'EVAL-20260411-XjA8ix', 54, '2026-2027', 1, 1, '2026-04-11', 2, 'Automatic', 'FOR_DISMISSAL', 82.25, 77.81, 12, 26, 12, 14, '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"2.0\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"}]\"', NULL, NULL, NULL, 7, 2, 4, '🚨 CRITICAL: Student is at risk of ACADEMIC DISMISSAL due to Failed 14 units. Immediate intervention required. Schedule meeting with Department Chair.', NULL, NULL, '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(182, 'EVAL-20260412-LmdAmK', 54, '2026-2027', 1, 1, '2026-04-12', 2, 'Automatic', 'FOR_DISMISSAL', 82.25, 77.81, 12, 26, 12, 14, '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"2.0\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"units\\\":\\\"3.0\\\"}]\"', NULL, NULL, NULL, 7, 2, 4, '🚨 CRITICAL: Student is at risk of ACADEMIC DISMISSAL due to Failed 14 units. Immediate intervention required. Schedule meeting with Department Chair.', NULL, NULL, '2026-04-12 09:37:01', '2026-04-12 09:37:02'),
(183, 'EVAL-20260412-Nx96rk', 57, '2026-2027', 1, 1, '2026-04-12', 2, 'Automatic', 'CONDITIONAL_PROCEED', 83.80, 83.43, 20, 23, 20, 3, '\"[{\\\"subject_code\\\":\\\"Fili 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"81.00\\\",\\\"units\\\":\\\"3.0\\\"}]\"', NULL, NULL, NULL, 7, 4, 3, '⚠️ Student may proceed conditionally. Must retake 1 failed subject: Fili 101A.', NULL, NULL, '2026-04-12 09:37:30', '2026-04-12 09:37:30');

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_logs`
--

CREATE TABLE `evaluation_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED DEFAULT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action_type` enum('EVALUATION_RUN','GRADE_INPUT','RULE_CREATED','RULE_UPDATED','RULE_DELETED','STUDENT_ENROLLED','STATUS_CHANGED') NOT NULL,
  `action_description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `before_state` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`before_state`)),
  `after_state` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`after_state`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `evaluation_results`
--

CREATE TABLE `evaluation_results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `evaluation_id` bigint(20) UNSIGNED NOT NULL,
  `rule_id` bigint(20) UNSIGNED NOT NULL,
  `rule_status` enum('PASSED','FAILED','WARNING','NOT_APPLICABLE') NOT NULL DEFAULT 'PASSED',
  `condition_evaluated` text DEFAULT NULL,
  `actual_value` varchar(255) DEFAULT NULL,
  `expected_value` varchar(255) DEFAULT NULL,
  `deviation` decimal(5,2) DEFAULT NULL,
  `feedback_message` text DEFAULT NULL,
  `subjects_involved` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`subjects_involved`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `evaluation_results`
--

INSERT INTO `evaluation_results` (`id`, `evaluation_id`, `rule_id`, `rule_status`, `condition_evaluated`, `actual_value`, `expected_value`, `deviation`, `feedback_message`, `subjects_involved`, `created_at`, `updated_at`) VALUES
(862, 174, 1, 'PASSED', 'return $grade >= $subject->passing_grade;', NULL, NULL, NULL, 'You have failed one or more subjects. You must retake them.', '\"[]\"', '2026-03-26 03:42:32', '2026-03-26 03:42:32'),
(863, 174, 2, 'PASSED', 'return $failedUnits <= 9;', NULL, NULL, NULL, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 03:42:32', '2026-03-26 03:42:32'),
(864, 174, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 03:42:32', '2026-03-26 03:42:32'),
(865, 174, 4, 'FAILED', 'return $numericGpa > 3.0;', '0.00', '75', 75.00, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 03:42:32', '2026-03-26 03:42:32'),
(866, 174, 5, 'PASSED', 'return $totalUnits <= 24;', NULL, NULL, NULL, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 03:42:32', '2026-03-26 03:42:32'),
(867, 175, 1, 'PASSED', 'return $grade >= $subject->passing_grade;', NULL, NULL, NULL, 'You have failed one or more subjects. You must retake them.', '\"[]\"', '2026-03-26 04:10:43', '2026-03-26 04:10:43'),
(868, 175, 2, 'PASSED', 'return $failedUnits <= 9;', NULL, NULL, NULL, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 04:10:43', '2026-03-26 04:10:43'),
(869, 175, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 04:10:43', '2026-03-26 04:10:43'),
(870, 175, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 04:10:43', '2026-03-26 04:10:43'),
(871, 175, 5, 'PASSED', 'return $totalUnits <= 24;', NULL, NULL, NULL, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 04:10:43', '2026-03-26 04:10:43'),
(872, 176, 1, 'FAILED', 'return $grade >= $subject->passing_grade;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"Fil 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE2\\\",\\\"subject_name\\\":\\\"Readings in Philippine History\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE3\\\",\\\"subject_name\\\":\\\"The Contemporary World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"}]\"', '2026-03-26 05:42:07', '2026-03-26 05:42:07'),
(873, 176, 2, 'FAILED', 'return $failedUnits <= 9;', '15', '9', 6.00, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 05:42:07', '2026-03-26 05:42:07'),
(874, 176, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 05:42:07', '2026-03-26 05:42:07'),
(875, 176, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 05:42:07', '2026-03-26 05:42:07'),
(876, 176, 5, 'WARNING', 'return $totalUnits <= 24;', '26', '24', 2.00, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 05:42:07', '2026-03-26 05:42:07'),
(877, 177, 1, 'PASSED', 'return $grade >= $subject->passing_grade;', NULL, NULL, NULL, 'You have failed one or more subjects. You must retake them.', '\"[]\"', '2026-03-26 05:43:08', '2026-03-26 05:43:08'),
(878, 177, 2, 'PASSED', 'return $failedUnits <= 9;', NULL, NULL, NULL, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 05:43:08', '2026-03-26 05:43:08'),
(879, 177, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 05:43:08', '2026-03-26 05:43:08'),
(880, 177, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 05:43:08', '2026-03-26 05:43:08'),
(881, 177, 5, 'WARNING', 'return $totalUnits <= 24;', '26', '24', 2.00, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 05:43:08', '2026-03-26 05:43:08'),
(882, 178, 1, 'FAILED', 'return $grade >= $subject->passing_grade;', '4', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"Fil 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE2\\\",\\\"subject_name\\\":\\\"Readings in Philippine History\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE3\\\",\\\"subject_name\\\":\\\"The Contemporary World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"80.00\\\",\\\"required\\\":\\\"83.00\\\"}]\"', '2026-03-26 05:43:43', '2026-03-26 05:43:43'),
(883, 178, 2, 'FAILED', 'return $failedUnits <= 9;', '12', '9', 3.00, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 05:43:43', '2026-03-26 05:43:43'),
(884, 178, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 05:43:43', '2026-03-26 05:43:43'),
(885, 178, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 05:43:43', '2026-03-26 05:43:43'),
(886, 178, 5, 'WARNING', 'return $totalUnits <= 24;', '26', '24', 2.00, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 05:43:43', '2026-03-26 05:43:43'),
(887, 179, 1, 'PASSED', 'return $grade >= $subject->passing_grade;', NULL, NULL, NULL, 'You have failed one or more subjects. You must retake them.', '\"[]\"', '2026-03-26 05:43:59', '2026-03-26 05:43:59'),
(888, 179, 2, 'PASSED', 'return $failedUnits <= 9;', NULL, NULL, NULL, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 05:43:59', '2026-03-26 05:43:59'),
(889, 179, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 05:43:59', '2026-03-26 05:43:59'),
(890, 179, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 05:43:59', '2026-03-26 05:43:59'),
(891, 179, 5, 'WARNING', 'return $totalUnits <= 24;', '26', '24', 2.00, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 05:43:59', '2026-03-26 05:43:59'),
(892, 180, 1, 'PASSED', 'return $grade >= $subject->passing_grade;', NULL, NULL, NULL, 'You have failed one or more subjects. You must retake them.', '\"[]\"', '2026-03-26 05:44:56', '2026-03-26 05:44:56'),
(893, 180, 2, 'PASSED', 'return $failedUnits <= 9;', NULL, NULL, NULL, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-03-26 05:44:56', '2026-03-26 05:44:56'),
(894, 180, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-03-26 05:44:56', '2026-03-26 05:44:56'),
(895, 180, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-03-26 05:44:56', '2026-03-26 05:44:56'),
(896, 180, 5, 'PASSED', 'return $totalUnits <= 24;', NULL, NULL, NULL, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-03-26 05:44:56', '2026-03-26 05:44:56'),
(897, 181, 1, 'FAILED', 'return $grade >= 75;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"}]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(898, 181, 6, 'FAILED', 'return $grade >= $subject->passing_grade;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"}]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(899, 181, 7, 'FAILED', 'return $grade >= $subject->passing_grade;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"}]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(900, 181, 2, 'FAILED', 'return $failedUnits <= 9;', '14', '9', 5.00, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(901, 181, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(902, 181, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(903, 181, 5, 'WARNING', 'return $totalUnits <= 24;', '26', '24', 2.00, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-04-11 03:19:17', '2026-04-11 03:19:17'),
(904, 182, 1, 'FAILED', 'return $grade >= 75;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"}]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(905, 182, 6, 'FAILED', 'return $grade >= $subject->passing_grade;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"}]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(906, 182, 7, 'FAILED', 'return $grade >= $subject->passing_grade;', '5', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"GE4\\\",\\\"subject_name\\\":\\\"Mathematics in the Modern World\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"GE5\\\",\\\"subject_name\\\":\\\"Purposive Communication\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"83.00\\\"},{\\\"subject_code\\\":\\\"NSTP 1\\\",\\\"subject_name\\\":\\\"Civic Welfare Training Service I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"PE 1\\\",\\\"subject_name\\\":\\\"Physical Activities Toward Health and Fitness I\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"},{\\\"subject_code\\\":\\\"RE 101\\\",\\\"subject_name\\\":\\\"Salvation History\\\",\\\"grade\\\":\\\"74.00\\\",\\\"required\\\":\\\"75.00\\\"}]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(907, 182, 2, 'FAILED', 'return $failedUnits <= 9;', '14', '9', 5.00, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(908, 182, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(909, 182, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(910, 182, 5, 'WARNING', 'return $totalUnits <= 24;', '26', '24', 2.00, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-04-12 09:37:01', '2026-04-12 09:37:01'),
(911, 183, 1, 'FAILED', 'return $grade >= 75;', '1', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"Fili 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"81.00\\\",\\\"required\\\":\\\"83.00\\\"}]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30'),
(912, 183, 6, 'FAILED', 'return $grade >= $subject->passing_grade;', '1', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"Fili 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"81.00\\\",\\\"required\\\":\\\"83.00\\\"}]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30'),
(913, 183, 7, 'FAILED', 'return $grade >= $subject->passing_grade;', '1', '0', NULL, 'You have failed one or more subjects. You must retake them.', '\"[{\\\"subject_code\\\":\\\"Fili 101A\\\",\\\"subject_name\\\":\\\"Filipino sa iba\'t ibang Disiplina\\\",\\\"grade\\\":\\\"81.00\\\",\\\"required\\\":\\\"83.00\\\"}]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30'),
(914, 183, 2, 'PASSED', 'return $failedUnits <= 9;', NULL, NULL, NULL, 'You have exceeded the maximum allowed failed units (9).', '\"[]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30'),
(915, 183, 3, 'PASSED', 'return $this->checkPrerequisites($student, $subject);', NULL, NULL, NULL, 'Missing prerequisite requirements for one or more subjects.', '\"[]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30'),
(916, 183, 4, 'PASSED', 'return $numericGpa > 3.0;', NULL, NULL, NULL, 'Your cumulative GPA is below 75%.', '\"[]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30'),
(917, 183, 5, 'PASSED', 'return $totalUnits <= 24;', NULL, NULL, NULL, 'Your academic load exceeds the recommended limit.', '\"[]\"', '2026-04-12 09:37:30', '2026-04-12 09:37:30');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `numeric_grade` decimal(3,2) DEFAULT NULL,
  `final_grade` decimal(5,2) DEFAULT NULL,
  `units_earned` decimal(3,1) NOT NULL DEFAULT 0.0,
  `school_year` varchar(20) NOT NULL,
  `semester` int(11) NOT NULL,
  `year_level` int(11) NOT NULL,
  `grade_status` enum('Enrolled','Passed','Failed','Incomplete','Dropped','Withdrawn','Not Taken') NOT NULL DEFAULT 'Enrolled',
  `inc_granted_at` timestamp NULL DEFAULT NULL,
  `inc_deadline` timestamp NULL DEFAULT NULL,
  `inc_completed_at` timestamp NULL DEFAULT NULL,
  `inc_remarks` text DEFAULT NULL,
  `inc_completed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `is_retake` tinyint(1) NOT NULL DEFAULT 0,
  `original_grade_id` bigint(20) UNSIGNED DEFAULT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `grade_remarks` text DEFAULT NULL,
  `date_graded` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `graded_by` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `subject_code`, `grade`, `numeric_grade`, `final_grade`, `units_earned`, `school_year`, `semester`, `year_level`, `grade_status`, `inc_granted_at`, `inc_deadline`, `inc_completed_at`, `inc_remarks`, `inc_completed_by`, `is_retake`, `original_grade_id`, `student_id`, `grade_remarks`, `date_graded`, `created_at`, `updated_at`, `graded_by`) VALUES
(469, 'CS 110', 65.00, NULL, 65.00, 0.0, '2026-2027', 1, 1, 'Failed', '2026-03-26 03:42:30', '2027-03-26 03:42:30', '2026-03-26 03:42:45', 'Auto-completed due to student dismissal/drop', 2, 0, NULL, 53, NULL, '2026-03-26', '2026-03-26 03:42:30', '2026-03-26 03:42:45', 2),
(470, 'CS 111', 65.00, NULL, 65.00, 0.0, '2026-2027', 1, 1, 'Failed', '2026-03-26 03:42:30', '2027-03-26 03:42:30', '2026-03-26 03:42:45', 'Auto-completed due to student dismissal/drop', 2, 0, NULL, 53, NULL, '2026-03-26', '2026-03-26 03:42:30', '2026-03-26 03:42:45', 2),
(471, 'GE 1', 65.00, NULL, 65.00, 0.0, '2026-2027', 1, 1, 'Failed', '2026-03-26 03:42:30', '2027-03-26 03:42:30', '2026-03-26 03:42:45', 'Auto-completed due to student dismissal/drop', 2, 0, NULL, 53, NULL, '2026-03-26', '2026-03-26 03:42:30', '2026-03-26 03:42:45', 2),
(472, 'NSTP 1', 65.00, NULL, 65.00, 0.0, '2026-2027', 1, 1, 'Failed', '2026-03-26 03:42:30', '2027-03-26 03:42:30', '2026-03-26 03:42:45', 'Auto-completed due to student dismissal/drop', 2, 0, NULL, 53, NULL, '2026-03-26', '2026-03-26 03:42:30', '2026-03-26 03:42:45', 2),
(473, 'PE 1', 65.00, NULL, 65.00, 0.0, '2026-2027', 1, 1, 'Failed', '2026-03-26 03:42:30', '2027-03-26 03:42:30', '2026-03-26 03:42:45', 'Auto-completed due to student dismissal/drop', 2, 0, NULL, 53, NULL, '2026-03-26', '2026-03-26 03:42:30', '2026-03-26 03:42:45', 2),
(474, 'RE 101', 65.00, NULL, 65.00, 0.0, '2026-2027', 1, 1, 'Failed', '2026-03-26 03:42:30', '2027-03-26 03:42:30', '2026-03-26 03:42:45', 'Auto-completed due to student dismissal/drop', 2, 0, NULL, 53, NULL, '2026-03-26', '2026-03-26 03:42:30', '2026-03-26 03:42:45', 2),
(475, 'CS 110', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-03-26', '2026-03-26 04:08:57', '2026-03-26 04:08:57', 2),
(476, 'CS 110', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 04:08:57', '2026-03-26 04:08:57', 2),
(477, 'CS 110', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', '2026-03-26 04:09:22', '2027-03-26 04:09:22', '2026-03-26 04:09:38', 'Complied', 2, 0, NULL, 56, NULL, '2026-03-26', '2026-03-26 04:09:22', '2026-03-26 05:44:54', 2),
(478, 'Fil 101A', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(479, 'GE2', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(480, 'GE3', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(481, 'GE4', 74.00, NULL, 74.00, 0.0, '2026-2027', 1, 1, 'Failed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(482, 'GE5', 74.00, NULL, 74.00, 0.0, '2026-2027', 1, 1, 'Failed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(483, 'NSTP 1', 74.00, NULL, 74.00, 0.0, '2026-2027', 1, 1, 'Failed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(484, 'PE 1', 74.00, NULL, 74.00, 0.0, '2026-2027', 1, 1, 'Failed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(485, 'RE 101', 74.00, NULL, 74.00, 0.0, '2026-2027', 1, 1, 'Failed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 54, NULL, '2026-04-11', '2026-03-26 05:42:04', '2026-04-11 03:19:13', 2),
(486, 'Fil 101A', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(487, 'GE2', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(488, 'GE3', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(489, 'GE4', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(490, 'GE5', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(491, 'NSTP 1', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(492, 'PE 1', 83.00, NULL, 83.00, 2.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(493, 'RE 101', 83.00, NULL, 83.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 55, NULL, '2026-03-26', '2026-03-26 05:43:41', '2026-03-26 05:43:56', 2),
(494, 'CS 111', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 56, NULL, '2026-03-26', '2026-03-26 05:44:54', '2026-03-26 05:44:54', 2),
(495, 'GE 1', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 56, NULL, '2026-03-26', '2026-03-26 05:44:54', '2026-03-26 05:44:54', 2),
(496, 'NSTP 1', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 56, NULL, '2026-03-26', '2026-03-26 05:44:54', '2026-03-26 05:44:54', 2),
(497, 'PE 1', 80.00, NULL, 80.00, 2.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 56, NULL, '2026-03-26', '2026-03-26 05:44:54', '2026-03-26 05:44:54', 2),
(498, 'RE 101', 80.00, NULL, 80.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 56, NULL, '2026-03-26', '2026-03-26 05:44:54', '2026-03-26 05:44:54', 2),
(499, 'Fili 101A', 81.00, NULL, 81.00, 0.0, '2026-2027', 1, 1, 'Failed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(500, 'GE 2', 82.00, NULL, 82.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(501, 'GE 3', 88.00, NULL, 88.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(502, 'GE 4', 81.00, NULL, 81.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(503, 'GE 5', 81.00, NULL, 81.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(504, 'NSTP 1', 85.00, NULL, 85.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(505, 'PE 1', 85.00, NULL, 85.00, 2.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2),
(506, 'RE 101', 85.00, NULL, 85.00, 3.0, '2026-2027', 1, 1, 'Passed', NULL, NULL, NULL, NULL, NULL, 0, NULL, 57, NULL, '2026-04-12', '2026-04-12 09:37:27', '2026-04-12 09:37:27', 2);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_13_040334_create_courses_table', 1),
(5, '2026_02_13_040335_create_academic_years_table', 1),
(6, '2026_02_13_040335_create_admins_table', 1),
(7, '2026_02_13_040335_create_students_table', 1),
(8, '2026_02_13_040336_create_curriculum_structure_table', 1),
(9, '2026_02_13_040336_create_subjects_table', 1),
(10, '2026_02_13_040337_create_academic_rules_table', 1),
(11, '2026_02_13_040337_create_grades_table', 1),
(12, '2026_02_13_040337_create_prerequisites_table', 1),
(13, '2026_02_13_040338_create_evaluation_logs_table', 1),
(14, '2026_02_13_040338_create_evaluation_results_table', 1),
(15, '2026_02_13_040338_create_evaluations_table', 1),
(16, '2026_02_13_053754_add_foreign_keys_to_all_tables', 1),
(17, '2026_02_13_055025_dummy_for_deletion', 1),
(18, '2026_02_13_071924_modify_gpa_columns_in_evaluations', 1),
(19, '2026_02_13_072424_fix_gpa_column_size', 1),
(20, '2026_02_13_072830_fix_students_gpa_and_units_columns', 1),
(21, '2026_03_04_104611_add_academic_year_to_students_table', 1),
(22, '2026_03_05_045959_add_numeric_grade_to_grades_table', 1),
(23, '2026_03_05_060435_update_passing_grade_for_cs_subjects', 1),
(24, '2026_03_11_153523_make_email_password_nullable_in_students_table', 2),
(25, '2026_03_12_120000_fix_students_id_autoincrement', 3),
(26, '2026_03_12_130000_dedupe_and_index_subjects', 3),
(27, '2026_03_12_140000_fix_grades_id_autoincrement', 3),
(28, '2026_03_12_150000_fix_evaluations_id_autoincrement', 3),
(29, '2026_03_15_120140_create_notifications_table', 3),
(30, '2026_03_15_120929_create_custom_notifications_table', 4),
(31, '2026_03_16_030146_add_status_to_notifications_table', 5),
(32, '2026_03_19_020700_add_inc_tracking_to_grades_table', 6),
(33, '2026_03_19_142317_add_graduation_fields_to_students_table', 7),
(34, '2026_03_24_084532_modify_applicable_to_column_in_academic_rules_table', 8),
(35, '2026_03_24_150122_add_for_dismissal_to_academic_status_enum', 9);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `type`, `message`, `status`, `created_at`, `updated_at`) VALUES
(3, 2, 'profile_edit_request', '✏️ Profile Edit Request: Kyreel Pogi Talaga (0-7) wants to update their profile', 'approved', '2026-03-15 06:14:46', '2026-03-15 19:43:58'),
(4, 2, 'profile_edit_approved', '✅ Your profile edit request has been APPROVED. You can now update your profile information.', 'completed', '2026-03-15 19:43:58', '2026-03-15 19:43:58'),
(5, 2, 'profile_edit_request', '✏️ Profile Edit Request: Kyreel Pogi Talaga (0-7) wants to update their profile', 'approved', '2026-03-15 19:50:54', '2026-03-15 19:51:26'),
(6, 2, 'profile_edit_approved', '✅ Your profile edit request has been APPROVED. You can now update your profile information.', 'completed', '2026-03-15 19:51:26', '2026-03-15 19:51:26'),
(8, 2, 'request_confirmation', '✅ Your document request for 2026 - Year 2027, Semester 1 has been sent to the admin.', 'sent', '2026-03-15 20:25:21', '2026-03-15 20:25:21'),
(9, 2, 'academic_alert', '⚠️ You have failing grades in: NSTP 1. Please consult with your advisor.', 'unread', '2026-03-15 20:25:26', '2026-03-15 20:25:26'),
(10, 2, 'academic_alert', '📚 You need to retake the following subjects: NSTP 1', 'unread', '2026-03-15 20:25:26', '2026-03-15 20:25:26'),
(11, 2, 'inc_completed', 'Your INC in CS 323A has been completed. Grade: 85 (PASSED)', 'pending', '2026-03-18 19:35:13', '2026-03-18 19:35:13'),
(12, 2, 'inc_completed', '✅ Your INC in PRACTicum - On the Job Training (200 hrs) has been completed. Final Grade: 85% (PASSED)', 'unread', '2026-03-18 20:48:33', '2026-03-18 20:48:33'),
(13, 2, 'inc_completed', '✅ Your INC in CS 412 - CS Thesis I has been completed. Final Grade: 85% (PASSED)', 'unread', '2026-03-19 04:35:19', '2026-03-19 04:35:19'),
(14, 2, 'inc_completed', '✅ Your INC in CS 416A - Applications Development and Emerging Technologies has been completed. Final Grade: 85% (PASSED)', 'unread', '2026-03-19 04:58:02', '2026-03-19 04:58:02'),
(16, 2, 'request_confirmation', '✅ Your document request for 2029 - Year 2030, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 07:52:27', '2026-03-19 07:52:27'),
(18, 2, 'request_confirmation', '✅ Your document request for 2029 - Year 2030, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 07:56:24', '2026-03-19 07:56:24'),
(19, 2, 'profile_edit_request', '✏️ Profile Edit Request: John Gabriel Palanca (0-1) wants to update their profile', 'rejected', '2026-03-19 07:56:27', '2026-03-19 08:31:51'),
(21, 2, 'request_confirmation', '✅ Your document request for 2029 - Year 2030, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 08:57:36', '2026-03-19 08:57:36'),
(22, 2, 'profile_edit_request', '✏️ Profile Edit Request: John Gabriel Palanca (0-1) wants to update their profile', 'rejected', '2026-03-19 08:59:12', '2026-03-19 09:42:51'),
(23, 2, 'academic_alert', '⚠️ You have incomplete grades in: Fil 101A. Please complete these subjects.', 'unread', '2026-03-19 09:00:04', '2026-03-19 09:00:04'),
(25, 2, 'request_confirmation', '✅ Your document request for 2026 - Year 2027, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 09:01:35', '2026-03-19 09:01:35'),
(26, 2, 'inc_completed', '✅ Your INC in Fil 101A - Filipino sa iba\'t ibang Disiplina has been completed. Final Grade: 89% (PASSED)', 'unread', '2026-03-19 09:05:13', '2026-03-19 09:05:13'),
(28, 2, 'request_confirmation', '✅ Your document request for 2029 - Year 2030, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 09:16:14', '2026-03-19 09:16:14'),
(30, 2, 'request_confirmation', '✅ Your document request for 2029 - Year 2030, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 09:17:21', '2026-03-19 09:17:21'),
(32, 2, 'request_confirmation', '✅ Your document request for 2026 - Year 2027, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 09:18:52', '2026-03-19 09:18:52'),
(37, 2, 'profile_edit_request', '✏️ Profile Edit Request: Kyree Ged Villoria (0-2) wants to update their profile', 'rejected', '2026-03-19 09:38:16', '2026-03-19 09:42:49'),
(39, 2, 'request_confirmation', '✅ Your document request for 2026 - Year 2027, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 09:38:59', '2026-03-19 09:38:59'),
(41, 2, 'profile_edit_rejected', '❌ Your profile edit request has been REJECTED. Please contact the admin for more information.', 'rejected', '2026-03-19 09:42:51', '2026-03-19 09:42:51'),
(45, 2, 'request_confirmation', '✅ Your document request for 2026 - Year 2027, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 18:36:44', '2026-03-19 18:36:44'),
(47, 2, 'request_confirmation', '✅ Your document request for 2026-2027 - Year 1, Semester 2 has been sent to the admin.', 'sent', '2026-03-19 18:41:38', '2026-03-19 18:41:38'),
(49, 2, 'request_confirmation', '✅ Your document request for 2026-2027 - Year 1, Summer has been sent to the admin.', 'sent', '2026-03-19 18:44:40', '2026-03-19 18:44:40'),
(51, 2, 'request_confirmation', '✅ Your document request for 2026-2027 - Year 1, Summer has been sent to the admin.', 'sent', '2026-03-19 18:45:43', '2026-03-19 18:45:43'),
(53, 2, 'request_confirmation', '✅ Your document request for 2026-2027 - Year 1, Semester 2 has been sent to the admin.', 'sent', '2026-03-19 18:56:24', '2026-03-19 18:56:24'),
(55, 2, 'request_confirmation', '✅ Your document request for 2026-2027 - Year 1, Semester 2 has been sent to the admin.', 'sent', '2026-03-19 19:00:57', '2026-03-19 19:00:57'),
(57, 2, 'request_confirmation', '✅ Your document request for 2026-2027 - Year 1, Semester 1 has been sent to the admin.', 'sent', '2026-03-19 19:03:41', '2026-03-19 19:03:41'),
(58, 1, 'document_request', '📄 Document Request: Kyree Ged Villoria (0-2) requested documents for 2026-2027 - Year 1, Semester 2', 'pending', '2026-03-19 19:13:21', '2026-03-19 19:13:21'),
(60, 1, 'document_request', '📄 Document Request: Kyree Ged Villoria (0-2) requested documents for 2026-2027 - Year 1, Semester 1', 'pending', '2026-03-19 19:27:07', '2026-03-19 19:27:07'),
(62, 2, 'document_request', '📄 Document Request: Kyree Ged Villoria (0-2) requested documents for 2026-2027 - Year 1, Semester 1', 'pending', '2026-03-19 19:32:30', '2026-03-19 19:32:30'),
(64, 2, 'document_request', '📄 Document Request: John Gabriel Palanca (0-1) requested documents for 2029-2030 - Year 1, Summer', 'pending', '2026-03-19 19:33:55', '2026-03-19 19:33:55'),
(66, 41, 'inc_completed', '✅ Your INC in CS 110 - Introduction to Computing has been completed. Final Grade: 85% (PASSED)', 'unread', '2026-03-24 00:58:14', '2026-03-24 00:58:14'),
(67, 41, 'academic_alert', '⚠️ You have failing grades in: GE 1. Please consult with your advisor.', 'unread', '2026-03-24 01:04:49', '2026-03-24 01:04:49'),
(68, 41, 'academic_alert', '📚 You need to retake the following subjects: GE 1', 'unread', '2026-03-24 01:04:49', '2026-03-24 01:04:49'),
(69, 2, 'document_request', '📄 Document Request: John Gabriel Palanca (26-0001) requested documents for 2023-2024 - Year 1, Semester 1', 'pending', '2026-03-24 02:02:17', '2026-03-24 02:02:17'),
(71, 2, 'document_request', '📄 Document Request: John Gabriel Palanca (26-0001) requested documents for 2026-2027 - Year 1, Semester 1', 'pending', '2026-03-24 06:30:29', '2026-03-24 06:30:29'),
(76, 53, 'inc_auto_completed', '⚠️ Your INC in CS 110 has been auto-completed as FAILED because your enrollment has been dropped/dismissed.', 'unread', '2026-03-26 03:42:45', '2026-03-26 03:42:45'),
(77, 53, 'inc_auto_completed', '⚠️ Your INC in CS 111 has been auto-completed as FAILED because your enrollment has been dropped/dismissed.', 'unread', '2026-03-26 03:42:45', '2026-03-26 03:42:45'),
(78, 53, 'inc_auto_completed', '⚠️ Your INC in GE 1 has been auto-completed as FAILED because your enrollment has been dropped/dismissed.', 'unread', '2026-03-26 03:42:45', '2026-03-26 03:42:45'),
(79, 53, 'inc_auto_completed', '⚠️ Your INC in NSTP 1 has been auto-completed as FAILED because your enrollment has been dropped/dismissed.', 'unread', '2026-03-26 03:42:45', '2026-03-26 03:42:45'),
(80, 53, 'inc_auto_completed', '⚠️ Your INC in PE 1 has been auto-completed as FAILED because your enrollment has been dropped/dismissed.', 'unread', '2026-03-26 03:42:45', '2026-03-26 03:42:45'),
(81, 53, 'inc_auto_completed', '⚠️ Your INC in RE 101 has been auto-completed as FAILED because your enrollment has been dropped/dismissed.', 'unread', '2026-03-26 03:42:45', '2026-03-26 03:42:45'),
(82, 53, 'academic_alert', '⚠️ You have failing grades in: CS 110, CS 111, GE 1, NSTP 1, PE 1, RE 101. Please consult with your advisor.', 'unread', '2026-03-26 03:45:04', '2026-03-26 03:45:04'),
(83, 53, 'academic_alert', '📚 You need to retake the following subjects: CS 110, CS 111, GE 1, NSTP 1, PE 1, RE 101', 'unread', '2026-03-26 03:45:04', '2026-03-26 03:45:04'),
(84, 56, 'inc_completed', '✅ Your INC in CS 110 - Introduction to Computing has been completed. Final Grade: 80% (PASSED)', 'unread', '2026-03-26 04:09:38', '2026-03-26 04:09:38');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('palanca@shc.edu.ph', '$2y$12$cdsxFpLVRCbFCXz2EIlCh.f.dtCXXfBQefWhlOHIlioV9Kr1cTtlm', '2026-03-18 05:37:41');

-- --------------------------------------------------------

--
-- Table structure for table `prerequisites`
--

CREATE TABLE `prerequisites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `prerequisite_code` varchar(20) NOT NULL,
  `prerequisite_type` enum('Strict Prerequisite','Corequisite','Recommended Prerequisite','Admission Requirement') NOT NULL DEFAULT 'Strict Prerequisite',
  `minimum_grade` decimal(5,2) NOT NULL DEFAULT 75.00,
  `is_strict` tinyint(1) NOT NULL DEFAULT 1,
  `relationship_notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prerequisites`
--

INSERT INTO `prerequisites` (`id`, `subject_code`, `prerequisite_code`, `prerequisite_type`, `minimum_grade`, `is_strict`, `relationship_notes`, `created_at`, `updated_at`) VALUES
(29, 'CS 324', 'CS 110', 'Strict Prerequisite', 80.00, 1, 'Must pass Introduction to Computing before Discrete Structures', '2026-03-26 13:01:14', '2026-03-26 13:01:14'),
(30, 'CS 324', 'CS 111', 'Strict Prerequisite', 80.00, 1, 'Must pass Computer Programming I before Discrete Structures', '2026-03-26 13:01:14', '2026-03-26 13:01:14'),
(31, 'CS 123A', 'CS 110', 'Strict Prerequisite', 80.00, 1, 'Must pass Introduction to Computing before Intermediate Programming', '2026-03-26 13:01:14', '2026-03-26 13:01:14'),
(32, 'CS 123A', 'CS 111', 'Strict Prerequisite', 75.00, 1, 'Must pass Computer Programming I before Intermediate Programming', '2026-03-26 13:01:14', '2026-03-26 07:02:16'),
(33, 'CS 312A', 'CS 110', 'Strict Prerequisite', 80.00, 1, 'Must pass Introduction to Computing before Systems Fundamentals', '2026-03-26 13:01:14', '2026-03-26 13:01:14'),
(34, 'CS 312A', 'CS 111', 'Strict Prerequisite', 80.00, 1, 'Must pass Computer Programming I before Systems Fundamentals', '2026-03-26 13:01:14', '2026-03-26 13:01:14'),
(38, 'CS 211A', 'CS 122A', 'Strict Prerequisite', 80.00, 1, 'Must pass Data Structures before Information Management', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(39, 'CS 211A', 'CS 210', 'Strict Prerequisite', 80.00, 1, 'Must pass Object Oriented Programming before Information Management', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(40, 'CS 211A', 'CS 222A', 'Strict Prerequisite', 80.00, 1, 'Must pass Intelligent Systems before Information Management', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(41, 'CS 221A', 'CS 122A', 'Strict Prerequisite', 80.00, 1, 'Must pass Data Structures before Architecture & Organization', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(42, 'CS 221A', 'CS 210', 'Strict Prerequisite', 80.00, 1, 'Must pass Object Oriented Programming before Architecture & Organization', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(43, 'CS 221A', 'CS 222A', 'Strict Prerequisite', 80.00, 1, 'Must pass Intelligent Systems before Architecture & Organization', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(44, 'CS 121A', 'CS 122A', 'Strict Prerequisite', 80.00, 1, 'Must pass Data Structures before Graphics and Multimedia', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(45, 'CS 121A', 'CS 210', 'Strict Prerequisite', 80.00, 1, 'Must pass Object Oriented Programming before Graphics and Multimedia', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(46, 'CS 121A', 'CS 222A', 'Strict Prerequisite', 80.00, 1, 'Must pass Intelligent Systems before Graphics and Multimedia', '2026-03-26 13:01:25', '2026-03-26 13:01:25'),
(49, 'CS 316', 'CS 413A', 'Strict Prerequisite', 80.00, 1, 'Must pass Web Systems before Information Assurance', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(50, 'CS 316', 'CS 410', 'Strict Prerequisite', 80.00, 1, 'Must pass Automata Theory before Information Assurance', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(51, 'CS 316', 'CS 323A', 'Strict Prerequisite', 80.00, 1, 'Must pass Human Computer Interaction before Information Assurance', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(52, 'CS 316', 'CS 325', 'Strict Prerequisite', 80.00, 1, 'Must pass Networks before Information Assurance', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(53, 'CS 220', 'CS 413A', 'Strict Prerequisite', 80.00, 1, 'Must pass Web Systems before Operating Systems', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(54, 'CS 220', 'CS 410', 'Strict Prerequisite', 80.00, 1, 'Must pass Automata Theory before Operating Systems', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(55, 'CS 220', 'CS 323A', 'Strict Prerequisite', 80.00, 1, 'Must pass Human Computer Interaction before Operating Systems', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(56, 'CS 220', 'CS 325', 'Strict Prerequisite', 80.00, 1, 'Must pass Networks before Operating Systems', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(57, 'CS 422A', 'CS 413A', 'Strict Prerequisite', 80.00, 1, 'Must pass Web Systems before Programming Languages', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(58, 'CS 422A', 'CS 410', 'Strict Prerequisite', 80.00, 1, 'Must pass Automata Theory before Programming Languages', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(59, 'CS 422A', 'CS 323A', 'Strict Prerequisite', 80.00, 1, 'Must pass Human Computer Interaction before Programming Languages', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(60, 'CS 422A', 'CS 325', 'Strict Prerequisite', 80.00, 1, 'Must pass Networks before Programming Languages', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(61, 'CS 420A', 'CS 413A', 'Strict Prerequisite', 80.00, 1, 'Must pass Web Systems before Algorithm and Complexity', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(62, 'CS 420A', 'CS 410', 'Strict Prerequisite', 80.00, 1, 'Must pass Automata Theory before Algorithm and Complexity', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(63, 'CS 420A', 'CS 323A', 'Strict Prerequisite', 80.00, 1, 'Must pass Human Computer Interaction before Algorithm and Complexity', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(64, 'CS 420A', 'CS 325', 'Strict Prerequisite', 80.00, 1, 'Must pass Networks before Algorithm and Complexity', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(65, 'CS 327', 'CS 413A', 'Strict Prerequisite', 80.00, 1, 'Must pass Web Systems before Computational Science', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(66, 'CS 327', 'CS 410', 'Strict Prerequisite', 80.00, 1, 'Must pass Automata Theory before Computational Science', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(67, 'CS 327', 'CS 323A', 'Strict Prerequisite', 80.00, 1, 'Must pass Human Computer Interaction before Computational Science', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(68, 'CS 327', 'CS 325', 'Strict Prerequisite', 80.00, 1, 'Must pass Networks before Computational Science', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(69, 'CS 321', 'CS 413A', 'Strict Prerequisite', 80.00, 1, 'Must pass Web Systems before Software Engineering', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(70, 'CS 321', 'CS 410', 'Strict Prerequisite', 80.00, 1, 'Must pass Automata Theory before Software Engineering', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(71, 'CS 321', 'CS 323A', 'Strict Prerequisite', 80.00, 1, 'Must pass Human Computer Interaction before Software Engineering', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(72, 'CS 321', 'CS 325', 'Strict Prerequisite', 80.00, 1, 'Must pass Networks before Software Engineering', '2026-03-26 13:01:45', '2026-03-26 13:01:45'),
(73, 'CS 421', 'CS 412', 'Strict Prerequisite', 75.00, 1, 'Must pass CS Thesis I before CS Thesis 2', '2026-03-26 13:01:55', '2026-03-26 07:02:16'),
(74, 'CS 429', 'CS 416A', 'Strict Prerequisite', 75.00, 1, 'Must pass App Development before Advanced App Dev 2', '2026-03-26 13:01:55', '2026-03-26 07:02:16'),
(75, 'CS 426A', 'CS 417', 'Strict Prerequisite', 80.00, 1, 'Must pass Integrative Programming before Parallel Computing', '2026-03-26 13:01:55', '2026-03-26 13:01:55'),
(76, 'CS 426A', 'CS 427', 'Strict Prerequisite', 80.00, 1, 'Must pass System Administration before Parallel Computing', '2026-03-26 13:01:55', '2026-03-26 13:01:55'),
(77, 'CS 411A', 'CS 417', 'Strict Prerequisite', 80.00, 1, 'Must pass Integrative Programming before Social Issues', '2026-03-26 13:01:55', '2026-03-26 13:01:55'),
(78, 'CS 411A', 'CS 427', 'Strict Prerequisite', 80.00, 1, 'Must pass System Administration before Social Issues', '2026-03-26 13:01:55', '2026-03-26 13:01:55'),
(79, 'CS 428', 'CS 417', 'Strict Prerequisite', 80.00, 1, 'Must pass Integrative Programming before Technopreneurship', '2026-03-26 13:01:55', '2026-03-26 13:01:55'),
(80, 'CS 428', 'CS 427', 'Strict Prerequisite', 80.00, 1, 'Must pass System Administration before Technopreneurship', '2026-03-26 13:01:55', '2026-03-26 13:01:55'),
(111, 'CBMEC1', 'AC101', 'Strict Prerequisite', 83.00, 1, 'Must pass Financial Accounting before Strategic Management', '2026-03-26 13:40:14', '2026-03-26 13:40:14'),
(163, 'CS 324', 'GE 4', 'Recommended Prerequisite', 75.00, 0, 'College Algebra recommended for Discrete Structures', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(164, 'CS 122A', 'CS 123A', 'Strict Prerequisite', 75.00, 1, 'Must pass Intermediate Programming before Data Structures', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(165, 'CS 210', 'CS 111', 'Strict Prerequisite', 75.00, 1, 'Must pass Computer Programming I before OOP', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(166, 'CS 222A', 'CS 324', 'Strict Prerequisite', 75.00, 1, 'Must pass Discrete Structures before Intelligent Systems', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(167, 'CS 211A', 'CS 110', 'Strict Prerequisite', 75.00, 1, 'Must pass Introduction to Computing before Information Management', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(168, 'CS 221A', 'CS 312A', 'Strict Prerequisite', 75.00, 1, 'Must pass Systems Fundamentals before Architecture & Organization', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(169, 'CS 121A', 'CS 111', 'Strict Prerequisite', 75.00, 1, 'Must pass Computer Programming I before Graphics & Multimedia', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(170, 'CS 413A', 'CS 210', 'Strict Prerequisite', 75.00, 1, 'Must pass OOP before Web Systems', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(171, 'CS 410', 'CS 324', 'Strict Prerequisite', 75.00, 1, 'Must pass Discrete Structures before Automata Theory', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(172, 'CS 323A', 'CS 121A', 'Strict Prerequisite', 75.00, 1, 'Must pass Graphics & Multimedia before HCI', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(173, 'CS 325', 'CS 221A', 'Strict Prerequisite', 75.00, 1, 'Must pass Architecture & Organization before Networks', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(174, 'CS 220', 'CS 312A', 'Strict Prerequisite', 75.00, 1, 'Must pass Systems Fundamentals before Operating Systems', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(175, 'CS 422A', 'CS 122A', 'Strict Prerequisite', 75.00, 1, 'Must pass Data Structures before Programming Languages', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(176, 'CS 420A', 'CS 122A', 'Strict Prerequisite', 75.00, 1, 'Must pass Data Structures before Algorithm & Complexity', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(177, 'CS 327', 'Math 2', 'Strict Prerequisite', 75.00, 1, 'Must pass Linear Algebra before Computational Science', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(178, 'CS 321', 'CS 122A', 'Strict Prerequisite', 75.00, 1, 'Must pass Data Structures before Software Engineering', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(179, 'CS 412', 'CS 321', 'Strict Prerequisite', 75.00, 1, 'Must pass Software Engineering before Thesis I', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(180, 'CS 416A', 'CS 413A', 'Strict Prerequisite', 75.00, 1, 'Must pass Web Systems before App Development', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(181, 'CS 417', 'CS 321', 'Strict Prerequisite', 75.00, 1, 'Must pass Software Engineering before Integrative Programming', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(182, 'CS 427', 'CS 220', 'Strict Prerequisite', 75.00, 1, 'Must pass Operating Systems before System Administration', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(183, 'CS 426A', 'CS 325', 'Strict Prerequisite', 75.00, 1, 'Must pass Networks before Parallel & Distributed Computing', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(184, 'CS 411A', 'CS 316', 'Strict Prerequisite', 75.00, 1, 'Must pass Information Assurance before Social Issues', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(185, 'PRACTicum', 'CS 321', 'Strict Prerequisite', 75.00, 1, 'Must pass Software Engineering before OJT', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(186, 'CS 428', 'GE 11', 'Recommended Prerequisite', 75.00, 0, 'Social Science recommended for Technopreneurship', '2026-03-26 07:02:16', '2026-03-26 07:02:16'),
(334, 'RE 102', 'RE 101', 'Strict Prerequisite', 83.00, 1, 'Must pass Salvation History before Christology', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(335, 'RE 104', 'RE 103', 'Strict Prerequisite', 83.00, 1, 'Must pass Church and Sacraments before Christian Morality', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(336, 'RE 106', 'RE 105', 'Strict Prerequisite', 83.00, 1, 'Must pass Christian Social Responsibility before Christian Pastoral Responsibility', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(337, 'PE 2', 'PE 1', 'Strict Prerequisite', 83.00, 1, 'Must pass Movement Enhancement before Fitness Exercises', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(338, 'PE 3', 'PE 2', 'Strict Prerequisite', 83.00, 1, 'Must pass Fitness Exercises before Physical Activities I', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(339, 'PE 4', 'PE 3', 'Strict Prerequisite', 83.00, 1, 'Must pass Physical Activities I before Physical Activities II', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(340, 'NSTP 2', 'NSTP 1', 'Strict Prerequisite', 83.00, 1, 'Must pass NSTP 1 before NSTP 2', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(341, 'PROF3', 'BA Core Course 5', 'Strict Prerequisite', 83.00, 1, 'Must pass Human Resource Management before Recruitment and Selection', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(342, 'PROF5', 'BA Core Course 5', 'Strict Prerequisite', 83.00, 1, 'Must pass Human Resource Management before Compensation Administration', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(343, 'PROF4', 'BA Core Course 5', 'Strict Prerequisite', 83.00, 1, 'Must pass Human Resource Management before Training and Development', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(344, 'PROF7', 'PROF4', 'Strict Prerequisite', 83.00, 1, 'Must pass Training and Development before Organizational Development', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(345, 'PROF2', 'BA Core Course 2', 'Strict Prerequisite', 83.00, 1, 'Must pass Business Law before Labor Law and Legislation', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(346, 'PROF6', 'PROF2', 'Strict Prerequisite', 83.00, 1, 'Must pass Labor Law and Legislation before Labor Relations and Negotiations', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(347, 'PROF10', 'PROF9', 'Strict Prerequisite', 83.00, 1, 'Must pass Business Analytics 1 before Business Analytics 2', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(348, 'BA Core Course 8', 'CBMEC 1', 'Strict Prerequisite', 83.00, 1, 'Must pass Strategic Management before Thesis/Feasibility Study', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(349, 'Elect 2', 'PROF1', 'Strict Prerequisite', 83.00, 1, 'Must pass Administrative & Office Management before Project Management', '2026-03-29 03:09:28', '2026-03-29 03:09:28'),
(350, 'CBMEC 2', 'CBMEC 1', 'Strict Prerequisite', 83.00, 1, 'Must pass Strategic Management before Operations Management', '2026-03-29 03:09:28', '2026-03-29 03:09:28');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('nIE1tfgqcTkDLsUhpdMz5VTg5mwElyXanpHhe3UL', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQUU4RUJSUWcySlNpUER2MkNSSkN1azBEbFBrT2hYUWw3Ulo5bllJQSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zdHVkZW50cyI7czo1OiJyb3V0ZSI7czoyMDoiYWRtaW4uc3R1ZGVudHMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUyOiJsb2dpbl9hZG1pbl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1775639296),
('oyIihRrZ7ddS2rscz3VppsgFA2QeyRsYbmbIUdsD', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMVJLSktjVFc2NnB5S0ZSYXFtNWdSMmRlbm9FRVlucU9EMWhLT1JNcCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9zdHVkZW50cy81Nz9mcm9tPXN0dWRlbnRzIjtzOjU6InJvdXRlIjtzOjE5OiJhZG1pbi5zdHVkZW50cy5zaG93Ijt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1776015450),
('PQ0LRQEJA9Rfruq66wRvnonJNr7o9NRxm4842stQ', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiMmwxWXNEdWZsOUpLRTIyd2hlZkhhV0tWZjllRGpqUTBtZTgyeUlXMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9jb3Vyc2VzLzMvZWRpdCI7czo1OiJyb3V0ZSI7czoxODoiYWRtaW4uY291cnNlcy5lZGl0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO30=', 1774759086),
('wTkz8rYGd4frFYJEOtlOg8Hh1spm5nzvL59zDct4', 55, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVTB6Vks4MnVIYmY3YzlMSDZFSlpqSThFY3FtbmJmbTdsY3FxYWFMSSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdHVkZW50L2Rhc2hib2FyZCI7czo1OiJyb3V0ZSI7czoxNzoic3R1ZGVudC5kYXNoYm9hcmQiO31zOjU0OiJsb2dpbl9zdHVkZW50XzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NTU7fQ==', 1775906600);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_no` varchar(255) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `middlename` varchar(255) DEFAULT NULL,
  `lastname` varchar(255) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSCS',
  `year_level` int(11) NOT NULL DEFAULT 1,
  `semester` int(11) NOT NULL DEFAULT 1,
  `academic_year` varchar(9) DEFAULT NULL,
  `academic_status` enum('Regular','Irregular','Probationary','Dismissed','Graduated','For Dismissal') DEFAULT 'Regular',
  `enrollment_status` enum('Enrolled','Not Enrolled','On Leave','Dropped') NOT NULL DEFAULT 'Not Enrolled',
  `is_graduating` tinyint(1) NOT NULL DEFAULT 0,
  `max_units_allowed` int(11) NOT NULL DEFAULT 20,
  `date_enrolled` date DEFAULT NULL,
  `expected_graduation` date DEFAULT NULL,
  `cumulative_gpa` decimal(5,2) DEFAULT NULL,
  `total_units_earned` decimal(5,1) NOT NULL DEFAULT 0.0,
  `total_units_enrolled` decimal(5,1) NOT NULL DEFAULT 0.0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_no`, `firstname`, `middlename`, `lastname`, `full_name`, `email`, `password`, `course_code`, `year_level`, `semester`, `academic_year`, `academic_status`, `enrollment_status`, `is_graduating`, `max_units_allowed`, `date_enrolled`, `expected_graduation`, `cumulative_gpa`, `total_units_earned`, `total_units_enrolled`, `created_at`, `updated_at`) VALUES
(53, '26-0001', 'John', 'Gabriel', 'Palanca', 'John Gabriel Palanca', 'palanca@shc.edu.ph', '$2y$12$5qaBYr7MIp0WqghNWi6YOeYmD/.5E6YI6zrRtnj0YC/t.eF1qy85u', 'BSCS', 1, 1, '2026-2027', 'Dismissed', 'Dropped', 0, 20, NULL, NULL, 0.00, 0.0, 0.0, '2026-03-26 03:42:17', '2026-03-26 03:42:45'),
(54, '26-0002', 'Ged', 'Kyreel', 'Villoria', 'Ged Kyreel Villoria', 'villoria@shc.edu.ph', '$2y$12$Z5OKY06J.KP8kJesfwmZAeYOzTeAP9uSKdF/Iuq2mbbC0S.WF48WO', 'BSBA-MM', 1, 1, '2026-2027', 'For Dismissal', 'Enrolled', 0, 20, NULL, NULL, 82.25, 12.0, 0.0, '2026-03-26 03:52:53', '2026-04-12 09:37:02'),
(55, '26-0003', 'Lady', 'Blair', 'Banching', 'Lady Blair Banching', 'banching@shc.edu.ph', '$2y$12$rypeGBnP1KmuTXLg6sIOXOl2RgEcixO.X4irj/3e6nKXapuqidTMu', 'BSBA-HR', 1, 1, '2026-2027', 'Regular', 'Enrolled', 0, 20, NULL, NULL, 82.65, 26.0, 0.0, '2026-03-26 03:53:40', '2026-03-26 05:43:59'),
(56, '26-0004', 'Almir', 'Jude', 'Lacorte', 'Almir Jude Lacorte', 'lacorte@shc.edu.ph', NULL, 'BSCS', 1, 1, '2026-2027', 'Regular', 'Enrolled', 0, 20, NULL, NULL, 80.00, 17.0, 0.0, '2026-03-26 04:00:30', '2026-03-26 05:44:56'),
(57, '22-0007', 'Rafael', 'Haelord', 'Mercado', 'Rafael Haelord Mercado', 'mercado@shc.edu.ph', '$2y$12$nzBqqKj2Udldrk.Vj0fF9ODNgfARss0xXmeriL6MDaBS5zXvWMQJC', 'BSBA-HR', 1, 1, '2026-2027', 'Irregular', 'Not Enrolled', 0, 20, NULL, NULL, 83.80, 20.0, 0.0, '2026-03-28 20:37:42', '2026-04-12 09:37:30');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subject_code` varchar(20) NOT NULL,
  `subject_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('Core','Professional','General Education','Physical Education','National Service Training Program','Religious Education','Practicum','Thesis') NOT NULL DEFAULT 'Core',
  `lecture_hours` int(11) NOT NULL DEFAULT 0,
  `laboratory_hours` int(11) NOT NULL DEFAULT 0,
  `lecture_units` decimal(3,1) NOT NULL DEFAULT 0.0,
  `laboratory_units` decimal(3,1) NOT NULL DEFAULT 0.0,
  `total_units` decimal(3,1) NOT NULL,
  `year_level` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `course_code` varchar(20) NOT NULL DEFAULT 'BSCS',
  `offering_type` enum('Regular','Summer','Both') NOT NULL DEFAULT 'Regular',
  `passing_grade` decimal(5,2) NOT NULL DEFAULT 75.00,
  `is_required` tinyint(1) NOT NULL DEFAULT 1,
  `has_prerequisite` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `subject_name`, `description`, `category`, `lecture_hours`, `laboratory_hours`, `lecture_units`, `laboratory_units`, `total_units`, `year_level`, `semester`, `course_code`, `offering_type`, `passing_grade`, `is_required`, `has_prerequisite`, `created_at`, `updated_at`) VALUES
(1, 'RE 101', 'Salvation History', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(2, 'CS 110', 'Introduction to Computing', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 1, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(3, 'CS 111', 'Computer Programming I (Fundamentals of Programming)', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 1, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(4, 'GE 1', 'Understanding the Self', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(5, 'PE 1', 'Physical Activities Toward Health and Fitness I', NULL, 'Physical Education', 0, 0, 2.0, 0.0, 2.0, 1, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(6, 'NSTP 1', 'Civic Welfare Training Service I', NULL, 'National Service Training Program', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(7, 'RE 102', 'Christology', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(8, 'CS 324', 'Discrete Structures', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(9, 'CS 123A', 'Intermediate Programming', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 1, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(10, 'CS 312A', 'Systems Fundamentals', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(11, 'PE 2', 'Physical Activities Toward Health and Fitness II', NULL, 'Physical Education', 0, 0, 2.0, 0.0, 2.0, 1, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(12, 'NSTP 2', 'Civic Welfare Training Service II', NULL, 'National Service Training Program', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(13, 'RE 103', 'Church and Sacraments', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(14, 'GE 4', 'Mathematics in the Modern World', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(15, 'CS 122A', 'Data Structures and Algorithms', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 2, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(16, 'CS 210', 'Object Oriented Programming', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 2, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(17, 'CS 222A', 'Intelligent System', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(18, 'PE 3', 'Physical Activities Toward Health and Fitness III', NULL, 'Physical Education', 0, 0, 2.0, 0.0, 2.0, 2, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(19, 'GE 7', 'Science Technology & Society', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(20, 'RE 104', 'Christian Morality', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(21, 'CS 211A', 'Information Management', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 2, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(22, 'CS 221A', 'Architecture & Organization', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(23, 'CS 121A', 'Graphics and Multimedia Systems', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 2, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(24, 'GE 10', 'Environmental Science', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(25, 'PE 4', 'Physical Activities Toward Health and Fitness IV', NULL, 'Physical Education', 0, 0, 2.0, 0.0, 2.0, 2, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(26, 'GE 8', 'General Ethics', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(27, 'RE 105', 'Christian Social Responsibility', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(28, 'CS 413A', 'Web Systems & Technologies', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 3, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(29, 'CS 410', 'Automata Theory', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(30, 'CS 323A', 'Human Computer Interaction', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(31, 'CS 325', 'Networks and Communication', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(32, 'GE 5', 'Purposive Communication', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(33, 'GE 12', 'Indigenous Creative Crafts', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(34, 'RE 106', 'Christian Pastoral Responsibility', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(35, 'Math 2', 'Linear Algebra', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(36, 'CS 316', 'Information Assurance & Security', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 3, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(37, 'CS 220', 'Operating Systems', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 3, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(38, 'CS 422A', 'Programming Languages', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(39, 'CS 420A', 'Algorithm and Complexity', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(40, 'CS 327', 'Computational Science', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(41, 'CS 321', 'Software Engineering', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(42, 'PRACTicum', 'On the Job Training (200 hrs)', NULL, 'Practicum', 0, 0, 3.0, 0.0, 3.0, 3, 3, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(43, 'RE 107', 'Pastoral Involvement and Integration (Catechetical Teaching in the Public School)', NULL, 'Religious Education', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(44, 'GE 3', 'The Contemporary World', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(45, 'CS 412', 'CS Thesis I', NULL, 'Thesis', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(46, 'CS 416A', 'Applications Development and Emerging Technologies', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 4, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(47, 'GE 9', 'Rizal\'s Life Works and Writings', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(48, 'GE 2', 'Readings in Philippine History', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(49, 'CS 417', 'Integrative Programming & Tech.', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 4, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(50, 'CS 427', 'System Administration & Maintenance', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(51, 'GE 6', 'Art Appreciation', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(52, 'CS 421', 'CS Thesis 2', NULL, 'Thesis', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(53, 'CS 426A', 'Parallel & Distributed Computing', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 4, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(54, 'CS 411A', 'Social Issues & Professional Practice', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(55, 'Fil 101 A', 'Filipino sa Komunikasyong Global', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(56, 'GE 11', 'Social Science and Philosophy (Gender and Society)', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSCS', 'Regular', 75.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(57, 'CS 428', 'Technopreneurship', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(58, 'CS 429', 'Applications Development and Emerging Technologies 2', NULL, 'Core', 0, 0, 2.0, 1.0, 3.0, 4, 2, 'BSCS', 'Regular', 80.00, 1, 0, '2026-03-07 02:55:02', '2026-04-07 23:34:14'),
(60, 'GE2', 'Readings in Philippine History', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(61, 'GE3', 'The Contemporary World', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(62, 'GE4', 'Mathematics in the Modern World', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(63, 'GE5', 'Purposive Communication', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(64, 'Fil 101A', 'Filipino sa iba\'t ibang Disiplina', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(65, 'GE6', 'Art Appreciation', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(66, 'GE12', 'Mathematics of Investment', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(67, 'GE7', 'Science, Technology & Society', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(68, 'GE8', 'General Ethics', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(69, 'GE1', 'Understanding the self', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(70, 'GE11', 'Social Science & Philosophy Gender and Society', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(71, 'BA Core Course 2', 'Business Law (Obligations & Contracts', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(72, 'BA Core Course 1', 'Basic Microeconomics', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(73, 'PROF3', 'Marketing Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(74, 'Elect 1', 'Entrepreneurial Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(75, 'GE10', 'Mathematics, Science & Technology Living in the IT Era', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(76, 'BA Core Course 4', 'Good governance & social Responsibility', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(77, 'Elect 2', 'Consumer Behavior', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(78, 'PROF 6', 'Product Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(79, 'GE9', 'Life & Works of Rizal', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(80, 'BA Core Course 3', 'Taxation (Income taxation)', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(81, 'BA Core Course 5', 'Human Resource Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(82, 'BA Core Course 6', 'International Business and Trade agreement', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(83, 'PROF 8', 'Pricing Strategy', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(84, 'CBMEC1', 'Strategic Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(85, 'AC101', 'Financial Accounting and Reporting', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(86, 'BA Core Course 7', 'Business Research', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(87, 'CBMEC 2', 'Operations Management (TQM)', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(88, 'Prof. 7', 'Retail Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(89, 'PROF5', 'Advertising', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(90, 'PROF1', 'Professional Salesmanship', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(91, 'Elect 3', 'e-Commerce & Internet Marketing', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(92, 'BA Core Course 8', 'Thesis of Feasibility Study', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(93, 'PROF4', 'Distribution Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(94, 'OJT', 'Practicum/Work Integrated Learning', NULL, 'Practicum', 0, 0, 6.0, 0.0, 6.0, 3, 3, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(95, 'PROF 9', 'Business Analytics 1', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(96, 'PROF2', 'Marketing Research', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(97, 'PROF10', 'Business Analytics 2', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(98, 'Elect 4', 'Service Marketing', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSBA-MM', 'Regular', 83.00, 1, 0, '2026-03-11 05:29:41', '2026-03-11 05:29:41'),
(770, 'Eng 2', 'Business Communication', NULL, 'General Education', 0, 0, 0.0, 0.0, 3.0, 1, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-29 03:03:22', '2026-03-29 03:03:22'),
(771, 'CBMEC 1', 'Strategic Management', NULL, 'Core', 0, 0, 0.0, 0.0, 3.0, 3, 1, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-29 03:03:22', '2026-03-29 03:03:22'),
(772, 'PROF6', 'Labor Relations and Negotiations', NULL, 'Core', 0, 0, 0.0, 0.0, 3.0, 3, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-29 03:03:22', '2026-03-29 03:03:22'),
(773, 'Wil 102', 'Business Practicum', NULL, 'Core', 0, 0, 0.0, 0.0, 3.0, 4, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-29 03:03:22', '2026-03-29 03:03:22'),
(774, 'PROF7', 'Special Topics in Human Resource Management', NULL, 'Core', 0, 0, 0.0, 0.0, 3.0, 4, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-29 03:03:22', '2026-03-29 03:03:22'),
(824, 'PROF9', 'Business Analytics 1', NULL, 'Core', 0, 0, 0.0, 0.0, 3.0, 4, 1, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-29 03:09:10', '2026-03-29 03:09:10'),
(930, 'Fili 101A', 'Filipino sa iba\'t ibang Disiplina', NULL, 'General Education', 0, 0, 3.0, 0.0, 3.0, 1, 1, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(931, 'BA Core Coursee 4', 'Good governance & Social responsibility', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(932, 'PROF 1', 'Administrative & Office Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(933, 'PROF 3', 'Recruitment and Selection', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 2, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(934, 'PROF 4', 'Training and Development', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(935, 'AC 101', 'Financial Accounting and Reporting', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 1, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(936, 'PROF 2', 'Labor Law and Legislation', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 3, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(937, 'PROF 5', 'Compensation Administration', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 1, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(938, 'PROF 10', 'Business Analytics 2', NULL, 'Core', 0, 0, 5.0, 0.0, 5.0, 4, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10'),
(939, 'PROF 7', 'Special Topics in Human Resource Management', NULL, 'Core', 0, 0, 3.0, 0.0, 3.0, 4, 2, 'BSBA-HR', 'Regular', 83.00, 1, 0, '2026-03-28 20:22:10', '2026-03-28 20:22:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_rules`
--
ALTER TABLE `academic_rules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academic_rules_rule_code_unique` (`rule_code`),
  ADD KEY `academic_rules_rule_type_applicable_to_index` (`rule_type`,`applicable_to`),
  ADD KEY `academic_rules_is_active_priority_index` (`is_active`,`priority`);

--
-- Indexes for table `academic_years`
--
ALTER TABLE `academic_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `academic_years_school_year_semester_year_level_unique` (`school_year`,`semester`,`year_level`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_course_code_unique` (`course_code`);

--
-- Indexes for table `curriculum_structure`
--
ALTER TABLE `curriculum_structure`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_curriculum_item` (`course_code`,`year_level`,`semester`,`subject_code`),
  ADD KEY `curriculum_structure_subject_code_foreign` (`subject_code`);

--
-- Indexes for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `evaluations_evaluation_code_unique` (`evaluation_code`),
  ADD KEY `eval_student_date_idx` (`student_id`,`evaluation_date`),
  ADD KEY `eval_status_idx` (`overall_status`),
  ADD KEY `eval_period_idx` (`evaluated_for_school_year`,`evaluated_for_semester`),
  ADD KEY `evaluations_evaluated_by_foreign` (`evaluated_by`);

--
-- Indexes for table `evaluation_logs`
--
ALTER TABLE `evaluation_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evaluation_logs_student_id_action_type_created_at_index` (`student_id`,`action_type`,`created_at`),
  ADD KEY `evaluation_logs_admin_id_created_at_index` (`admin_id`,`created_at`);

--
-- Indexes for table `evaluation_results`
--
ALTER TABLE `evaluation_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `eres_eval_rule_idx` (`evaluation_id`,`rule_id`),
  ADD KEY `eres_status_idx` (`rule_status`),
  ADD KEY `evaluation_results_rule_id_foreign` (`rule_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_subject_year` (`student_id`,`subject_code`,`school_year`,`semester`),
  ADD KEY `grades_original_grade_id_foreign` (`original_grade_id`),
  ADD KEY `grades_student_id_grade_status_index` (`student_id`,`grade_status`),
  ADD KEY `grades_subject_code_grade_status_index` (`subject_code`,`grade_status`),
  ADD KEY `grades_school_year_semester_year_level_index` (`school_year`,`semester`,`year_level`),
  ADD KEY `grades_graded_by_foreign` (`graded_by`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_user_id_index` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `prerequisites`
--
ALTER TABLE `prerequisites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_prerequisite` (`subject_code`,`prerequisite_code`),
  ADD KEY `prerequisites_prerequisite_code_foreign` (`prerequisite_code`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_student_no_unique` (`student_no`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD KEY `students_course_code_year_level_semester_index` (`course_code`,`year_level`,`semester`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subjects_subject_code_unique` (`subject_code`),
  ADD KEY `subjects_course_code_year_level_semester_index` (`course_code`,`year_level`,`semester`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_rules`
--
ALTER TABLE `academic_rules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `academic_years`
--
ALTER TABLE `academic_years`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `curriculum_structure`
--
ALTER TABLE `curriculum_structure`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=325;

--
-- AUTO_INCREMENT for table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `evaluation_logs`
--
ALTER TABLE `evaluation_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `evaluation_results`
--
ALTER TABLE `evaluation_results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=918;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=507;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `prerequisites`
--
ALTER TABLE `prerequisites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=351;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=940;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `curriculum_structure`
--
ALTER TABLE `curriculum_structure`
  ADD CONSTRAINT `curriculum_structure_course_code_foreign` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `curriculum_structure_subject_code_foreign` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE;

--
-- Constraints for table `evaluations`
--
ALTER TABLE `evaluations`
  ADD CONSTRAINT `evaluations_evaluated_by_foreign` FOREIGN KEY (`evaluated_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `evaluations_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `evaluation_logs`
--
ALTER TABLE `evaluation_logs`
  ADD CONSTRAINT `evaluation_logs_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `evaluation_logs_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `evaluation_results`
--
ALTER TABLE `evaluation_results`
  ADD CONSTRAINT `evaluation_results_evaluation_id_foreign` FOREIGN KEY (`evaluation_id`) REFERENCES `evaluations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluation_results_rule_id_foreign` FOREIGN KEY (`rule_id`) REFERENCES `academic_rules` (`id`);

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_graded_by_foreign` FOREIGN KEY (`graded_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `grades_original_grade_id_foreign` FOREIGN KEY (`original_grade_id`) REFERENCES `grades` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_subject_code_foreign` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`);

--
-- Constraints for table `prerequisites`
--
ALTER TABLE `prerequisites`
  ADD CONSTRAINT `prerequisites_prerequisite_code_foreign` FOREIGN KEY (`prerequisite_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE,
  ADD CONSTRAINT `prerequisites_subject_code_foreign` FOREIGN KEY (`subject_code`) REFERENCES `subjects` (`subject_code`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_course_code_foreign` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_course_code_foreign` FOREIGN KEY (`course_code`) REFERENCES `courses` (`course_code`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
