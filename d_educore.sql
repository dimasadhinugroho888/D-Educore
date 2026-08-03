-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 03, 2026 at 04:05 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `d_educore`
--

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `posted_by` bigint UNSIGNED NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `target_audience` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all' COMMENT 'all/students/instructors/specific_class',
  `class_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `posted_by`, `file_path`, `file_name`, `target_audience`, `class_group`, `created_at`, `updated_at`) VALUES
(1, 'Welcome to D-EduCore!', 'All students are encouraged to check their class schedules and submit enrollment applications through the portal. For questions, please visit the registrar\'s office.', 1, NULL, NULL, 'all', NULL, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 'Prelim Exam Schedule', 'The preliminary exams will begin next week. Please review your schedule and prepare accordingly. Bring your student IDs.', 3, NULL, NULL, 'all', 'BSIT-1A', '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `assessments`
--

CREATE TABLE `assessments` (
  `id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `instructor_id` bigint UNSIGNED DEFAULT NULL,
  `schedule_id` bigint UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_number` int UNSIGNED DEFAULT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'quiz' COMMENT 'quiz/exam/assignment',
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inactive' COMMENT 'draft/active/inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` bigint UNSIGNED NOT NULL,
  `schedule_id` bigint UNSIGNED NOT NULL,
  `date_marked` date NOT NULL,
  `attendance_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'closed' COMMENT 'open/closed',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance_logs`
--

CREATE TABLE `attendance_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `attendance_id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `time_in` timestamp NULL DEFAULT NULL,
  `time_out` timestamp NULL DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'present' COMMENT 'present/absent/late/excused',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `class_files`
--

CREATE TABLE `class_files` (
  `id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `lesson_id` bigint UNSIGNED DEFAULT NULL,
  `schedule_id` bigint UNSIGNED DEFAULT NULL,
  `instructor_id` bigint UNSIGNED NOT NULL,
  `lesson_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint UNSIGNED DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `uploaded_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_programs`
--

CREATE TABLE `course_programs` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. BSIT, BSCS',
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `duration_years` tinyint UNSIGNED NOT NULL DEFAULT '4',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_programs`
--

INSERT INTO `course_programs` (`id`, `code`, `name`, `description`, `duration_years`, `created_at`, `updated_at`) VALUES
(1, 'BSIT', 'Bachelor of Science in Information Technology', 'Focuses on the study of information technology including software development, networking, and database systems.', 4, '2026-08-02 20:53:57', '2026-08-02 20:53:57'),
(2, 'BSED', 'Bachelor of Secondary Education', 'Prepares students to become secondary education teachers.', 4, '2026-08-02 20:53:57', '2026-08-02 20:53:57');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `schedule_id` bigint UNSIGNED NOT NULL,
  `enrolled_by` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'pending/approved/rejected',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `enrolled_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `student_id`, `schedule_id`, `enrolled_by`, `status`, `rejection_reason`, `enrolled_at`, `approved_at`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 5, 2, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(3, 5, 3, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(4, 6, 1, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(5, 6, 2, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(6, 6, 3, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(7, 7, 1, 2, 'approved', NULL, '2026-08-02 20:53:55', '2026-08-02 20:53:55', '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `instructor_id` bigint UNSIGNED NOT NULL,
  `schedule_id` bigint UNSIGNED DEFAULT NULL,
  `exam_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `duration_minutes` int UNSIGNED NOT NULL DEFAULT '60',
  `total_questions` int UNSIGNED NOT NULL DEFAULT '0',
  `passing_score` int UNSIGNED NOT NULL DEFAULT '50' COMMENT 'percentage',
  `allow_retake` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft' COMMENT 'draft/active/inactive/archived',
  `starts_at` timestamp NULL DEFAULT NULL,
  `ends_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `subject_id`, `instructor_id`, `schedule_id`, `exam_title`, `description`, `duration_minutes`, `total_questions`, `passing_score`, `allow_retake`, `status`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 'Prelim Exam - Introduction to Computing', 'Covers lessons from the first half of the semester.', 60, 10, 50, 0, 'active', '2026-08-01 20:53:58', '2026-08-16 20:53:58', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 2, 3, 2, 'Quiz 1 - HTML & CSS Basics', 'Short quiz on HTML structure and CSS styling.', 30, 10, 50, 1, 'active', '2026-08-01 20:53:58', '2026-08-09 20:53:58', '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `exam_results`
--

CREATE TABLE `exam_results` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `exam_id` bigint UNSIGNED NOT NULL,
  `schedule_id` bigint UNSIGNED DEFAULT NULL,
  `score` int UNSIGNED NOT NULL DEFAULT '0',
  `total_questions` int UNSIGNED NOT NULL DEFAULT '0',
  `max_marks` decimal(8,2) NOT NULL DEFAULT '0.00',
  `percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'failed' COMMENT 'passed/failed',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_course_programs_table', 1),
(2, '0001_01_01_000001_create_users_table', 1),
(3, '0001_01_01_000002_create_cache_table', 1),
(4, '0001_01_01_000003_create_jobs_table', 1),
(5, '0001_01_01_000004_create_subjects_table', 1),
(6, '0001_01_01_000005_create_schedules_table', 1),
(7, '0001_01_01_000006_create_enrollments_table', 1),
(8, '0001_01_01_000007_create_exams_table', 1),
(9, '0001_01_01_000008_create_questions_table', 1),
(10, '0001_01_01_000009_create_student_answers_table', 1),
(11, '0001_01_01_000010_create_exam_results_table', 1),
(12, '0001_01_01_000011_create_assessments_table', 1),
(13, '0001_01_01_000012_create_attendance_table', 1),
(14, '0001_01_01_000013_create_attendance_logs_table', 1),
(15, '0001_01_01_000014_create_announcements_table', 1),
(16, '0001_01_01_000015_create_syllabi_table', 1),
(17, '0001_01_01_000016_create_class_files_table', 1),
(18, '2026_08_03_034850_create_settings_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint UNSIGNED NOT NULL,
  `exam_id` bigint UNSIGNED NOT NULL,
  `question_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `question_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mcq' COMMENT 'mcq/multiple_correct/true_false/essay',
  `option_a` text COLLATE utf8mb4_unicode_ci,
  `option_b` text COLLATE utf8mb4_unicode_ci,
  `option_c` text COLLATE utf8mb4_unicode_ci,
  `option_d` text COLLATE utf8mb4_unicode_ci,
  `option_e` text COLLATE utf8mb4_unicode_ci,
  `correct_answer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'option letter, true/false, or essay keyword',
  `explanation` text COLLATE utf8mb4_unicode_ci,
  `difficulty_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium' COMMENT 'easy/medium/hard',
  `marks` int UNSIGNED NOT NULL DEFAULT '1',
  `order` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `exam_id`, `question_text`, `question_type`, `option_a`, `option_b`, `option_c`, `option_d`, `option_e`, `correct_answer`, `explanation`, `difficulty_level`, `marks`, `order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Which of the following is considered the \"brain\" of the computer?', 'mcq', 'RAM', 'CPU', 'Hard Drive', 'Monitor', NULL, 'B', NULL, 'medium', 5, 1, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 1, 'The binary number system uses only which two digits?', 'mcq', '1 and 2', '0 and 1', 'A and B', 'On and Off', NULL, 'B', NULL, 'medium', 5, 2, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(3, 1, 'RAM stands for Random Access Memory.', 'true_false', 'True', 'False', NULL, NULL, NULL, 'A', NULL, 'medium', 5, 3, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(4, 1, 'An operating system is application software.', 'true_false', 'True', 'False', NULL, NULL, NULL, 'B', NULL, 'medium', 5, 4, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(5, 1, 'Which of the following are examples of input devices? (Select all that apply)', 'multiple_correct', 'Keyboard', 'Mouse', 'Monitor', 'Printer', NULL, 'AB', NULL, 'medium', 5, 5, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(6, 2, '1. Which of the following is considered the \"brain\" of the computer?', 'mcq', 'RAM', 'CPU', 'Hard Drive', 'Monitor', NULL, 'B', NULL, 'medium', 5, 1, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(7, 2, '2. The binary number system uses only which two digits?', 'mcq', '1 and 2', '0 and 1', 'A and B', 'On and Off', NULL, 'B', NULL, 'medium', 5, 2, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(8, 2, '3. RAM stands for Random Access Memory.', 'true_false', 'True', 'False', NULL, NULL, NULL, 'A', NULL, 'medium', 5, 3, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(9, 2, '4. An operating system is application software.', 'true_false', 'True', 'False', NULL, NULL, NULL, 'B', NULL, 'medium', 5, 4, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(10, 2, '5. Which of the following are examples of input devices? (Select all that apply)', 'multiple_correct', 'Keyboard', 'Mouse', 'Monitor', 'Printer', NULL, 'AB', NULL, 'medium', 5, 5, '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `instructor_id` bigint UNSIGNED DEFAULT NULL,
  `day_of_week` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `room_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `class_group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `academic_year` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `semester` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active' COMMENT 'active/finished',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `subject_id`, `instructor_id`, `day_of_week`, `start_time`, `end_time`, `room_number`, `class_group`, `academic_year`, `semester`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'Monday', '08:00:00', '10:00:00', 'Lab 201', 'BSIT-1A', '2025-2026', '1st Semester', 'active', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 2, 3, 'Wednesday', '13:00:00', '16:00:00', 'Lab 203', 'BSIT-1A', '2025-2026', '1st Semester', 'active', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(3, 3, 4, 'Friday', '09:00:00', '12:00:00', 'Lab 205', 'BSIT-1A', '2025-2026', '1st Semester', 'active', '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general' COMMENT 'general/academic/security',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student_answers`
--

CREATE TABLE `student_answers` (
  `id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `exam_id` bigint UNSIGNED NOT NULL,
  `question_id` bigint UNSIGNED NOT NULL,
  `selected_option` text COLLATE utf8mb4_unicode_ci,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `marks_earned` decimal(5,2) NOT NULL DEFAULT '0.00',
  `answered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint UNSIGNED NOT NULL,
  `subject_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `units` tinyint UNSIGNED NOT NULL DEFAULT '3',
  `course_program_id` bigint UNSIGNED DEFAULT NULL,
  `class_file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `class_file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active' COMMENT 'active/inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_code`, `subject_title`, `description`, `units`, `course_program_id`, `class_file_path`, `class_file_name`, `status`, `created_at`, `updated_at`) VALUES
(1, 'CS101', 'Introduction to Computing', 'Foundational concepts of computing, hardware, software, and information technology.', 3, 1, NULL, NULL, 'active', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 'WEB101', 'Web Systems and Technologies', 'Client and server-side web development concepts and technologies.', 3, 1, NULL, NULL, 'active', '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(3, 'DB101', 'Database Management Systems', 'Relational database design, SQL, and database administration.', 3, 1, NULL, NULL, 'active', '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `syllabi`
--

CREATE TABLE `syllabi` (
  `id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `schedule_id` bigint UNSIGNED DEFAULT NULL,
  `instructor_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'lesson' COMMENT 'lesson/exam/syllabus',
  `lesson_data` longtext COLLATE utf8mb4_unicode_ci COMMENT 'JSON slides',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration_minutes` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `syllabi`
--

INSERT INTO `syllabi` (`id`, `subject_id`, `schedule_id`, `instructor_id`, `title`, `content_type`, `lesson_data`, `file_path`, `file_name`, `duration_minutes`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 3, 'Introduction to Computing - Week 1', 'lesson', '[{\"title\":\"What is a Computer?\",\"content\":\"A computer is an electronic device that manipulates information, or data. It has the ability to store, retrieve, and process data.\\n\\nComputers are used to perform a wide range of tasks: from simple calculations to complex simulations and AI.\"},{\"title\":\"Hardware vs Software\",\"content\":\"Hardware refers to the physical components of a computer, such as the CPU, memory, and storage.\\n\\nSoftware is a set of instructions that tells the hardware what to do, including operating systems and applications.\"},{\"title\":\"Types of Computers\",\"content\":\"Personal computers, laptops, servers, mainframes, and supercomputers are examples of the different types of computers based on size, speed, and purpose.\"}]', NULL, NULL, 45, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(2, 2, 2, 3, 'HTML & CSS Fundamentals', 'lesson', '[{\"title\":\"HTML Structure\",\"content\":\"HTML (HyperText Markup Language) is the standard markup language for creating web pages.\\n\\nA typical HTML document consists of nested elements like <html>, <head>, and <body>.\"},{\"title\":\"CSS Basics\",\"content\":\"CSS (Cascading Style Sheets) controls the presentation of HTML elements, including colors, fonts, and layout.\"}]', NULL, NULL, 40, '2026-08-02 20:53:58', '2026-08-02 20:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'student' COMMENT 'super_admin/clerk/instructor/student',
  `school_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `class_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `course_program_id` bigint UNSIGNED DEFAULT NULL,
  `year_level` tinyint UNSIGNED DEFAULT NULL,
  `block` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active' COMMENT 'active/inactive/suspended',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `school_id`, `phone`, `address`, `avatar`, `class_group`, `course_program_id`, `year_level`, `block`, `gender`, `status`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'System Administrator', 'admin@deducore.com', '2026-08-02 20:53:55', '$2y$12$IrLnegvXQ4tN/0aWx/k4eeuqFt3aTe6IkYujb1NVj/IOJsqCw.n9K', 'super_admin', 'ADM-0001', '0917-000-0000', NULL, NULL, NULL, NULL, NULL, NULL, 'Male', 'active', NULL, NULL, '2026-08-02 20:53:56', '2026-08-02 20:53:56'),
(2, 'Registrar Clerk', 'clerk@deducore.com', '2026-08-02 20:53:55', '$2y$12$7skMQptwMfQC12eoLsO3ZOSQBLX6wUlTqSQd3WsXLqc4ddEvUqXJi', 'clerk', 'CLK-0001', '0917-000-0001', NULL, NULL, NULL, NULL, NULL, NULL, 'Female', 'active', NULL, NULL, '2026-08-02 20:53:56', '2026-08-02 20:53:56'),
(3, 'Instructor John Reyes', 'instructor@deducore.com', '2026-08-02 20:53:55', '$2y$12$qeKm7ScOH1EtpZta1XgqPeRgUyxM8cOPERzorjTtLic1ehkK03cP6', 'instructor', 'INS-0001', '0917-000-0002', NULL, NULL, NULL, NULL, NULL, NULL, 'Male', 'active', NULL, NULL, '2026-08-02 20:53:56', '2026-08-02 20:53:56'),
(4, 'Instructor Maria Santos', 'instructor2@deducore.com', '2026-08-02 20:53:55', '$2y$12$Il9443NKsR0MEUH1JKK96u8OcuGG7nvLw3YOLIIHsTCcvfxY/Cauq', 'instructor', 'INS-0002', '0917-000-0003', NULL, NULL, NULL, NULL, NULL, NULL, 'Female', 'active', NULL, NULL, '2026-08-02 20:53:57', '2026-08-02 20:53:57'),
(5, 'Student Juan Dela Cruz', 'student@deducore.com', '2026-08-02 20:53:55', '$2y$12$QA4qHJwlrZ8MvU8o2r2K6eMrPHnQFiyi4kvSIFxaoTX/L/7qtzVHq', 'student', 'STU-0001', '0917-000-0101', '123 Main St, City', NULL, 'BSIT-1A', 1, 1, 'A', 'Male', 'active', NULL, NULL, '2026-08-02 20:53:57', '2026-08-02 20:53:57'),
(6, 'Student Ana Cruz', 'student2@deducore.com', '2026-08-02 20:53:55', '$2y$12$XbnHnWdUrcMyxpE65RQTFufQ54LtA2cQiINKiyhEl1LMrHG/nMk5a', 'student', 'STU-0002', '0917-000-0102', '456 Quezon Ave, City', NULL, 'BSIT-1A', 1, 1, 'A', 'Female', 'active', NULL, NULL, '2026-08-02 20:53:58', '2026-08-02 20:53:58'),
(7, 'Student Pedro Santos', 'student3@deducore.com', '2026-08-02 20:53:55', '$2y$12$ONsZkCJwfEk/UK0q7kseI.XYG6j5D4AlAQbLH8jJv6MVnteZWtbYG', 'student', 'STU-0003', '0917-000-0103', '789 Rizal St, City', NULL, 'BSIT-1B', 1, 1, 'B', 'Male', 'active', NULL, NULL, '2026-08-02 20:53:58', '2026-08-02 20:53:58');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `announcements_posted_by_foreign` (`posted_by`);

--
-- Indexes for table `assessments`
--
ALTER TABLE `assessments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `assessments_subject_id_foreign` (`subject_id`),
  ADD KEY `assessments_instructor_id_foreign` (`instructor_id`),
  ADD KEY `assessments_schedule_id_foreign` (`schedule_id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_schedule_id_foreign` (`schedule_id`),
  ADD KEY `attendance_created_by_foreign` (`created_by`);

--
-- Indexes for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `attendance_logs_attendance_id_foreign` (`attendance_id`),
  ADD KEY `attendance_logs_student_id_foreign` (`student_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `class_files`
--
ALTER TABLE `class_files`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_files_subject_id_foreign` (`subject_id`),
  ADD KEY `class_files_lesson_id_foreign` (`lesson_id`),
  ADD KEY `class_files_schedule_id_foreign` (`schedule_id`),
  ADD KEY `class_files_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `course_programs`
--
ALTER TABLE `course_programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_programs_code_unique` (`code`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `enrollments_student_id_foreign` (`student_id`),
  ADD KEY `enrollments_schedule_id_foreign` (`schedule_id`),
  ADD KEY `enrollments_enrolled_by_foreign` (`enrolled_by`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exams_subject_id_foreign` (`subject_id`),
  ADD KEY `exams_instructor_id_foreign` (`instructor_id`),
  ADD KEY `exams_schedule_id_foreign` (`schedule_id`);

--
-- Indexes for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_results_student_id_foreign` (`student_id`),
  ADD KEY `exam_results_exam_id_foreign` (`exam_id`),
  ADD KEY `exam_results_schedule_id_foreign` (`schedule_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_exam_id_foreign` (`exam_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `schedules_subject_id_foreign` (`subject_id`),
  ADD KEY `schedules_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `student_answers`
--
ALTER TABLE `student_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_answers_student_id_foreign` (`student_id`),
  ADD KEY `student_answers_exam_id_foreign` (`exam_id`),
  ADD KEY `student_answers_question_id_foreign` (`question_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subjects_subject_code_unique` (`subject_code`),
  ADD KEY `subjects_course_program_id_foreign` (`course_program_id`);

--
-- Indexes for table `syllabi`
--
ALTER TABLE `syllabi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `syllabi_subject_id_foreign` (`subject_id`),
  ADD KEY `syllabi_schedule_id_foreign` (`schedule_id`),
  ADD KEY `syllabi_instructor_id_foreign` (`instructor_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_school_id_unique` (`school_id`),
  ADD KEY `users_course_program_id_foreign` (`course_program_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assessments`
--
ALTER TABLE `assessments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `class_files`
--
ALTER TABLE `class_files`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_programs`
--
ALTER TABLE `course_programs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `exam_results`
--
ALTER TABLE `exam_results`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_answers`
--
ALTER TABLE `student_answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `syllabi`
--
ALTER TABLE `syllabi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `announcements`
--
ALTER TABLE `announcements`
  ADD CONSTRAINT `announcements_posted_by_foreign` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `assessments`
--
ALTER TABLE `assessments`
  ADD CONSTRAINT `assessments_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `assessments_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `assessments_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `attendance_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD CONSTRAINT `attendance_logs_attendance_id_foreign` FOREIGN KEY (`attendance_id`) REFERENCES `attendance` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_logs_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_files`
--
ALTER TABLE `class_files`
  ADD CONSTRAINT `class_files_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_files_lesson_id_foreign` FOREIGN KEY (`lesson_id`) REFERENCES `syllabi` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `class_files_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `class_files_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_enrolled_by_foreign` FOREIGN KEY (`enrolled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `enrollments_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exams_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `exams_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exam_results`
--
ALTER TABLE `exam_results`
  ADD CONSTRAINT `exam_results_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_results_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `exam_results_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `schedules_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_answers`
--
ALTER TABLE `student_answers`
  ADD CONSTRAINT `student_answers_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_answers_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_answers_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_course_program_id_foreign` FOREIGN KEY (`course_program_id`) REFERENCES `course_programs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `syllabi`
--
ALTER TABLE `syllabi`
  ADD CONSTRAINT `syllabi_instructor_id_foreign` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `syllabi_schedule_id_foreign` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `syllabi_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_course_program_id_foreign` FOREIGN KEY (`course_program_id`) REFERENCES `course_programs` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
