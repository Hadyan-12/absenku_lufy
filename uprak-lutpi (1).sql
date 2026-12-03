-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 03, 2026 at 01:24 PM
-- Server version: 8.0.30
-- PHP Version: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `uprak-lutpi`
--

-- --------------------------------------------------------

--
-- Table structure for table `absensis`
--

CREATE TABLE `absensis` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_pulang` time DEFAULT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Hadir',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `konfirmasi_ortu` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
  `bukti_foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bukti_video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `izin_edit_status` enum('none','pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'none',
  `alasan_edit` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `izin_edit_sampai` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `absensis`
--

INSERT INTO `absensis` (`id`, `user_id`, `tanggal`, `jam_masuk`, `jam_pulang`, `status`, `keterangan`, `konfirmasi_ortu`, `bukti_foto`, `bukti_video`, `file_hash`, `izin_edit_status`, `alasan_edit`, `izin_edit_sampai`, `created_at`, `updated_at`) VALUES
(6, 5, '2026-11-29', NULL, '20:12:01', 'Sakit', 'Saya lagi sakit | Pulang: Saya sudah di rumah pak🙏', '0811841215307', 'bukti_absensi/pWOSoYN7uhNoY53HsZKjm4lpxHQI0aoZm4nVbpBD.jpg', NULL, '3b9ce31d8bcb922d7b903b4c4f8bf4ee2b9493f3e73d4ba772cc600462d8d382', 'none', NULL, NULL, '2026-11-28 15:57:11', '2026-11-29 06:12:01'),
(8, 3, '2026-12-01', NULL, NULL, 'Sakit', 'Sakit kepala pusing', '08118705676', 'bukti_absensi/48Ox2xvrmj1jCVX5LAmiZuBwFyTqBK60cwpNONUq.jpg', NULL, 'dd3a06ddc192cdcb4a0b99c9e55ab62933f4dff0fa303fa35693eeb20fe86590', 'none', NULL, NULL, '2026-11-30 11:58:31', '2026-11-30 11:58:31'),
(9, 3, '2026-12-03', NULL, NULL, 'Hadir', NULL, '-', 'bukti_absen/9p0NVzM9PQDhigHidgydqZGBoQN2fjkjFWfM53Ag.jpg', NULL, NULL, 'none', NULL, NULL, '2026-12-03 04:46:24', '2026-12-03 04:46:24');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
  `attempts` smallint UNSIGNED NOT NULL,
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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_25_042834_create_absensis_table', 1),
(5, '2026_11_25_042839_add_role_fields_to_users_table', 1),
(6, '2026_11_25_042908_create_pengaturan_jams_table', 1),
(7, '2026_11_26_151038_add_schedule_and_edit_approval_columns', 2),
(8, '2026_11_27_024335_add_file_hash_to_absensis_table', 3),
(9, '2026_11_30_200059_tambah_fitur_chat_profil_security', 4);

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
-- Table structure for table `pengaturan_jams`
--

CREATE TABLE `pengaturan_jams` (
  `id` bigint UNSIGNED NOT NULL,
  `masuk_mulai` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '06:00',
  `masuk_selesai` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '11:59',
  `pulang_mulai` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '12:00',
  `pulang_selesai` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '23:59',
  `apk_buka` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '06:00',
  `apk_tutup` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '17:00',
  `mode_apk` enum('otomatis','buka','tutup') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'otomatis',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaturan_jams`
--

INSERT INTO `pengaturan_jams` (`id`, `masuk_mulai`, `masuk_selesai`, `pulang_mulai`, `pulang_selesai`, `apk_buka`, `apk_tutup`, `mode_apk`, `created_at`, `updated_at`) VALUES
(1, '05:30', '19:25', '15:05', '17:20', '05:30', '18:40', 'buka', '2026-11-25 15:31:53', '2026-11-29 19:41:57');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_chats`
--

CREATE TABLE `pesan_chats` (
  `id` bigint UNSIGNED NOT NULL,
  `pengirim_id` bigint UNSIGNED NOT NULL,
  `penerima_id` bigint UNSIGNED NOT NULL,
  `tipe` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `isi_pesan` text COLLATE utf8mb4_unicode_ci,
  `file_media` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `durasi_audio` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_edited` tinyint(1) NOT NULL DEFAULT '0',
  `dibaca_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesan_chats`
--

INSERT INTO `pesan_chats` (`id`, `pengirim_id`, `penerima_id`, `tipe`, `isi_pesan`, `file_media`, `durasi_audio`, `is_edited`, `dibaca_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(9, 1, 3, 'text', 'eyJpdiI6IkQ3SVJzWlZPak81aTlFVnNtWkl4c0E9PSIsInZhbHVlIjoibXdGRzViN3ZjZVVhMTZra0Zyd2QyQ0RSWWtPaW9jYlh2K1J5cXdHcC9QRVcvRGRTQVJvNnJjWE9xVWtHYTJ5emVsQ1hYQURrWURTVU5yUTZnQzF4TmM3eGJEcG02WEh4UUFtc2ZzelBPRW1HTWhXK2hjTVljSytUclhsY25nUWMiLCJtYWMiOiIzNGY2OTA5YjBhMmJiMDYxMjY2YzVmYmFmNzA2ZDdjYWIzM2I4NTQ3OTU1YWFiYTMwZjA0ZmRhYjAwOTE5MjMwIiwidGFnIjoiIn0=', NULL, NULL, 0, '2026-12-02 09:30:51', '2026-12-03 09:25:53', '2026-12-02 09:25:53', '2026-12-02 09:30:51'),
(10, 3, 1, 'text', 'eyJpdiI6IjhyYUNxakJIMktCck0wYUZqY3IycXc9PSIsInZhbHVlIjoiVlV1YnF3aEI5NGMrS2JYMCs2N2pYQ20yc2gvZlArSnFSdXV2Y1RTNUhIK0YxdlhxTENjdlFzWTIvN2kxLzNHUSt2SkdRQWc4Ui9OUU1vWklRNnBVTVJpVUkwSE01bTNlU2hXNG9Ic1IrSm9uUDAwOFdTSnQ0STZXM1RJOFdyQWUiLCJtYWMiOiJhNjZmMDkzODQxOTc4M2JiNDdjZmE1NmM4ZWE2NDdmODBmOWRkNGMxYzMxZDk4YThiMTQ1YTMwYzM2M2RjYjliIiwidGFnIjoiIn0=', NULL, NULL, 0, '2026-12-03 05:47:56', NULL, '2026-12-03 02:58:39', '2026-12-03 05:47:56'),
(11, 3, 1, 'text', 'eyJpdiI6Im85c2laRG9sZ3JsVHp3MEFLeVlDQlE9PSIsInZhbHVlIjoiRFQrcm1BZ1pDeitjQzhOaXBvRHN0YVFSNXdnZWlEOGsrWkhmVllFcEN5SmF2QXJ4a2hjU1haWEw5dmZQUUY2WWVlVDNmVW5MVzB1VUx0ZVBjM09BRkMwR1JDN0ZGMDZQM1NoT2krSGkwbzM3QjNSLzQveU1ZOHVTWGVpbFpxQWgiLCJtYWMiOiJmODI0ZmRmMDJhMTMwYzE0ZDcwODNmYzc3Mjg4MjY5MTRkMGY3OWRiN2RiNmIxMjQzOGNhYThlZjQyZTA1ZjBiIiwidGFnIjoiIn0=', NULL, NULL, 0, '2026-12-03 05:47:56', NULL, '2026-12-03 04:35:55', '2026-12-03 05:47:56'),
(12, 3, 1, 'text', 'eyJpdiI6ImRKMGRkbVBRTG5KOExhNzFyWHAwK0E9PSIsInZhbHVlIjoiSlR5Zld6cUV1UTJOcDJpNnhBRXVObEVYc05Bc1NGV1l4dUxoRHlRdTJMY2ljZEZaQ2lDTm9velZ4QytKSklCdHBUSHRUS2pMS3lSWWM4eWtoL3JzMzNVclRPcE52L2tHVU81bFlXSEsvWDN4ZzBERXlvdDBaZFNBUzJoZjVnREYiLCJtYWMiOiI2YzdhOGE5ZDZiODM3Y2Q0ZDQ4YzIzMDdmYmFlNzQxMDYwMGY0ZTU5MjY3MGYzYzk3NWFiZjVmNDRlNjk3YWUxIiwidGFnIjoiIn0=', NULL, NULL, 0, '2026-12-03 05:47:56', NULL, '2026-12-03 05:47:16', '2026-12-03 05:47:56');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('hKjI7x0cBDUUyK1zk4P7N3sEOqkd1I5koHNO2HzJ', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJ6OW5uYm9yTmNZR0VKWlM4d2ZOTzY4ZG9YTGFUVVFpZ1lOSDJIdGZYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3VwcmFrLWx1dHBpLnRlc3Q6ODA4MFwvYWJzZW5zaVwva2FydHUtcXI/aG9zdD1odHRwJTNBJTJGJTJGMTAuNjQuMTg4LjEyOSUzQTgwMDAiLCJyb3V0ZSI6ImFic2Vuc2kucXIua2FydHUifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiIwNTZiOTA1NzRlYjZmZjMyOTM5Nzk1MDJmZDE1ZDRkMjk1Nzg4ZWJhYWQzOTMyNTNjYmUwZGY0ODczNGY1MTY5In0=', 1796200606),
('iO6aKhotWPEfi30l9xVrI8aWqLkcfCavHRU5pYeD', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJYYjlEaHViRnRRRkh2eTdGSEJrZ3BWQ2ZUWUxSMUtIZWsySjNVUUFjIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvdXByYWstbHV0cGkudGVzdDo4MDgwIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC91cHJhay1sdXRwaS50ZXN0OjgwODBcL2NoYXRcL3Blc2FuXC81Iiwicm91dGUiOiJjaGF0LmFtYmlsIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiY2FwdGNoYV9rdW5jaSI6MTAsImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjA1NmI5MDU3NGViNmZmMzI5Mzk3OTUwMmZkMTVkNGQyOTU3ODhlYmFhZDM5MzI1M2NiZTBkZjQ4NzM0ZjUxNjkifQ==', 1796167219),
('thzubrbcwLkJ4MdNpPzk8U8wIm86n2Um71ogG84m', 3, '10.64.188.213', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJ2WTBRaUJBT0RCaEtCQlJtempWc3o2SU51ZHdJelZjaWJmUWt1UzNQIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTAuNjQuMTg4LjEyOTo4MDAwXC9hYnNlbnNpXC9xclwvMTIzNDU2NzhcLzFiVXZHSmhTT0FRTzBiVjU4eUljZ04zcjZGbUlGdGlvIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMC42NC4xODguMTI5OjgwMDBcL2NoYXRcL3Blc2FuXC8xIiwicm91dGUiOiJjaGF0LmFtYmlsIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwiY2FwdGNoYV9rdW5jaSI6MTQsImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjozLCJwYXNzd29yZF9oYXNoX3dlYiI6IjIwOWJjY2M1ZTUwN2UxMDExNTg5ZjkyNmU2ZTEyNDgwMTQ0M2JiY2EzYjQ4MTY0NDY3YmE1ODE1MDdlMWEzNDEifQ==', 1796200703),
('w4GOgbBtCSM3h2qH85jAPYdLuRYu76VGXb7wM9j7', 5, '192.168.1.36', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'eyJfdG9rZW4iOiJPRVFJMlc4SkVIZ3lmTlc5TGJZTm9qZEpLNk93U0QwVHlwSWo0WlBVIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTkyLjE2OC4xLjQxOjgwMDAifSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzE5Mi4xNjguMS40MTo4MDAwXC9jaGF0XC9wZXNhblwvMSIsInJvdXRlIjoiY2hhdC5hbWJpbCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImNhcHRjaGFfa3VuY2kiOjE0LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6NSwicGFzc3dvcmRfaGFzaF93ZWIiOiI2NDA5ZDBkMTQ1MWUwY2NhNmZmNmZmNzU4YTJhODFkOTgzMjMwZWUyYTI5NGVjMmEzYTY4M2ZhOTI1NTE4ZThkIn0=', 1796167227),
('X2yaX0teuS7WEmgu6emCpTLeJPBZJL6q0878xLkq', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'eyJfdG9rZW4iOiJINjRjd0hoMElNck04ZmN0bjBiVU1LZXZJVE1UMlFXUXFBZzVsa295IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3VwcmFrLWx1dHBpLnRlc3Q6ODA4MFwvcG9ydGFsLWFkbWluXC9sb2dpbiIsInJvdXRlIjoiYWRtaW4ubG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6WyJzdWtzZXMiXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjA1NmI5MDU3NGViNmZmMzI5Mzk3OTUwMmZkMTVkNGQyOTU3ODhlYmFhZDM5MzI1M2NiZTBkZjQ4NzM0ZjUxNjkiLCJzdWtzZXMiOiJMb2dpbiBBZG1pbiBiZXJoYXNpbCEifQ==', 1796200595);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nis` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `negara_wilayah` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_profil` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kelas` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'XII RPL 1',
  `no_hp_ortu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pin_keamanan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pin_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `fingerprint_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `webauthn_credential_id` text COLLATE utf8mb4_unicode_ci,
  `bahasa` varchar(5) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'id',
  `dark_mode` tinyint(1) NOT NULL DEFAULT '0',
  `chat_auto_delete_24h` tinyint(1) NOT NULL DEFAULT '0',
  `chat_wallpaper` text COLLATE utf8mb4_unicode_ci,
  `role` enum('siswa','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa',
  `qr_token` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nis`, `name`, `gender`, `negara_wilayah`, `foto_profil`, `kelas`, `no_hp_ortu`, `email`, `email_verified_at`, `password`, `pin_keamanan`, `pin_aktif`, `fingerprint_aktif`, `webauthn_credential_id`, `bahasa`, `dark_mode`, `chat_auto_delete_24h`, `chat_wallpaper`, `role`, `qr_token`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Administrator', NULL, NULL, NULL, 'Operator', '-', 'admin@sekolah.com', NULL, '$2y$12$wPVVcL5.H8vas4qvRSEM9OkgcGADygu/uhTYmpX8BTZCK6PoOstve', NULL, 0, 0, NULL, 'id', 1, 1, 'default', 'admin', NULL, NULL, '2026-11-25 15:31:53', '2026-12-03 05:54:21'),
(2, '5666', 'Budi', NULL, NULL, NULL, 'XII RPL 1', '0812-3456-7890 (Bpk. Budi)', '5666@sekolah.com', NULL, '$2y$12$zHH1hUNI3a19AXgP9SSKcORaKcyolYtMgF1TE1o4SCZxsMrabwJci', NULL, 0, 0, NULL, 'id', 0, 0, NULL, 'siswa', 'ztdYtpYp1UCLI2hQ6KwOmll3nEHX0OdD', NULL, '2026-11-25 15:31:54', '2026-11-28 04:29:52'),
(3, '5000', 'NiaListon', NULL, NULL, 'profil_foto/Y9ii2E74RLzjGwUdsespnZl06xc0EydQztWRBe4J.jpg', 'XII RPL 1', '08118705676', '5000@sekolah.local', NULL, '$2y$12$IhPso/MJnYEftvigoSHWfuiKl755deU.QIShGi522Ic0u/Kus.QAW', '$2y$12$KhNlPYwUeGSS3oyZGt3B8.zuNw/A/7SEbcCMAUgXhdaTUCNNhtPBW', 1, 0, NULL, 'id', 1, 0, NULL, 'siswa', 'jK8mRGS8OGw6npjTtf7fCuFLKWyItgqc', NULL, '2026-11-25 15:33:20', '2026-12-03 03:01:04'),
(4, '5001', 'Nicola', NULL, NULL, NULL, 'XII RPL 1', '08118705676', '5001@sekolah.local', NULL, '$2y$12$kYrKO3enZvAb6aFfQYivuerU443vcWOZeYpbV6Usuh9P8Ciwxinie', NULL, 0, 0, NULL, 'id', 0, 0, NULL, 'siswa', 'BU5thcVHVApZ7P52JSNFYmIFfLmevX2m', NULL, '2026-11-26 02:36:16', '2026-11-30 13:00:12'),
(5, '12345678', 'Chesta Mahardika', NULL, NULL, 'profil_kamera/0y80fdQBlgzjBrjWITQM4QMATMHsgaqsIvlZpzXw.jpg', 'XII RPL', '0811841215307', '12345678@sekolah.local', NULL, '$2y$12$BFtDnLwyn81CsdNE4mRSyuUSVf9EM6kXJEbMcfEZ9/Yc759Nqu0yG', '$2y$12$D6zpovOGyTarNgclO13NKu8GVyHytF23iSV0dkzWFvTPQl/sX9fIe', 1, 0, NULL, 'en', 1, 1, 'default', 'siswa', '1bUvGJhSOAQO0bV58yIcgN3r6FmIFtio', NULL, '2026-11-28 05:00:04', '2026-12-01 11:06:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `absensis`
--
ALTER TABLE `absensis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absensis_user_id_foreign` (`user_id`);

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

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
-- Indexes for table `pengaturan_jams`
--
ALTER TABLE `pengaturan_jams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pesan_chats`
--
ALTER TABLE `pesan_chats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesan_chats_penerima_id_foreign` (`penerima_id`),
  ADD KEY `pesan_chats_pengirim_id_penerima_id_index` (`pengirim_id`,`penerima_id`),
  ADD KEY `pesan_chats_expires_at_index` (`expires_at`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nis_unique` (`nis`),
  ADD UNIQUE KEY `qr_token` (`qr_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `absensis`
--
ALTER TABLE `absensis`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pengaturan_jams`
--
ALTER TABLE `pengaturan_jams`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pesan_chats`
--
ALTER TABLE `pesan_chats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `absensis`
--
ALTER TABLE `absensis`
  ADD CONSTRAINT `absensis_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesan_chats`
--
ALTER TABLE `pesan_chats`
  ADD CONSTRAINT `pesan_chats_penerima_id_foreign` FOREIGN KEY (`penerima_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pesan_chats_pengirim_id_foreign` FOREIGN KEY (`pengirim_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
