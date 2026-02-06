-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 06 Feb 2026 pada 02.40
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pg_jesen`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(50) NOT NULL,
  `action` varchar(100) NOT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `description` text DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`old_values`)),
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`new_values`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `role`, `action`, `subject_type`, `subject_id`, `description`, `old_values`, `new_values`, `created_at`, `updated_at`) VALUES
(1, 3, 'superadmin', 'user.created', 'App\\Models\\User', 4, 'User \"a\" (a@a) ditambahkan.', NULL, '{\"name\":\"a\",\"email\":\"a@a\",\"role\":\"customer\"}', '2026-02-04 20:09:28', '2026-02-04 20:09:28'),
(2, 3, 'superadmin', 'user.deleted', 'App\\Models\\User', 4, 'User \"a\" (a@a) dihapus (soft delete).', '{\"name\":\"a\",\"email\":\"a@a\",\"role\":\"customer\"}', NULL, '2026-02-04 20:09:34', '2026-02-04 20:09:34'),
(3, 3, 'superadmin', 'user.restored', 'App\\Models\\User', 4, 'User \"a\" (a@a) dipulihkan.', NULL, '{\"name\":\"a\",\"email\":\"a@a\",\"role\":\"customer\"}', '2026-02-04 20:10:29', '2026-02-04 20:10:29'),
(4, 3, 'superadmin', 'user.deleted', 'App\\Models\\User', 4, 'User \"a\" (a@a) dihapus (soft delete).', '{\"name\":\"a\",\"email\":\"a@a\",\"role\":\"customer\"}', NULL, '2026-02-04 20:10:43', '2026-02-04 20:10:43'),
(5, 2, 'owner', 'playground.created', 'App\\Models\\Playground', 2, 'Playground \"Hai\" dibuat.', NULL, '{\"name\":\"Hai\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"100000\"}', '2026-02-05 17:24:11', '2026-02-05 17:24:11'),
(6, 2, 'owner', 'playground.deleted', 'App\\Models\\Playground', 2, 'Playground \"Hai\" dihapus (soft delete).', '{\"name\":\"Hai\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"100000.00\"}', NULL, '2026-02-05 17:25:37', '2026-02-05 17:25:37'),
(7, 2, 'owner', 'playground.created', 'App\\Models\\Playground', 3, 'Playground \"dvdv\" dibuat.', NULL, '{\"name\":\"dvdv\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"100000\"}', '2026-02-05 17:26:34', '2026-02-05 17:26:34'),
(8, 2, 'owner', 'playground.deleted', 'App\\Models\\Playground', 3, 'Playground \"dvdv\" dihapus (soft delete).', '{\"name\":\"dvdv\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"100000.00\"}', NULL, '2026-02-05 17:31:19', '2026-02-05 17:31:19'),
(9, 2, 'owner', 'playground.created', 'App\\Models\\Playground', 4, 'Playground \"Ya\" dibuat.', NULL, '{\"name\":\"Ya\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"100000\"}', '2026-02-05 18:08:05', '2026-02-05 18:08:05'),
(10, 3, 'superadmin', 'playground.created', 'App\\Models\\Playground', 5, 'Playground \"Y\" dibuat.', NULL, '{\"name\":\"Y\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"110000\"}', '2026-02-05 18:10:22', '2026-02-05 18:10:22'),
(11, 2, 'owner', 'playground.created', 'App\\Models\\Playground', 6, 'Playground \"Ultragirl\" dibuat.', NULL, '{\"name\":\"Ultragirl\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"90000\"}', '2026-02-05 18:16:56', '2026-02-05 18:16:56'),
(12, 2, 'owner', 'playground.updated', 'App\\Models\\Playground', 6, 'Playground \"Ultragirl\" diubah.', '{\"name\":\"Ultragirl\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"90000.00\",\"open_time\":\"12:00:00\",\"close_time\":\"13:00:00\"}', '{\"name\":\"Ultragirl\",\"address\":\"Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia\",\"price_per_hour\":\"90000.00\",\"open_time\":\"12:00\",\"close_time\":\"13:00\"}', '2026-02-05 18:17:11', '2026-02-05 18:17:11'),
(13, 3, 'superadmin', 'playground.created', 'App\\Models\\Playground', 7, 'Playground \"Wle\" dibuat.', NULL, '{\"name\":\"Wle\",\"address\":\"Grand Batam Mall, Jl.Pembangunan, Batu Selicin, Lubuk Baja, Batam, Riau Islands, Sumatra, 29444, Indonesia\",\"price_per_hour\":\"80000\"}', '2026-02-05 18:19:03', '2026-02-05 18:19:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `playground_id` bigint(20) UNSIGNED NOT NULL,
  `booking_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) DEFAULT NULL,
  `payment_status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `payment_proof_path` varchar(255) DEFAULT NULL,
  `payment_rejected_reason` text DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `playground_id`, `booking_date`, `start_time`, `end_time`, `status`, `payment_method`, `payment_status`, `payment_proof_path`, `payment_rejected_reason`, `total_price`, `created_at`, `updated_at`) VALUES
(1, 5, 3, '2026-02-06', '07:26:00', '08:26:00', 'confirmed', 'ewallet', 'paid', 'payment-proofs/NyLrLwxu8ZF59ugfoV7zYgvWtixeAlJbkcH8ptx3.png', NULL, 100000.00, '2026-02-05 17:29:22', '2026-02-05 17:30:15'),
(2, 6, 4, '2026-02-06', '12:00:00', '13:00:00', 'confirmed', 'bank', 'paid', 'payment-proofs/yVdYgngIloI0an15JIfChktKylKTS4KD77746kai.jpg', NULL, 100000.00, '2026-02-05 18:11:17', '2026-02-05 18:12:14'),
(3, 6, 6, '2026-02-06', '12:00:00', '13:00:00', 'confirmed', 'bank', 'paid', 'payment-proofs/Fqqq3wcmPROkzjy6aBweIrloU1jasDYhelMeMYpb.jpg', NULL, 90000.00, '2026-02-05 18:20:05', '2026-02-05 18:20:52');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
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
-- Struktur dari tabel `jobs`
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
-- Struktur dari tabel `job_batches`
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
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_04_000001_create_playgrounds_table', 1),
(5, '2026_02_04_000002_create_bookings_table', 1),
(6, '2026_02_04_000003_create_reviews_table', 1),
(7, '2026_02_04_000004_add_payment_fields_to_bookings_table', 1),
(8, '2026_02_04_000005_add_image_to_playgrounds_table', 1),
(9, '2026_02_04_000006_create_owner_payments_table', 1),
(10, '2026_02_04_000007_update_bookings_payment_to_owner_based', 1),
(11, '2026_02_05_000001_add_payment_proof_and_rejected_reason_to_bookings', 1),
(12, '2026_02_06_000001_add_soft_deletes_to_playgrounds', 1),
(13, '2026_02_06_000002_create_activity_logs_table', 1),
(14, '2026_02_07_000001_add_soft_deletes_to_users_table', 1),
(15, '2026_02_08_000001_change_users_role_to_enum', 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `owner_payments`
--

CREATE TABLE `owner_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `bank_account_number` varchar(255) DEFAULT NULL,
  `bank_account_holder` varchar(255) DEFAULT NULL,
  `ewallet_phone` varchar(255) DEFAULT NULL,
  `qris_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `owner_payments`
--

INSERT INTO `owner_payments` (`id`, `user_id`, `bank_name`, `bank_account_number`, `bank_account_holder`, `ewallet_phone`, `qris_image`, `created_at`, `updated_at`) VALUES
(1, 2, 'Mandiri', '0987654321', 'Meitaa', '1234567890', 'qris/7HZKqhz7d0fKQgtzSAdLHzB97RwS5m9TRX6wIZcI.jpg', '2026-02-05 17:24:45', '2026-02-05 18:17:51');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `playgrounds`
--

CREATE TABLE `playgrounds` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `owner_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `price_per_hour` decimal(10,2) NOT NULL,
  `open_time` time NOT NULL,
  `close_time` time NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `type` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `playgrounds`
--

INSERT INTO `playgrounds` (`id`, `owner_id`, `image`, `name`, `description`, `address`, `latitude`, `longitude`, `price_per_hour`, `open_time`, `close_time`, `is_featured`, `type`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 2, 'playgrounds/kMo4hcYDFf7L0QLqqH9i0YN4qFpscQ9fJ8q8GffT.png', 'Hai', 'iyah', 'Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia', 1.1030815, 104.0383696, 100000.00, '07:23:00', '08:23:00', 1, 'indoor', '2026-02-05 17:24:11', '2026-02-05 17:25:37', '2026-02-05 17:25:37'),
(3, 2, 'playgrounds/8chr9BjXE2xudccyPN6w8xSCsW2FPfa1prKB5X78.png', 'dvdv', 'dvsv', 'Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia', 1.1030815, 104.0383696, 100000.00, '07:26:00', '08:26:00', 0, 'Indoor', '2026-02-05 17:26:34', '2026-02-05 17:31:19', '2026-02-05 17:31:19'),
(4, 2, 'playgrounds/cn1OgFODHXSRdeB4aVdJIwtCaMp3wovGDapAnjqE.png', 'Ya', 'Yaaaa', 'Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia', 1.1030815, 104.0383696, 100000.00, '12:00:00', '13:00:00', 0, 'Indoor', '2026-02-05 18:08:05', '2026-02-05 18:08:05', NULL),
(5, 3, 'playgrounds/VS9xFQk3kSx3zjCqyEYPJhGkkPXKPWmfa06cLZv2.jpg', 'Y', 'YYYYYY', 'Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia', 1.1030815, 104.0383696, 110000.00, '13:00:00', '14:00:00', 0, 'Outdoor', '2026-02-05 18:10:22', '2026-02-05 18:10:22', NULL),
(6, 2, 'playgrounds/9hiDXXqsOdEmV0Zh8MTA3ogDZNHIM1bqWJbYfDd6.jpg', 'Ultragirl', 'hai ayok masuk', 'Taman Baloi, Batam Kota, Batam, Riau Islands, Sumatra, 29462, Indonesia', 1.1030815, 104.0383696, 90000.00, '12:00:00', '13:00:00', 0, 'Indoor', '2026-02-05 18:16:56', '2026-02-05 18:17:11', NULL),
(7, 3, 'playgrounds/HWLxKVtum5RpVWXvpS4tkpmGjNg9OYp6McWAmSx8.jpg', 'Wle', 'bvjefkbvjebv', 'Grand Batam Mall, Jl.Pembangunan, Batu Selicin, Lubuk Baja, Batam, Riau Islands, Sumatra, 29444, Indonesia', 1.1353388, 104.0077975, 80000.00, '13:30:00', '14:30:00', 0, 'Outdoor', '2026-02-05 18:19:03', '2026-02-05 18:19:03', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `playground_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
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
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('Ln8PwIQA2U7xzIsqB180gIs9go0nfCN4421V2ElB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM25GZjF3T1lGVjVwejIwY3hxUXZoSlRidE02b3NIRDhKZGxINklIbiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770340481),
('yApbH5KNbPUAqV3MPOtEz3kZ0GD7WUqbKsw0retS', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV0p0SEdWandCZ3RjS05wWkdqS0ZQeHhnMERpM1N3bHdDOW8xR3p2aCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1770336859),
('zDhRh3QV6zRBVe5XLOXndap8zAAtS9OCZ4czqgTZ', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYXlDa2tMTFVncmthMVhZSVBnN1ZJbHN3UjRod1VjTDNaUFIxdk00eSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jdXN0b21lci9ib29raW5ncyI7czo1OiJyb3V0ZSI7czoyMzoiY3VzdG9tZXIuYm9va2luZ3MuaW5kZXgiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo2O30=', 1770340865);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','owner','superadmin') NOT NULL DEFAULT 'customer',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'user', 'user@pg.com', NULL, '$2y$12$/zCTz2rlnf/6DAQoqvxUfOIGoUHKk48fQGrRjdf0E1mUIDsZOIMLu', 'customer', NULL, '2026-02-04 19:53:48', '2026-02-04 22:01:26', NULL),
(2, 'owner', 'owner@pg.com', NULL, '$2y$12$zjIi2Rs4ewYxvL4R8auEHuhkKrGvdTjs3RwVnU/lBpu6Hjm..7oPq', 'owner', NULL, '2026-02-04 19:54:19', '2026-02-04 22:01:26', NULL),
(3, 'superadmin', 'superadmin@pg.com', NULL, '$2y$12$7cI8Rv6RxLslDFAeZZTqiuGo1MtiDiCjGpDMHDd.UhoO3zDz65Hcu', 'superadmin', NULL, '2026-02-04 19:56:05', '2026-02-04 22:01:26', NULL),
(4, 'a', 'a@a', NULL, '$2y$12$e9M.2YFP3Bb0D1zhhi7eQ.zJsjaLOet2ECCQ9.xgwtxUKMX7cb70e', 'customer', NULL, '2026-02-04 20:09:28', '2026-02-04 20:10:43', '2026-02-04 20:10:43'),
(5, 'meita', 'meita@gmail.com', NULL, '$2y$12$pFVvHdVrV68IyWR3p7MpXOrZzuONj9M8cOjIwFPZd.2AW9at6uiou', 'customer', NULL, '2026-02-04 21:51:20', '2026-02-04 22:01:26', NULL),
(6, 'Mei', 'mei@gmail.com', NULL, '$2y$12$wbCBObgiETQg.5dUL1X7I.a4X4.YtP.6dKIMADBG.NTXutGEDTu2u', 'customer', NULL, '2026-02-05 17:43:28', '2026-02-05 17:43:28', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_user_id_created_at_index` (`user_id`,`created_at`),
  ADD KEY `activity_logs_action_index` (`action`);

--
-- Indeks untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_user_id_foreign` (`user_id`),
  ADD KEY `bookings_playground_id_booking_date_index` (`playground_id`,`booking_date`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `owner_payments`
--
ALTER TABLE `owner_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `owner_payments_user_id_unique` (`user_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `playgrounds`
--
ALTER TABLE `playgrounds`
  ADD PRIMARY KEY (`id`),
  ADD KEY `playgrounds_owner_id_foreign` (`owner_id`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_user_id_playground_id_unique` (`user_id`,`playground_id`),
  ADD KEY `reviews_playground_id_foreign` (`playground_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `owner_payments`
--
ALTER TABLE `owner_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `playgrounds`
--
ALTER TABLE `playgrounds`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_playground_id_foreign` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `owner_payments`
--
ALTER TABLE `owner_payments`
  ADD CONSTRAINT `owner_payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `playgrounds`
--
ALTER TABLE `playgrounds`
  ADD CONSTRAINT `playgrounds_owner_id_foreign` FOREIGN KEY (`owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_playground_id_foreign` FOREIGN KEY (`playground_id`) REFERENCES `playgrounds` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
