-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 03:27 PM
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
-- Database: `apparel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('bfern-apparel-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:2;', 1797258268),
('bfern-apparel-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1797258268;', 1797258268),
('bfern-apparel-cache-rakib@gmail.com|127.0.0.1', 'i:1;', 1797258273),
('bfern-apparel-cache-rakib@gmail.com|127.0.0.1:timer', 'i:1797258273;', 1797258273);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `company` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` varchar(255) NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` smallint(5) UNSIGNED NOT NULL,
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
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`migration`, `batch`) VALUES
('0001_01_01_000000_create_users_table', 1),
('0001_01_01_000001_create_cache_table', 1),
('0001_01_01_000002_create_jobs_table', 1),
('2026_10_16_000001_create_contact_messages_table', 2),
('2026_10_16_045629_add_read_at_to_contact_messages_table', 3),
('2026_10_19_000001_create_team_members_table', 4),
('2026_11_20_170206_make_email_nullable_on_contact_messages_table', 5),
('2026_11_20_170208_add_is_active_to_team_members_table', 5),
('2026_12_10_155259_create_products_table', 6),
('2026_12_10_155301_create_product_images_table', 6),
('2026_12_10_165215_add_cover_image_to_products_table', 7);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `tagline` text NOT NULL,
  `meta_description` text DEFAULT NULL,
  `overview_heading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `highlights` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`highlights`)),
  `specs` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`specs`)),
  `cover_image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `heading`, `tagline`, `meta_description`, `overview_heading`, `description`, `highlights`, `specs`, `cover_image`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Denim', 'denim', 'Denim programs built for volume and consistency', 'From classic five-pocket jeans to trucker jackets and skirts, our denim range covers the washes, fits, and finishes buyers ask for most.', 'Denim apparel for men, women, and children — jeans, jackets, skirts, and shorts across multiple washes, fits, and finishes.', 'Denim that moves across markets', 'Denim is one of the most consistent parts of our apparel business. We handle full programs across men\'s, women\'s, and children\'s categories, from classic five-pocket jeans and shorts to trucker jackets, skirts, and overalls.\n\nOur range covers the finishes buyers rely on — rinse, stone, enzyme, acid, and clean indigo — alongside stretch and rigid constructions in cotton and cotton blends. Each program is checked for consistent wash, fit, and sizing before it moves.\n\nBecause denim travels well and sells across seasons, it is a dependable category for retailers and wholesalers alike. We help partners build assortments that match their market, their price points, and their customer.', '[\"Men\'s, women\'s, and children\'s denim\",\"Multiple washes and finishes\",\"Bottoms, jackets, skirts, and shorts\",\"Rigid and stretch constructions\",\"Authorized brand programs\"]', '[{\"label\":\"Fabrics\",\"value\":\"100% cotton, stretch, cotton blends\"},{\"label\":\"Washes\",\"value\":\"Rinse, stone, enzyme, acid\"},{\"label\":\"Fits\",\"value\":\"Straight, skinny, wide leg, bootcut\"},{\"label\":\"Sizes\",\"value\":\"Full men\'s, women\'s, and kids\' runs\"}]', NULL, 1, 0, '2026-12-10 10:07:59', '2026-12-10 10:07:59'),
(2, 'Sweater', 'sweater', 'Soft knitwear for every season', 'Pullovers, cardigans, and crew necks in cotton, acrylic, and wool blends — finished for comfort and built for repeat programs.', 'Sweaters and knitwear for men, women, and children — pullovers, cardigans, crew necks, and turtlenecks in soft yarn blends.', 'Knitwear that feels as good as it sells', 'Our sweater and knitwear programs cover the silhouettes that anchor a season: crew necks, V-necks, turtlenecks, button-front cardigans, and relaxed pullovers for men, women, and children.\n\nWe work across cotton, acrylic, and wool blends, with gauges and finishes selected for softness, shape retention, and easy care. Ribbed cuffs and hems, jacquard patterns, and simple color-blocking are all part of the range.\n\nSweaters are a category where hand-feel and consistency matter. We focus on both, so partners can build seasonal assortments that look good on the shelf and hold up in the wash.', '[\"Pullovers, cardigans, and turtlenecks\",\"Cotton, acrylic, and wool blends\",\"Men\'s, women\'s, and children\'s sizing\",\"Ribbed trims and jacquard patterns\",\"Seasonal and basics programs\"]', '[{\"label\":\"Yarns\",\"value\":\"Cotton, acrylic, wool blends\"},{\"label\":\"Gauges\",\"value\":\"Fine gauge to chunky knits\"},{\"label\":\"Styles\",\"value\":\"Crew, V-neck, turtleneck, cardigan\"},{\"label\":\"Trims\",\"value\":\"Ribbed cuffs, hems, and collars\"}]', NULL, 1, 1, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(3, 'Knit & Woven', 'knit-woven', 'Knit garments across every category.  Woven garments with structure and finish.', 'Jersey, fleece, rib, and interlock programs for men\'s, women\'s, and children\'s everyday apparel.\r\nShirting, bottoms, dresses, and outerwear in poplin, twill, linen blends, and corduroy.', 'Knit apparel including jersey, fleece, rib, and interlock garments for men, women, and children across everyday categories. Woven apparel including shirting, bottoms, dresses, and outerwear in poplin, twill, linen blends, and corduroy.', 'Knit construction, end to end. Woven programs built on detail', 'Knit is the backbone of everyday apparel. We handle single jersey, double jersey, rib, interlock, and fleece programs spanning t-shirts, polos, activewear, loungewear, and children\'s basics.\r\n\r\nOur knit programs cover the details that define quality: fabric weight, hand-feel, shrinkage control, stitch consistency, and dependable color matching across a run. We work with the constructions that suit each market and price point.\r\n\r\nWhether the need is a core basics program or a seasonal drop, knit garments give partners flexibility in styling, decoration, and fit across men\'s, women\'s, and children\'s lines.\r\nWoven garments bring structure to an assortment. Our programs cover button-down shirting, trousers, shorts, dresses, jumpsuits, and lightweight outerwear for men, women, and children.\r\n\r\nWe work across cotton poplin, twill, linen blends, corduroy, and other woven fabrics, with attention to seams, collars, closures, and finishing. Pattern accuracy and consistent grading are central to every program.\r\n\r\nWoven construction rewards good manufacturing, and that is where our experience shows. Partners rely on us for pieces that hold their shape, sit well, and stand up to everyday wear.', '[\"Single and double jersey\",\"Rib, interlock, and fleece\",\"T-shirts, polos, and loungewear\",\"Men\'s, women\'s, and children\'s\",\"Core basics and seasonal drops\",\"Shirting, bottoms, dresses, and outerwear\",\"Poplin, twill, linen blends, corduroy\",\"Men\'s, women\'s, and children\'s\",\"Structured cuts and clean finishing\",\"Seasonal and core programs\"]', '[{\"label\":\"Constructions\",\"value\":\"Jersey, rib, interlock, fleece\"},{\"label\":\"Weights\",\"value\":\"Lightweight to heavy fleece\"},{\"label\":\"Finishes\",\"value\":\"Piece dye, yarn dye, prints\"},{\"label\":\"Decoration\",\"value\":\"Screen, embroidery, heat transfer\"},{\"label\":\"Fabrics\",\"value\":\"Poplin, twill, linen blends, corduroy\"},{\"label\":\"Categories\",\"value\":\"Shirts, bottoms, dresses, outerwear\"},{\"label\":\"Details\",\"value\":\"Collars, cuffs, pockets, closures\"},{\"label\":\"Finishing\",\"value\":\"Washed, garment dyed, pressed\"}]', NULL, 1, 2, '2026-12-10 10:08:00', '2026-12-14 08:25:24');

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

CREATE TABLE `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `file` varchar(255) NOT NULL,
  `alt` varchar(255) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `file`, `alt`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'images/products/denim/01.jpg', 'Close-up of denim jeans with zipper fly', 0, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(2, 1, 'images/products/denim/02.jpg', 'Blue denim fabric texture close-up', 1, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(3, 1, 'images/products/denim/03.jpg', 'Blue denim jeans pocket detail', 2, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(4, 1, 'images/products/denim/04.jpg', 'Embroidered patch on denim fabric', 3, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(5, 1, 'images/products/denim/05.jpg', 'Rack of denim jeans in a showroom', 4, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(6, 1, 'images/products/denim/06.jpg', 'Man wearing a blue denim jacket', 5, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(7, 1, 'images/products/denim/denim-1.jpeg', 'Close-up of a Wrangler Riggs Workwear denim label and button', 6, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(8, 1, 'images/products/denim/denim-2.jpeg', 'Back view of rigid Wrangler jeans laid flat', 7, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(9, 1, 'images/products/denim/denim-3.jpeg', 'Stack of folded Wrangler jeans in assorted washes', 8, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(10, 1, 'images/products/denim/denim-4.jpeg', 'Wrangler workwear twill pant waistband with brand label', 9, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(11, 1, 'images/products/denim/denim-5.jpeg', 'Assorted Wrangler jeans stacked to show leather waist patches', 10, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(12, 1, 'images/products/denim/denim-6.jpeg', 'Close-up of a Wrangler Authentics jeans label', 11, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(13, 1, 'images/products/denim/denim-7.jpeg', 'Selection of denim jeans in varied washes laid out', 12, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(14, 1, 'images/products/denim/denim-8.jpeg', 'Brown denim Wrangler label close-up', 13, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(15, 2, 'images/products/sweater/01.jpg', 'Woman wearing a soft gray knit sweater', 0, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(16, 2, 'images/products/sweater/02.jpg', 'Close-up of a gray knit sweater', 1, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(17, 2, 'images/products/sweater/03.jpg', 'Cream knit sweater on a wooden surface', 2, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(18, 2, 'images/products/sweater/04.jpg', 'Close-up of a striped knit sweater', 3, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(19, 2, 'images/products/sweater/05.jpg', 'Person wearing a patterned knit sweater', 4, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(20, 2, 'images/products/sweater/06.jpg', 'Zigzag patterned knitted sweater fabric', 5, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(21, 2, 'images/products/sweater/sweater-1.jpeg', 'Man wearing a dark green ribbed raglan crew-neck sweater', 6, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(22, 2, 'images/products/sweater/sweater-2.jpeg', 'Green ribbed crew-neck sweater flat lay', 7, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(23, 2, 'images/products/sweater/sweater-3.jpeg', 'Close-up of a green ribbed sweater with an Old Navy label', 8, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(24, 2, 'images/products/sweater/sweater-4.jpeg', 'Stack of folded ribbed crew-neck sweaters in assorted colors', 9, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(25, 2, 'images/products/sweater/sweater-5.jpeg', 'Close-up of a cream ribbed sweater with an Old Navy label', 10, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(26, 2, 'images/products/sweater/sweater-6.jpeg', 'Dark green ribbed crew-neck sweater laid flat', 11, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(27, 3, 'images/products/knit/01.jpg', 'Stockinette knit stitch texture', 0, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(28, 3, 'images/products/knit/02.jpg', 'Funnel neck knit collar detail', 1, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(29, 3, 'images/products/knit/03.jpg', 'Knitted fabric texture close-up', 2, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(30, 3, 'images/products/knit/04.jpg', 'Colorful hand-knit wool fabric', 3, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(31, 3, 'images/products/knit/05.jpg', 'Maroon knit fabric detail', 4, '2026-12-10 10:08:00', '2026-12-10 10:08:00'),
(32, 3, 'images/products/knit/06.jpg', 'Folded purple and gray knit sweater', 5, '2026-12-10 10:08:00', '2026-12-10 10:08:00');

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
('0UKmAvwUWFcBsvGjmqOdwwKEKICKQEoEjf9VB271', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0MVhMMWtZMkxSNDZENlpTN2lrOTFhS2tWMUdlRFI0RGoxVTBvMFB5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796066015),
('2iqRsyM5OSilKJqwO9hd8yUSCiHODhFyLsrixLiK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiIwUU5VOHNQaGd1dXltTk9HVU03OFhoV0hUU3ZiTTdVS2xOS1g5dld6IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC9wcm9kdWN0c1wvZGVuaW0iLCJyb3V0ZSI6InByb2R1Y3RzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOltdLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiIzYTE1ZGZkZmY0YWFiYWM2MTUzOWVkMmEzZTNkODMzZWM0N2FiNmMzMWFmOGNjMTIwYzM4MjA0ZjVjZjMyOTc2In0=', 1796475787),
('3Njt4wLtD0r7wxVClufVCYXrsoyZdTLf5SRfMpuX', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI1NklDeVAxdngzeWdoeUxNTHdkWndoTW5iWFhDZThzamJ6aUJhU1lRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwidXJsIjpbXSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiM2ExNWRmZGZmNGFhYmFjNjE1MzllZDJhM2UzZDgzM2VjNDdhYjZjMzFhZjhjYzEyMGMzODIwNGY1Y2YzMjk3NiJ9', 1796931647),
('6eEucBEkkSZPeFm9ULbGZzanw3QNh4i0SgWJU3ec', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMUGVFU2tBcVJ5bWVsVm5QWW82ZDBEQWlCemZaZTR6M0FySVRRbzhVIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC9hZG1pblwvdGVhbSIsInJvdXRlIjoiYWRtaW4udGVhbS5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sInVybCI6W10sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxLCJwYXNzd29yZF9oYXNoX3dlYiI6IjNhMTVkZmRmZjRhYWJhYzYxNTM5ZWQyYTNlM2Q4MzNlYzQ3YWI2YzMxYWY4Y2MxMjBjMzgyMDRmNWNmMzI5NzYifQ==', 1796633993),
('8tV5y5QnKaWz5EXSAc6Knv0queD2zarpdYpN4XQY', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJGZHdYdGpRQkk2ZVA4OXBPc0ZMWVE0QWgyWWdlSUdkSXJVRVhxOGg5IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059475),
('9itXRtiLOPZ4H4B6Nz5z0uyodkS9fUplTGYxluUL', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJHbndUSzNNZlB5NkJYNk1WcmpjVE9ZU0ZtTzNyRFZyV0hyOHBHY3FGIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC9hZG1pblwvcHJvZHVjdHNcLzFcL2dhbGxlcnkiLCJyb3V0ZSI6ImFkbWluLnByb2R1Y3RzLmdhbGxlcnkifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOltdLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiIzYTE1ZGZkZmY0YWFiYWM2MTUzOWVkMmEzZTNkODMzZWM0N2FiNmMzMWFmOGNjMTIwYzM4MjA0ZjVjZjMyOTc2In0=', 1797258421),
('a7M5XsJjbHt9FyIFHqLAxzh3rdQGvbx357b7e8D8', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJuRVRXQ0VCUFFnUTl1cjRXR3NES1JXQTJjRUZVazNQbGN1aWFZN29QIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796065961),
('acgPhQpfBolQWMyq0WLCrfbGlCvLh8y3hNSTvNpu', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJOeUo4ajd2Qmd0aG56R0Z1ekN0SXlqSTRqelEzZEpFUEtXZkFNcFRhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796058876),
('CawaLoStvCkIzyh5c9zTnnDqPd4TChqbDbkbKCLz', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJlam1UWDBPM0tOdU8yNDRTVnpZTTVBZkRvRjlySnRjOWZtT2RFNmd2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059050),
('d3z3dYSzFUsClqPtMsechKNHGx4qnBi5FR4bjqPk', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJrVU5xNHlOSWlmVkJmaWw2Rll2U1pJOVFxTTJhZUJpMzdYdXhNeDdWIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059030),
('dgsojk5s009Ltail8zSV4kFTqZ4zzUJvxsuQMhYW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI0ZWczOEE1SWdneG5kV09oRk9xMEZnVGpnM0JnU3d1QnJzUGRqNmI2IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC90ZWFtIiwicm91dGUiOiJ0ZWFtIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796832978),
('F0AE1Pu3Z07E87zvyN3DYrUaNvWxsbKfVPp4jqi8', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJXZUtqNklYdDRuNEtiS3RaV0JXRHZST0k2bGNNWVZkU1hwV1JqNUp4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796543798),
('fjuYtCNoJaDqXWqCSCL22dXijTJrlXwmstqvv9aT', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJKWnQ5S3FmNzdlQktXNTNiUHhmMTh0SFY2MmJJWGZTVGZDSWhxMXBOIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059840),
('H4PYrRlp3pl2UXUuDTThb8OmnkeS6lV265hDp93B', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI2SjlwR09iRUxhT3hFWkF2bWhSMzBmTlpZdktna05kT0h3T0JEZWlIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796066171),
('j5AHHYpstb2Bd3UNBIcKhtn6Cnc1EKUT36OdNl4v', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0WVBYRUZEaUx1MGpFS3ZLVEFmYWt1Zmg0Z0wyYjRuSnNjWndiemoxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796058915),
('mhUjjmcr6wEzKdtntUEmw34PoJzPqC2cWSfb66y4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI1UWM0S3VWM0tOVE03ekRWejVxcUpYemU4SGZWV0FVVFlrYUQ3NkQxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059199),
('MUlApV3SIuj7xoE1rl4IwAqIwGxUvU5PURCtPj7m', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJ0Yk1pUFQxTFkyWWJaMVJvOHNMZ085OXVBVWlqaE5zMmF3eHZkN2pTIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059655),
('njDUK5rhmHGwTYpaLDRqvio7iBhrXAcAJTtZaety', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJaMHRsUmo2MXdiV0t0a1A5UEt0eVFaUGdTN1kyUjlOYW1iek1UcndKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059397),
('nsvQFXt55O5DDoChUQFmenyJuP1WwP4osN85xBI9', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJETURQWHR1QkRZRVNTUGpOQlFvUkZHaGtsb3E5NXpqUzNxT1FEbkNoIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC90ZWFtIiwicm91dGUiOiJ0ZWFtIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796633935),
('OEceh4TDmPyKWZP2GJNSWiloZz69uYhADUWPbdkx', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJiTHBtek95QU1hR3h3aTVSM3BaeWNybU50cXdqZGZVSFp3Q2RyTGRRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059566),
('PjzvrUBMqFMoufs9npwYBM43MRSSs2TZNLL1cHJq', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJDM1VzcHlWaGNzUk5EakZNWnhFNTU3Z1k4ajBsQmxOYWRHbnl0NjhKIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796066042),
('QC3oC5NbdypFN0jukkuy1rZtWL38kgbLUAUz0nxZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJPbnk5YXVLcGc1MjRsNDFaSG5lbmoybXdUcG0wVENhMmg0b1Z5WVJmIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC9wcm9kdWN0c1wvd292ZW4iLCJyb3V0ZSI6InByb2R1Y3RzLnNob3cifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1796842916),
('rW0MdRgxjD7v0TDRBdHF9wn9uVGDTdh0jSWXlskk', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJDWWJGSFFRcjNoWGlxTW9SRkNyS0I5WHozbFVka3BHVUY0QjVRNkpNIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796066309),
('t65m13Yk8C27Yo3UTioHv2kXzFxOvwXNsR4nfxZO', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJqMGxscEdUMWZuMTN3SmFGQTdJOUx5bHNEUkYxNk55cHlyMHhRR2o4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC9hZG1pblwvYWRtaW5zIiwicm91dGUiOiJhZG1pbi5hZG1pbnMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOltdLCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MSwicGFzc3dvcmRfaGFzaF93ZWIiOiIzYTE1ZGZkZmY0YWFiYWM2MTUzOWVkMmEzZTNkODMzZWM0N2FiNmMzMWFmOGNjMTIwYzM4MjA0ZjVjZjMyOTc2In0=', 1797178624),
('uwKYLaOQorM5uXd942ynsRNYN8TAZZH3tXDXWxCO', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJzUFRBbGtQR1g2bzBoSnh1eGNtQndSMVFseWdoWm5BSVc3STBMSDY1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796059474),
('vG7xMASojfbsnaspiBZmvB1GIQaKLV8zYkPj22OE', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJWNDdGQ3E1TUZ1TTgzbW5xQjBMZEFJSTdrYzNOdWdZRXVta1BvU1l2IiwidXJsIjpbXSwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC9hZG1pblwvYWRtaW5zIiwicm91dGUiOiJhZG1pbi5hZG1pbnMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MiwicGFzc3dvcmRfaGFzaF93ZWIiOiJlOGMwY2QwZmVlMDExNzBlMjJhMjc5MzdmNWRlOThiNzdhMzJlMGZiMzQ5MTUzOTY5YzMyMmQ2YzVkNmI4NzA1In0=', 1797178571),
('yU6hZlQlRn7p7vTWMYUCz4vaqjAzBEMN0z46xwk8', NULL, '127.0.0.1', 'curl/8.21.0', 'eyJfdG9rZW4iOiJHbUZPb01nb1A5NkREdFNDUTE3alVjcnIzWUgyTW9nN3lVZVd5dkRYIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMToyMDAwXC90ZWFtIiwicm91dGUiOiJ0ZWFtIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1796632801);

-- --------------------------------------------------------

--
-- Table structure for table `team_members`
--

CREATE TABLE `team_members` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `team_members`
--

INSERT INTO `team_members` (`id`, `name`, `position`, `photo`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Md. Akmol Hossain Raki', 'QC Staffs', 'akmol-hossain-raki.jpeg', 1, '2026-10-19 00:01:02', '2026-12-07 02:36:06'),
(2, 'Md. Al Shakib', 'QC Staffs', 'al-shakib.jpeg', 1, '2026-10-19 00:01:02', '2026-12-07 02:36:06'),
(3, 'Md. Fazlul Huque (Shopon)', 'QC Staffs', 'fazlul-huque.jpeg', 1, '2026-10-19 00:01:02', '2026-12-07 02:36:07'),
(4, 'Md. Ibrahim', 'QC Staffs', 'ibrahim.jpeg', 1, '2026-10-19 00:01:02', '2026-12-07 02:36:07'),
(5, 'Robiul Islam Hiron', 'QC Staffs', 'robiul-islam-hiron.jpeg', 1, '2026-10-19 00:01:02', '2026-12-07 02:36:08'),
(6, 'Md. Sobuz Mia', 'QC Staffs', 'sobuz-mia.jpeg', 1, '2026-10-19 00:01:02', '2026-12-07 02:36:09'),
(8, 'S.M. Nure Azam', 'QC Staffs', 's-m-nure-azam.jpeg', 1, '2026-11-25 09:29:30', '2026-11-25 09:29:30'),
(9, 'Md. Abdul Kader', 'QC Staffs', 'md-abdul-kader.jpeg', 1, '2026-11-25 09:29:30', '2026-11-25 09:29:30'),
(10, 'Brad Fern', 'President', 'brad-fern.jpg', 0, '2026-11-25 09:34:37', '2026-12-07 02:36:03');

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
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'B.Fern Admin', 'admin@bfernapparel.com', NULL, '$2y$12$m0I.yd1VwAj4EgJ13zjxSOfD3eEXzxib2x8EqGaBsJX4MKAVrSJhG', NULL, '2026-10-16 10:59:37', '2026-10-16 10:59:37');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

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
  ADD PRIMARY KEY (`migration`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_slug_unique` (`slug`);

--
-- Indexes for table `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_images_product_id_foreign` (`product_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `team_members`
--
ALTER TABLE `team_members`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `team_members`
--
ALTER TABLE `team_members`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
