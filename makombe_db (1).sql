-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 27-Jul-2026 às 15:33
-- Versão do servidor: 10.4.32-MariaDB
-- versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `makombe_db`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `model_type` varchar(255) DEFAULT NULL,
  `model_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text NOT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `description`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-26 14:48:23', '2026-07-26 14:48:23'),
(2, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-26 14:50:00', '2026-07-26 14:50:00'),
(3, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-26 15:01:48', '2026-07-26 15:01:48'),
(4, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-26 15:02:37', '2026-07-26 15:02:37'),
(5, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-26 15:10:03', '2026-07-26 15:10:03'),
(6, 9, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-26 15:39:14', '2026-07-26 15:39:14'),
(7, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 08:08:12', '2026-07-27 08:08:12'),
(8, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 08:57:17', '2026-07-27 08:57:17'),
(9, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 08:57:43', '2026-07-27 08:57:43'),
(10, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 08:58:31', '2026-07-27 08:58:31'),
(11, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 08:59:37', '2026-07-27 08:59:37'),
(12, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 08:59:59', '2026-07-27 08:59:59'),
(13, 8, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 09:09:24', '2026-07-27 09:09:24'),
(14, 8, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 09:33:36', '2026-07-27 09:33:36'),
(15, 8, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 10:17:22', '2026-07-27 10:17:22'),
(16, 8, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 10:20:51', '2026-07-27 10:20:51'),
(17, 8, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 10:24:13', '2026-07-27 10:24:13'),
(18, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 11:36:14', '2026-07-27 11:36:14'),
(19, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:23:45', '2026-07-27 12:23:45'),
(20, 1, 'VIEW', NULL, NULL, 'Visualizou a lista de cotações', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:42:04', '2026-07-27 12:42:04'),
(21, 1, 'VIEW', 'App\\Models\\Consultation', 1, 'Visualizou os detalhes da consulta ID: 1', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:42:31', '2026-07-27 12:42:31'),
(22, 1, 'UPDATE', 'App\\Models\\Consultation', 1, 'Registou detalhes de pagamento para a consulta ID: 1', '{\"id\":1,\"patient_id\":1,\"doctor_id\":4,\"specialty_id\":1,\"is_urgent\":false,\"payment_provider\":null,\"payment_reference\":null,\"scheduled_at\":\"2026-07-25T12:26:00.000000Z\",\"type\":\"presencial\",\"status\":\"agendada\",\"rating\":null,\"review_comment\":null,\"reviewed_at\":null,\"insurance_id\":null,\"total_amount\":\"0.00\",\"insurance_coverage\":\"0.00\",\"patient_amount\":\"0.00\",\"payment_status\":\"pendente\",\"payment_method\":\"numerario\",\"payment_confirmed\":false,\"payment_confirmed_at\":null,\"payment_confirmed_by\":null,\"location\":null,\"teleconsultation_authorized\":false,\"teleconsultation_authorized_at\":null,\"teleconsultation_authorized_by\":null,\"teleconsultation_started_at\":null,\"teleconsultation_ended_at\":null,\"teleconsultation_duration_minutes\":null,\"teleconsultation_status\":\"pendente\",\"notes\":null,\"home_visit_address\":null,\"clinical_notes\":null,\"diagnosis\":null,\"prescription\":null,\"observations\":null,\"created_by\":1,\"video_call_started_at\":null,\"video_call_ended_at\":null,\"patient_notified_at\":null,\"created_at\":\"2026-07-24T10:26:40.000000Z\",\"updated_at\":\"2026-07-24T10:26:40.000000Z\",\"deleted_at\":null}', '{\"id\":1,\"patient_id\":1,\"doctor_id\":4,\"specialty_id\":1,\"is_urgent\":false,\"payment_provider\":null,\"payment_reference\":null,\"scheduled_at\":\"2026-07-27T12:42:43.000000Z\",\"type\":\"presencial\",\"status\":\"agendada\",\"rating\":null,\"review_comment\":null,\"reviewed_at\":null,\"insurance_id\":null,\"total_amount\":\"4999.99\",\"insurance_coverage\":\"0.00\",\"patient_amount\":\"0.00\",\"payment_status\":\"pendente\",\"payment_method\":\"numerario\",\"payment_confirmed\":false,\"payment_confirmed_at\":null,\"payment_confirmed_by\":null,\"location\":null,\"teleconsultation_authorized\":false,\"teleconsultation_authorized_at\":null,\"teleconsultation_authorized_by\":null,\"teleconsultation_started_at\":null,\"teleconsultation_ended_at\":null,\"teleconsultation_duration_minutes\":null,\"teleconsultation_status\":\"pendente\",\"notes\":null,\"home_visit_address\":null,\"clinical_notes\":null,\"diagnosis\":null,\"prescription\":null,\"observations\":null,\"created_by\":1,\"video_call_started_at\":null,\"video_call_ended_at\":null,\"patient_notified_at\":null,\"created_at\":\"2026-07-24T10:26:40.000000Z\",\"updated_at\":\"2026-07-27T12:42:43.000000Z\",\"deleted_at\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:42:43', '2026-07-27 12:42:43'),
(23, 1, 'VIEW', 'App\\Models\\Consultation', 1, 'Visualizou os detalhes da consulta ID: 1', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:42:43', '2026-07-27 12:42:43'),
(24, 1, 'COMPLETE', 'App\\Models\\Consultation', 1, 'Marcou a consulta ID: 1 como concluída', '{\"id\":1,\"patient_id\":1,\"doctor_id\":4,\"specialty_id\":1,\"is_urgent\":false,\"payment_provider\":null,\"payment_reference\":null,\"scheduled_at\":\"2026-07-27T12:42:43.000000Z\",\"type\":\"presencial\",\"status\":\"agendada\",\"rating\":null,\"review_comment\":null,\"reviewed_at\":null,\"insurance_id\":null,\"total_amount\":\"4999.99\",\"insurance_coverage\":\"0.00\",\"patient_amount\":\"0.00\",\"payment_status\":\"pendente\",\"payment_method\":\"numerario\",\"payment_confirmed\":false,\"payment_confirmed_at\":null,\"payment_confirmed_by\":null,\"location\":null,\"teleconsultation_authorized\":false,\"teleconsultation_authorized_at\":null,\"teleconsultation_authorized_by\":null,\"teleconsultation_started_at\":null,\"teleconsultation_ended_at\":null,\"teleconsultation_duration_minutes\":null,\"teleconsultation_status\":\"pendente\",\"notes\":null,\"home_visit_address\":null,\"clinical_notes\":null,\"diagnosis\":null,\"prescription\":null,\"observations\":null,\"created_by\":1,\"video_call_started_at\":null,\"video_call_ended_at\":null,\"patient_notified_at\":null,\"created_at\":\"2026-07-24T10:26:40.000000Z\",\"updated_at\":\"2026-07-27T12:42:43.000000Z\",\"deleted_at\":null}', '{\"id\":1,\"patient_id\":1,\"doctor_id\":4,\"specialty_id\":1,\"is_urgent\":false,\"payment_provider\":null,\"payment_reference\":null,\"scheduled_at\":\"2026-07-27T12:42:46.000000Z\",\"type\":\"presencial\",\"status\":\"concluida\",\"rating\":null,\"review_comment\":null,\"reviewed_at\":null,\"insurance_id\":null,\"total_amount\":\"4999.99\",\"insurance_coverage\":\"0.00\",\"patient_amount\":\"0.00\",\"payment_status\":\"pendente\",\"payment_method\":\"numerario\",\"payment_confirmed\":false,\"payment_confirmed_at\":null,\"payment_confirmed_by\":null,\"location\":null,\"teleconsultation_authorized\":false,\"teleconsultation_authorized_at\":null,\"teleconsultation_authorized_by\":null,\"teleconsultation_started_at\":null,\"teleconsultation_ended_at\":null,\"teleconsultation_duration_minutes\":null,\"teleconsultation_status\":\"pendente\",\"notes\":null,\"home_visit_address\":null,\"clinical_notes\":null,\"diagnosis\":null,\"prescription\":null,\"observations\":null,\"created_by\":1,\"video_call_started_at\":null,\"video_call_ended_at\":null,\"patient_notified_at\":null,\"created_at\":\"2026-07-24T10:26:40.000000Z\",\"updated_at\":\"2026-07-27T12:42:46.000000Z\",\"deleted_at\":null}', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:42:46', '2026-07-27 12:42:46'),
(25, 1, 'VIEW', 'App\\Models\\Consultation', 1, 'Visualizou os detalhes da consulta ID: 1', NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', '2026-07-27 12:42:46', '2026-07-27 12:42:46');

-- --------------------------------------------------------

--
-- Estrutura da tabela `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('makombe-consultorio-medico-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:7:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:14:\"view-dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:9:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;i:7;i:8;i:8;i:9;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:12:\"manage-users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:15:\"manage-patients\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;i:4;i:9;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:20:\"manage-consultations\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;i:4;i:7;i:5;i:8;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:16:\"manage-financial\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:12:\"view-reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:14:\"manage-content\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}}s:5:\"roles\";a:9:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"Administrador\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:7:\"Gerente\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:13:\"Proprietária\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:10:\"Financeiro\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:12:\"Contabilista\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:13:\"Recepcionista\";s:1:\"c\";s:3:\"web\";}i:6;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:6:\"Medico\";s:1:\"c\";s:3:\"web\";}i:7;a:3:{s:1:\"a\";i:8;s:1:\"b\";s:10:\"Enfermeiro\";s:1:\"c\";s:3:\"web\";}i:8;a:3:{s:1:\"a\";i:9;s:1:\"b\";s:9:\"Atendente\";s:1:\"c\";s:3:\"web\";}}}', 1785242525);

-- --------------------------------------------------------

--
-- Estrutura da tabela `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `carousel_images`
--

CREATE TABLE `carousel_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `consultations`
--

CREATE TABLE `consultations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `specialty_id` bigint(20) UNSIGNED DEFAULT NULL,
  `is_urgent` tinyint(1) NOT NULL DEFAULT 0,
  `payment_provider` varchar(255) DEFAULT NULL,
  `payment_reference` varchar(255) DEFAULT NULL,
  `scheduled_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `type` enum('presencial','teleconsulta','domicilio') NOT NULL DEFAULT 'presencial',
  `status` enum('agendada','confirmada','em_andamento','concluida','cancelada','faltou') NOT NULL DEFAULT 'agendada',
  `rating` tinyint(4) DEFAULT NULL COMMENT '1 a 5 estrelas',
  `review_comment` text DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `insurance_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `insurance_coverage` decimal(10,2) NOT NULL DEFAULT 0.00,
  `patient_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('pendente','pago','parcial','isento') NOT NULL DEFAULT 'pendente',
  `payment_method` varchar(50) NOT NULL DEFAULT 'numerario',
  `payment_confirmed` tinyint(1) NOT NULL DEFAULT 0,
  `payment_confirmed_at` timestamp NULL DEFAULT NULL,
  `payment_confirmed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `teleconsultation_authorized` tinyint(1) NOT NULL DEFAULT 0,
  `teleconsultation_authorized_at` timestamp NULL DEFAULT NULL,
  `teleconsultation_authorized_by` bigint(20) UNSIGNED DEFAULT NULL,
  `teleconsultation_started_at` timestamp NULL DEFAULT NULL,
  `teleconsultation_ended_at` timestamp NULL DEFAULT NULL,
  `teleconsultation_duration_minutes` int(11) DEFAULT NULL,
  `teleconsultation_status` varchar(255) NOT NULL DEFAULT 'pendente',
  `notes` text DEFAULT NULL,
  `home_visit_address` text DEFAULT NULL,
  `clinical_notes` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `observations` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `video_call_started_at` timestamp NULL DEFAULT NULL,
  `video_call_ended_at` timestamp NULL DEFAULT NULL,
  `patient_notified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `consultations`
--

INSERT INTO `consultations` (`id`, `patient_id`, `doctor_id`, `specialty_id`, `is_urgent`, `payment_provider`, `payment_reference`, `scheduled_at`, `type`, `status`, `rating`, `review_comment`, `reviewed_at`, `insurance_id`, `total_amount`, `insurance_coverage`, `patient_amount`, `payment_status`, `payment_method`, `payment_confirmed`, `payment_confirmed_at`, `payment_confirmed_by`, `location`, `teleconsultation_authorized`, `teleconsultation_authorized_at`, `teleconsultation_authorized_by`, `teleconsultation_started_at`, `teleconsultation_ended_at`, `teleconsultation_duration_minutes`, `teleconsultation_status`, `notes`, `home_visit_address`, `clinical_notes`, `diagnosis`, `prescription`, `observations`, `created_by`, `video_call_started_at`, `video_call_ended_at`, `patient_notified_at`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 4, 1, 0, NULL, NULL, '2026-07-27 12:42:46', 'presencial', 'concluida', NULL, NULL, NULL, NULL, 4999.99, 0.00, 0.00, 'pendente', 'numerario', 0, NULL, NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 'pendente', NULL, NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, '2026-07-24 10:26:40', '2026-07-27 12:42:46', NULL),
(2, 1, 10, 5, 1, NULL, NULL, '2026-07-26 13:48:10', 'presencial', 'concluida', NULL, NULL, NULL, NULL, 2000.00, 0.00, 0.00, 'pendente', 'numerario', 1, '2026-07-26 09:27:01', 6, NULL, 0, NULL, NULL, NULL, NULL, NULL, 'pendente', 'Dor abdominal', NULL, 'Dor lombar aguda', 'Infeccao', 'Paracetamol', NULL, 1, NULL, NULL, NULL, '2026-07-26 07:46:51', '2026-07-26 13:48:10', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `consultation_ratings`
--

CREATE TABLE `consultation_ratings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `consultation_id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL COMMENT '1 a 5 estrelas',
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `consultation_types`
--

CREATE TABLE `consultation_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(10) NOT NULL DEFAULT 'A',
  `base_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `iva_percentage` decimal(5,2) NOT NULL DEFAULT 5.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `color` varchar(20) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `consultation_types`
--

INSERT INTO `consultation_types` (`id`, `code`, `name`, `category`, `base_price`, `iva_percentage`, `is_active`, `color`, `description`, `created_at`, `updated_at`) VALUES
(1, 'CONSESP', 'Primeira Consulta - Especialidade', 'A', 2500.00, 5.00, 1, '#FFD700', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(2, 'CONSUCGL', 'Consulta de Clínica Geral', 'A', 1800.00, 5.00, 1, '#32CD32', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(3, 'CONSUR', 'Consulta Urgente', 'A', 3500.00, 5.00, 1, '#FF6347', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(4, 'CONTFT', 'Primeira Consulta - Terapia da Fala', 'A', 3000.00, 5.00, 1, '#FF1493', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(5, 'CONTFTST', 'Terapia da Fala - Sessões Terapêuticas', 'A', 2000.00, 5.00, 1, '#FF69B4', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(6, 'CONTOC', 'Primeira Consulta - Terapia Ocupacional', 'A', 3400.00, 5.00, 1, '#8A2BE2', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(7, 'CONTOCST', 'Terapia Ocupacional - Sessões Terapêuticas', 'A', 2400.00, 5.00, 1, '#EE82EE', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49'),
(8, 'CONSOCP', 'Medicina Ocupacional - Consulta', 'A', 2000.00, 5.00, 1, '#FFA500', NULL, '2026-07-26 14:45:49', '2026-07-26 14:45:49');

-- --------------------------------------------------------

--
-- Estrutura da tabela `contact_infos`
--

CREATE TABLE `contact_infos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `value` text NOT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `contact_infos`
--

INSERT INTO `contact_infos` (`id`, `type`, `label`, `value`, `order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'address', NULL, 'Av. Amílcar Cabral, 1154 R/C, Maputo 1102', 0, 1, '2026-07-25 08:13:48', '2026-07-25 08:13:48'),
(2, 'phone', NULL, '841178857', 0, 1, '2026-07-25 08:15:21', '2026-07-25 08:15:21'),
(3, 'email', NULL, 'Info@makombeconsultorio.com', 0, 1, '2026-07-25 08:16:55', '2026-07-25 08:16:55'),
(4, 'hours', 'Seg - Sex', '08:00 - 18:00', 0, 1, '2026-07-25 08:18:06', '2026-07-25 08:18:06'),
(5, 'hours', 'Sab - Dom', 'Encerrado', 0, 1, '2026-07-25 08:18:43', '2026-07-25 08:18:43');

-- --------------------------------------------------------

--
-- Estrutura da tabela `doctor_availabilities`
--

CREATE TABLE `doctor_availabilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` varchar(255) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `failed_jobs`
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
-- Estrutura da tabela `insurances`
--

CREATE TABLE `insurances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `coverage_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `logo_path` varchar(255) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `jobs`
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
-- Estrutura da tabela `job_batches`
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
-- Estrutura da tabela `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_09_061153_create_permission_tables', 1),
(5, '2026_07_09_105057_create_patients_table', 1),
(6, '2026_07_09_105102_create_insurances_table', 1),
(7, '2026_07_09_105107_create_patient_insurances_table', 1),
(8, '2026_07_09_105111_create_consultations_table', 1),
(9, '2026_07_09_105117_create_quotes_table', 1),
(10, '2026_07_09_105122_create_payments_table', 1),
(11, '2026_07_09_105128_create_patient_activity_logs_table', 1),
(12, '2026_07_09_122356_create_notifications_table', 1),
(13, '2026_07_09_123242_create_procedures_table', 1),
(14, '2026_07_09_123247_create_quote_items_table', 1),
(15, '2026_07_09_123616_add_fields_to_quotes_table', 1),
(16, '2026_07_10_064024_add_password_reset_fields_to_patients_table', 1),
(17, '2026_07_10_070424_add_first_login_to_patients_table', 1),
(18, '2026_07_10_072243_add_first_login_and_reset_fields_to_patients_table', 1),
(19, '2026_07_10_085322_create_carousel_images_table', 1),
(20, '2026_07_10_085322_create_site_settings_table', 1),
(21, '2026_07_10_085322_create_team_members_table', 1),
(22, '2026_07_10_085323_create_services_table', 1),
(23, '2026_07_10_085325_create_contact_infos_table', 1),
(24, '2026_07_14_112104_make_doctor_id_nullable_in_consultations_table', 1),
(25, '2026_07_22_073806_create_specialties_table', 1),
(26, '2026_07_22_073838_create_doctor_availabilities_table', 1),
(27, '2026_07_22_073848_add_fields_to_consultations_table', 1),
(28, '2026_07_22_073853_add_fields_to_users_table', 1),
(29, '2026_07_22_101219_add_role_to_users_table', 1),
(30, '2026_07_23_085619_add_must_change_password_to_users_table', 1),
(31, '2026_07_23_110104_add_missing_columns_to_users_table', 1),
(32, '2026_07_23_110134_create_professional_availabilities_table', 1),
(33, '2026_07_23_122824_add_clinical_and_insurance_fields_to_patients_table', 1),
(34, '2026_07_24_054939_update_users_table_for_unified_login', 2),
(35, '2026_07_24_103727_add_urgent_and_payment_to_consultations_table', 3),
(36, '2026_07_24_103729_create_consultation_ratings_table', 3),
(37, '2026_07_24_121201_add_payment_details_to_consultations_table', 4),
(38, '2026_07_26_080403_add_teleconsultation_and_payment_fields', 5),
(39, '2026_07_26_080406_create_system_settings_table', 5),
(40, '2026_07_26_084252_add_payment_and_teleconsult_fields_to_consultations_table', 6),
(41, '2026_07_26_104619_create_consultation_types_table', 7),
(42, '2026_07_26_112459_update_payment_method_column_in_consultations_table', 8),
(43, '2026_07_26_135156_add_availability_and_temporary_roles_to_users_table', 9),
(44, '2026_07_26_160321_add_is_active_to_consultation_types_table', 10),
(45, '2026_07_26_160509_create_activity_logs_table', 10),
(46, '2026_07_26_163944_rebuild_consultation_types_table', 10);

-- --------------------------------------------------------

--
-- Estrutura da tabela `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(7, 'App\\Models\\User', 3),
(7, 'App\\Models\\User', 4),
(7, 'App\\Models\\User', 7),
(7, 'App\\Models\\User', 8),
(7, 'App\\Models\\User', 9),
(7, 'App\\Models\\User', 10),
(8, 'App\\Models\\User', 5),
(9, 'App\\Models\\User', 6);

-- --------------------------------------------------------

--
-- Estrutura da tabela `notifications`
--

CREATE TABLE `notifications` (
  `id` char(36) NOT NULL,
  `type` varchar(255) NOT NULL,
  `notifiable_type` varchar(255) NOT NULL,
  `notifiable_id` bigint(20) UNSIGNED NOT NULL,
  `data` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `patients`
--

CREATE TABLE `patients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `nid` varchar(255) NOT NULL,
  `bi_number` varchar(255) DEFAULT NULL,
  `birth_date` date NOT NULL,
  `gender` enum('masculino','feminino','outro') NOT NULL,
  `blood_type` varchar(255) DEFAULT NULL,
  `phone` varchar(9) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `emergency_contact_name` varchar(255) DEFAULT NULL,
  `emergency_contact_phone` varchar(255) DEFAULT NULL,
  `emergency_contact_relation` varchar(255) DEFAULT NULL,
  `insurance_id` bigint(20) UNSIGNED DEFAULT NULL,
  `policy_number` varchar(255) DEFAULT NULL,
  `assigned_doctor_id` bigint(20) UNSIGNED DEFAULT NULL,
  `medical_history` text DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `first_login_at` timestamp NULL DEFAULT NULL,
  `password_reset_token` varchar(255) DEFAULT NULL,
  `password_reset_expires` timestamp NULL DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `photo_path` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `patients`
--

INSERT INTO `patients` (`id`, `full_name`, `nid`, `bi_number`, `birth_date`, `gender`, `blood_type`, `phone`, `email`, `address`, `emergency_contact_name`, `emergency_contact_phone`, `emergency_contact_relation`, `insurance_id`, `policy_number`, `assigned_doctor_id`, `medical_history`, `password`, `first_login_at`, `password_reset_token`, `password_reset_expires`, `email_verified_at`, `is_active`, `photo_path`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Penina Eugénio Macave', 'MAC-P-2026-00001', '123456789123A', '2000-08-07', 'feminino', 'B+', '843245670', 'peninamacave@gmail.com', 'Av. Zedequias Manganhela, Bairro Central, Nº46', 'Maria Silva', '822356897', 'Mae', NULL, NULL, NULL, NULL, '$2y$12$6GByBAyPUYe/mt1u6l28zOuN8L9yuDGbRS0ht5yfWTkrjqjfpQemO', NULL, NULL, NULL, '2026-07-24 10:25:39', 1, NULL, 1, '2026-07-24 10:25:39', '2026-07-24 10:25:39', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `patient_activity_logs`
--

CREATE TABLE `patient_activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `metadata` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`metadata`)),
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `patient_activity_logs`
--

INSERT INTO `patient_activity_logs` (`id`, `patient_id`, `user_id`, `action`, `description`, `metadata`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'consulta_agendada', 'Consulta agendada para 25/07/2026 às 14:26', '{\"consultation_id\":1,\"type\":\"presencial\"}', '127.0.0.1', '2026-07-24 10:26:40', '2026-07-24 10:26:40');

-- --------------------------------------------------------

--
-- Estrutura da tabela `patient_insurances`
--

CREATE TABLE `patient_insurances` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `insurance_id` bigint(20) UNSIGNED NOT NULL,
  `policy_number` varchar(255) DEFAULT NULL,
  `valid_from` date DEFAULT NULL,
  `valid_until` date DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `consultation_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quote_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` enum('mpesa','emola','transferencia','numerario','cheque','cartao','seguradora') NOT NULL DEFAULT 'numerario',
  `status` enum('pendente','confirmado','cancelado','estornado') NOT NULL DEFAULT 'pendente',
  `reference` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view-dashboard', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(2, 'manage-users', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(3, 'manage-patients', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(4, 'manage-consultations', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(5, 'manage-financial', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(6, 'view-reports', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(7, 'manage-content', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37');

-- --------------------------------------------------------

--
-- Estrutura da tabela `procedures`
--

CREATE TABLE `procedures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'geral',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration_minutes` int(11) NOT NULL DEFAULT 30,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `professional_availabilities`
--

CREATE TABLE `professional_availabilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` enum('monday','tuesday','wednesday','thursday','friday','saturday','sunday') NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `professional_availabilities`
--

INSERT INTO `professional_availabilities` (`id`, `user_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 7, 'monday', '14:00:00', '15:00:00', 1, '2026-07-26 07:33:53', '2026-07-26 07:33:53'),
(2, 7, 'wednesday', '14:00:00', '15:00:00', 1, '2026-07-26 07:33:53', '2026-07-26 07:33:53'),
(3, 7, 'friday', '14:00:00', '15:00:00', 1, '2026-07-26 07:33:53', '2026-07-26 07:33:53'),
(4, 8, 'tuesday', '14:30:00', '15:30:00', 1, '2026-07-26 07:37:28', '2026-07-26 07:37:28'),
(5, 9, 'friday', '15:00:00', '16:30:00', 1, '2026-07-26 07:39:56', '2026-07-26 07:39:56'),
(6, 10, 'monday', '08:00:00', '18:00:00', 1, '2026-07-26 07:44:04', '2026-07-26 07:44:04');

-- --------------------------------------------------------

--
-- Estrutura da tabela `quotes`
--

CREATE TABLE `quotes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `patient_id` bigint(20) UNSIGNED NOT NULL,
  `insurance_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'fixed',
  `final_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `valid_until` date DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `rejected_at` timestamp NULL DEFAULT NULL,
  `status` enum('rascunho','enviada','aprovada','recusada','paga') NOT NULL DEFAULT 'rascunho',
  `notes` text DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `quote_items`
--

CREATE TABLE `quote_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quote_id` bigint(20) UNSIGNED NOT NULL,
  `procedure_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(2, 'Gerente', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(3, 'Proprietária', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(4, 'Financeiro', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(5, 'Contabilista', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(6, 'Recepcionista', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(7, 'Medico', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(8, 'Enfermeiro', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37'),
(9, 'Atendente', 'web', '2026-07-24 09:39:37', '2026-07-24 09:39:37');

-- --------------------------------------------------------

--
-- Estrutura da tabela `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(2, 1),
(2, 2),
(2, 3),
(3, 1),
(3, 2),
(3, 3),
(3, 6),
(3, 9),
(4, 1),
(4, 2),
(4, 3),
(4, 6),
(4, 7),
(4, 8),
(5, 1),
(5, 2),
(5, 3),
(5, 4),
(5, 5),
(6, 1),
(6, 2),
(6, 3),
(6, 4),
(6, 5),
(7, 1),
(7, 2),
(7, 3);

-- --------------------------------------------------------

--
-- Estrutura da tabela `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'fa-stethoscope',
  `color` varchar(255) NOT NULL DEFAULT 'gradient-brand',
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sessions`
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
-- Extraindo dados da tabela `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('tuOKVYigXUKixoR7zTjaCu6yOqertYwvGAU92Pxj', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36 Edg/150.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRlBaa291VE1vQldoSFlYazI3STRYTTdKZDdPSjRlc3NhajB3U2RaQyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo3OiJ3ZWxjb21lIjt9fQ==', 1785157098);

-- --------------------------------------------------------

--
-- Estrutura da tabela `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'text',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `specialties`
--

CREATE TABLE `specialties` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL DEFAULT 'fa-stethoscope',
  `color` varchar(255) NOT NULL DEFAULT '#10b981',
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `specialties`
--

INSERT INTO `specialties` (`id`, `name`, `icon`, `color`, `description`, `is_active`, `order`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Pediatria', 'fa-baby', '#3b82f6', 'Cuidados de saúde dedicados ao desenvolvimento físico, mental e emocional de bebés, crianças e adolescentes, desde o nascimento até à idade adulta jovem.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(2, 'Dermatologia', 'fa-hand-sparkles', '#f472b6', 'Diagnóstico e tratamento de doenças relacionadas com a pele, cabelo e unhas, incluindo condições como acne, eczema, psoríase e rastreio preventivo.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(3, 'Terapia da Fala', 'fa-comments', '#f59e0b', 'Avaliação e reabilitação de perturbações da comunicação, linguagem, fala, voz e deglutição, ajudando pacientes de todas as idades a melhorar a sua capacidade de comunicação.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(4, 'Terapia Ocupacional', 'fa-hands-helping', '#10b981', 'Apoio a pacientes com dificuldades físicas, sensoriais ou cognitivas para promover a sua autonomia e independência nas atividades diárias, laborais e de lazer.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(5, 'Clínica Geral', 'fa-stethoscope', '#6d28d9', 'Primeira linha de atendimento médico, focada no diagnóstico, tratamento e prevenção de doenças comuns, bem como no encaminhamento para especialistas quando necessário.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(6, 'Medicina Interna', 'fa-user-md', '#4b5563', 'Especialidade dedicada ao diagnóstico e tratamento não cirúrgico de doenças complexas e crónicas em adultos, abrangendo múltiplos sistemas do organismo.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(7, 'Psicologia', 'fa-brain', '#8b5cf6', 'Avaliação e intervenção no comportamento e processos mentais, oferecendo suporte para lidar com ansiedade, depressão, stress, traumas e outros desafios emocionais.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(8, 'Nutrição', 'fa-apple-alt', '#84cc16', 'Orientação alimentar personalizada para promover a saúde, prevenir doenças, gerir condições como diabetes ou obesidade e melhorar o bem-estar geral.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(9, 'Ginecologia e Obstetrícia', 'fa-female', '#ec4899', 'Cuidados de saúde especializados para a mulher, abrangendo a saúde reprodutiva, planeamento familiar, acompanhamento da gravidez, parto e pós-parto.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(10, 'Cardiologia', 'fa-heartbeat', '#ef4444', 'Prevenção, diagnóstico e tratamento de doenças do coração e do sistema circulatório, como hipertensão, arritmias e doenças coronárias.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(11, 'Psiquiatria', 'fa-head-side-virus', '#6366f1', 'Especialidade médica focada no diagnóstico, tratamento e prevenção de perturbações mentais, emocionais e comportamentais, incluindo gestão de medicação.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(12, 'Medicina Ocupacional', 'fa-briefcase-medical', '#0ea5e9', 'Promoção e manutenção do bem-estar físico, mental e social dos trabalhadores, com foco na prevenção de doenças profissionais e acidentes de trabalho.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(13, 'Consultas de Cirurgia', 'fa-procedures', '#64748b', 'Avaliação pré-operatória, realização de procedimentos cirúrgicos e acompanhamento pós-operatório para garantir uma recuperação segura e eficaz.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL),
(14, 'Urologia', 'fa-notes-medical', '#06b6d4', 'Diagnóstico e tratamento de doenças do sistema urinário (rins, bexiga, uretra) em homens e mulheres, e do sistema reprodutor masculino.', 1, 0, '2026-07-24 09:39:37', '2026-07-24 09:39:37', NULL);

-- --------------------------------------------------------

--
-- Estrutura da tabela `system_settings`
--

CREATE TABLE `system_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `specialty_id` bigint(20) UNSIGNED DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `type` enum('staff','patient') NOT NULL DEFAULT 'staff',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `photo`, `role`, `specialty_id`, `email_verified_at`, `phone`, `password`, `must_change_password`, `type`, `is_active`, `deleted_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Osvaldo João Nhabete', 'osvaldo.nhabete@makombe.com', NULL, NULL, NULL, NULL, '848262610', '$2y$12$UZUoo/AuF/9zCJ4M/vizRetgNObPcqfN74p2AshBjjd26nrgnYH0a', 0, 'staff', 1, NULL, NULL, '2026-07-24 09:44:42', '2026-07-24 10:20:50'),
(2, 'Maria Gerente', 'gerente@makombe.com', NULL, NULL, NULL, NULL, '841234567', '$2y$12$FSjsA3rBD50I4Txhm52bBuS1AprZaWSfO81.UgiJlZL4XbcZBtgfW', 0, 'staff', 1, '2026-07-26 07:34:17', NULL, '2026-07-24 09:44:42', '2026-07-26 07:34:17'),
(3, 'Dr. João Silva', 'dr.silva@makombe.com', NULL, NULL, 10, NULL, '842345678', '$2y$12$nzCbXUnmddbEApEq9shI0OeD5yZrJ4XH9KK2SaUpn4VT/77l/GpM.', 0, 'staff', 1, '2026-07-26 07:34:22', NULL, '2026-07-24 09:44:42', '2026-07-26 07:34:22'),
(4, 'Dra. Ana Santos', 'dr.santos@makombe.com', NULL, NULL, 1, NULL, '843456789', '$2y$12$kfw.B9Y2w/23HLSNMSdvYehGKmg5ZAcdy4LE4lQr2Rg9JYgxXCcvK', 0, 'staff', 1, '2026-07-26 07:34:00', NULL, '2026-07-24 09:44:43', '2026-07-26 07:34:00'),
(5, 'Enf. Carlos Costa', 'enf.costa@makombe.com', NULL, NULL, NULL, NULL, '844567890', '$2y$12$KGN7WKcbLhSOOPU2hgerduoN1H19fY1fNCAxNSg8NZ4SnU4sndhg6', 0, 'staff', 1, '2026-07-26 07:34:07', NULL, '2026-07-24 09:44:43', '2026-07-26 07:34:07'),
(6, 'Katia', 'rececao@makombe.com', NULL, NULL, NULL, NULL, '845678901', '$2y$12$CoNYL7.CA41/AMwmct7R3OiH9OqtLwYNsdMbuIxDc9Ptdp5eArNPu', 0, 'staff', 1, NULL, NULL, '2026-07-24 09:44:43', '2026-07-26 06:48:30'),
(7, 'Maria Albertina Sing Sang', 'maria.singsang@makombe.com', NULL, NULL, 2, NULL, '843331324', '$2y$12$8ID.0LQkNBXwmLOYNSG/n.mZQAz5eD4sl7HccaiNViF7GI5AMmpAG', 1, 'staff', 1, NULL, NULL, '2026-07-26 07:33:53', '2026-07-26 07:33:53'),
(8, 'Dra. Gilda G. Mendes Luciano', 'gilda.luciano@makombe.com', NULL, NULL, 2, NULL, '823151210', '$2y$12$dZrZNj0w8OqCcWzWte6Oi.LWxnuucbnbFdUpsaEazEYTfmJZojVyS', 1, 'staff', 1, NULL, NULL, '2026-07-26 07:37:28', '2026-07-26 07:37:28'),
(9, 'Yara Livia Ngovene', 'yara.ngovene@makombe.com', NULL, NULL, 8, NULL, '823533437', '$2y$12$gHcXoHzT7ehsP1pBDNJMv.RXm3PmdGjykSz4QgVyxjxhCGyEyB7Cy', 1, 'staff', 1, NULL, NULL, '2026-07-26 07:39:56', '2026-07-26 07:39:56'),
(10, 'Antonia Jovenal', 'antonia.jovenal@makombe.com', NULL, NULL, 5, NULL, '872959587', '$2y$12$awkDOzd5NSK3W7KSPT9nQOm3XRlIBRMMU/aUnaRCkbWcjOoklQta2', 1, 'staff', 1, NULL, NULL, '2026-07-26 07:44:04', '2026-07-26 07:44:04');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_model_type_model_id_index` (`model_type`,`model_id`),
  ADD KEY `activity_logs_user_id_index` (`user_id`);

--
-- Índices para tabela `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Índices para tabela `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Índices para tabela `carousel_images`
--
ALTER TABLE `carousel_images`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `consultations_patient_id_foreign` (`patient_id`),
  ADD KEY `consultations_doctor_id_foreign` (`doctor_id`),
  ADD KEY `consultations_insurance_id_foreign` (`insurance_id`),
  ADD KEY `consultations_created_by_foreign` (`created_by`),
  ADD KEY `consultations_specialty_id_foreign` (`specialty_id`);

--
-- Índices para tabela `consultation_ratings`
--
ALTER TABLE `consultation_ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `consultation_ratings_consultation_id_patient_id_unique` (`consultation_id`,`patient_id`),
  ADD KEY `consultation_ratings_patient_id_foreign` (`patient_id`);

--
-- Índices para tabela `consultation_types`
--
ALTER TABLE `consultation_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `consultation_types_code_unique` (`code`);

--
-- Índices para tabela `contact_infos`
--
ALTER TABLE `contact_infos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `doctor_availabilities`
--
ALTER TABLE `doctor_availabilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_availabilities_user_id_foreign` (`user_id`);

--
-- Índices para tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Índices para tabela `insurances`
--
ALTER TABLE `insurances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `insurances_code_unique` (`code`);

--
-- Índices para tabela `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Índices para tabela `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Índices para tabela `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Índices para tabela `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`);

--
-- Índices para tabela `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Índices para tabela `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patients_nid_unique` (`nid`),
  ADD UNIQUE KEY `patients_phone_unique` (`phone`),
  ADD UNIQUE KEY `patients_email_unique` (`email`),
  ADD UNIQUE KEY `patients_bi_number_unique` (`bi_number`),
  ADD KEY `patients_created_by_foreign` (`created_by`),
  ADD KEY `patients_insurance_id_foreign` (`insurance_id`),
  ADD KEY `patients_assigned_doctor_id_foreign` (`assigned_doctor_id`);

--
-- Índices para tabela `patient_activity_logs`
--
ALTER TABLE `patient_activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_activity_logs_patient_id_foreign` (`patient_id`),
  ADD KEY `patient_activity_logs_user_id_foreign` (`user_id`);

--
-- Índices para tabela `patient_insurances`
--
ALTER TABLE `patient_insurances`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `patient_insurances_patient_id_insurance_id_unique` (`patient_id`,`insurance_id`),
  ADD KEY `patient_insurances_insurance_id_foreign` (`insurance_id`);

--
-- Índices para tabela `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_patient_id_foreign` (`patient_id`),
  ADD KEY `payments_consultation_id_foreign` (`consultation_id`),
  ADD KEY `payments_quote_id_foreign` (`quote_id`),
  ADD KEY `payments_created_by_foreign` (`created_by`);

--
-- Índices para tabela `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Índices para tabela `procedures`
--
ALTER TABLE `procedures`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `procedures_code_unique` (`code`),
  ADD KEY `procedures_category_index` (`category`),
  ADD KEY `procedures_is_active_index` (`is_active`);

--
-- Índices para tabela `professional_availabilities`
--
ALTER TABLE `professional_availabilities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `professional_availabilities_user_id_day_of_week_is_active_index` (`user_id`,`day_of_week`,`is_active`);

--
-- Índices para tabela `quotes`
--
ALTER TABLE `quotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quotes_patient_id_foreign` (`patient_id`),
  ADD KEY `quotes_insurance_id_foreign` (`insurance_id`),
  ADD KEY `quotes_created_by_foreign` (`created_by`);

--
-- Índices para tabela `quote_items`
--
ALTER TABLE `quote_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `quote_items_procedure_id_foreign` (`procedure_id`),
  ADD KEY `quote_items_quote_id_index` (`quote_id`);

--
-- Índices para tabela `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Índices para tabela `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Índices para tabela `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Índices para tabela `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `site_settings_key_unique` (`key`);

--
-- Índices para tabela `specialties`
--
ALTER TABLE `specialties`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `system_settings`
--
ALTER TABLE `system_settings`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_phone_unique` (`phone`),
  ADD KEY `users_specialty_id_foreign` (`specialty_id`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT de tabela `carousel_images`
--
ALTER TABLE `carousel_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `consultation_ratings`
--
ALTER TABLE `consultation_ratings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `consultation_types`
--
ALTER TABLE `consultation_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `contact_infos`
--
ALTER TABLE `contact_infos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `doctor_availabilities`
--
ALTER TABLE `doctor_availabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `insurances`
--
ALTER TABLE `insurances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de tabela `patients`
--
ALTER TABLE `patients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `patient_activity_logs`
--
ALTER TABLE `patient_activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `patient_insurances`
--
ALTER TABLE `patient_insurances`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de tabela `procedures`
--
ALTER TABLE `procedures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `professional_availabilities`
--
ALTER TABLE `professional_availabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `quotes`
--
ALTER TABLE `quotes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `quote_items`
--
ALTER TABLE `quote_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `specialties`
--
ALTER TABLE `specialties`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `system_settings`
--
ALTER TABLE `system_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Limitadores para a tabela `consultations`
--
ALTER TABLE `consultations`
  ADD CONSTRAINT `consultations_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `consultations_doctor_id_foreign` FOREIGN KEY (`doctor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultations_insurance_id_foreign` FOREIGN KEY (`insurance_id`) REFERENCES `insurances` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `consultations_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultations_specialty_id_foreign` FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`) ON DELETE SET NULL;

--
-- Limitadores para a tabela `consultation_ratings`
--
ALTER TABLE `consultation_ratings`
  ADD CONSTRAINT `consultation_ratings_consultation_id_foreign` FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `consultation_ratings_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `doctor_availabilities`
--
ALTER TABLE `doctor_availabilities`
  ADD CONSTRAINT `doctor_availabilities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_assigned_doctor_id_foreign` FOREIGN KEY (`assigned_doctor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patients_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `patients_insurance_id_foreign` FOREIGN KEY (`insurance_id`) REFERENCES `insurances` (`id`) ON DELETE SET NULL;

--
-- Limitadores para a tabela `patient_activity_logs`
--
ALTER TABLE `patient_activity_logs`
  ADD CONSTRAINT `patient_activity_logs_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Limitadores para a tabela `patient_insurances`
--
ALTER TABLE `patient_insurances`
  ADD CONSTRAINT `patient_insurances_insurance_id_foreign` FOREIGN KEY (`insurance_id`) REFERENCES `insurances` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_insurances_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_consultation_id_foreign` FOREIGN KEY (`consultation_id`) REFERENCES `consultations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `payments_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE SET NULL;

--
-- Limitadores para a tabela `professional_availabilities`
--
ALTER TABLE `professional_availabilities`
  ADD CONSTRAINT `professional_availabilities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `quotes`
--
ALTER TABLE `quotes`
  ADD CONSTRAINT `quotes_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotes_insurance_id_foreign` FOREIGN KEY (`insurance_id`) REFERENCES `insurances` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quotes_patient_id_foreign` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `quote_items`
--
ALTER TABLE `quote_items`
  ADD CONSTRAINT `quote_items_procedure_id_foreign` FOREIGN KEY (`procedure_id`) REFERENCES `procedures` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `quote_items_quote_id_foreign` FOREIGN KEY (`quote_id`) REFERENCES `quotes` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_specialty_id_foreign` FOREIGN KEY (`specialty_id`) REFERENCES `specialties` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
