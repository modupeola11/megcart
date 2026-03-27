-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 29, 2025 at 09:57 AM
-- Server version: 10.6.22-MariaDB-cll-lve-log
-- PHP Version: 8.3.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `megcczjz_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'admin',
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image1` varchar(255) NOT NULL,
  `image2` varchar(255) NOT NULL,
  `image3` varchar(255) NOT NULL,
  `image4` varchar(255) NOT NULL,
  `image5` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `seller_id` int(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` int(11) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `seller_id`, `product_id`, `product_category`, `product_name`, `product_price`, `product_quantity`, `product_image`, `created_at`, `updated_at`) VALUES
(24, 81, 1, 5, 'fashion', 'sneakers', 13, 1, '/images/1748190156.jpg', '2025-07-29 17:01:11', '2025-07-29 17:01:11');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `product_category`, `created_at`, `updated_at`) VALUES
(1, 'fashion', '2025-05-25 15:48:06', '2025-05-25 15:48:06'),
(2, 'Beauty', '2025-05-25 15:48:06', '2025-05-25 15:48:06'),
(3, 'electronics', '2025-05-25 15:49:02', '2025-05-25 15:49:02'),
(4, 'food', '2025-05-25 15:49:02', '2025-05-25 15:49:02'),
(5, 'daily', '2025-05-25 15:49:45', '2025-05-25 15:49:45'),
(6, 'phone', '2025-05-25 15:49:45', '2025-05-25 15:49:45');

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_10_03_155924_add_two_factor_columns_to_users_table', 1),
(5, '2024_10_03_160126_create_personal_access_tokens_table', 1),
(6, '2024_10_03_161923_create_carts_table', 1),
(7, '2024_10_03_162008_create_orders_table', 1),
(8, '2024_10_03_162020_create_products_table', 1),
(9, '2024_10_03_162033_create_categories_table', 1),
(10, '2024_10_29_110305_banners', 1),
(11, '2024_11_19_111341_create_payments_table', 1),
(12, '2024_11_23_235828_create_admins_table', 1),
(13, '2024_11_23_235848_create_sellers_table', 1),
(14, '2025_07_05_161852_wallets', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `seller_id` int(255) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` int(11) NOT NULL,
  `product_quantity` int(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `bus_stop` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `delivery_status` varchar(255) NOT NULL DEFAULT 'processing',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `seller_id`, `product_id`, `product_category`, `product_name`, `product_price`, `product_quantity`, `product_image`, `name`, `email`, `phone`, `country`, `state`, `city`, `bus_stop`, `contact`, `payment_status`, `delivery_status`, `created_at`, `updated_at`) VALUES
(1, 56, 0, 2, 'fashion', 'sneakers', 13, 2, '/images/1748190156.jpg', 'ddd', 'hfjf@gmail.com', 'ffdd', 'hhhdd', 'hhhhff', 'hdhhd', 'jkjdjdjdj', 'hhdhddhd', 'pending', 'completed', '2025-07-25 23:29:11', '2025-07-25 23:29:11'),
(2, 56, 0, 3, 'fashion', 'sneakers', 6774, 3, '/images/1748190178.jpg', 'ddd', 'hfjf@gmail.com', 'ffdd', 'hhhdd', 'hhhhff', 'hdhhd', 'jkjdjdjdj', 'hhdhddhd', 'pending', 'processing', '2025-07-25 23:29:11', '2025-07-25 23:29:11'),
(3, 56, 0, 2, 'fashion', 'sneakers', 13, 2, '/images/1748190156.jpg', 'ddd', 'hfjf@gmail.com', 'ffdd', 'hhhdd', 'hhhhff', 'hdhhd', 'jkjdjdjdj', 'hhdhddhd', 'pending', 'completed', '2025-07-25 23:30:42', '2025-07-25 23:30:42'),
(4, 56, 0, 3, 'fashion', 'sneakers', 6774, 3, '/images/1748190178.jpg', 'ddd', 'hfjf@gmail.com', 'ffdd', 'hhhdd', 'hhhhff', 'hdhhd', 'jkjdjdjdj', 'hhdhddhd', 'pending', 'processing', '2025-07-25 23:30:42', '2025-07-25 23:30:42'),
(5, 56, 1, 3, 'fashion', 'sneakers', 6774, 1, '/images/1748190178.jpg', 'ddd', 'hfjf@gmail.com', '09063918851', 'Nigeria', 'jkjkjkjk', 'jkjkjjkjk', 'hfhf', 'jkjdjdjdj', 'paid', 'processing', '2025-07-26 00:37:28', '2025-07-26 00:37:28'),
(6, 56, 1, 3, 'fashion', 'sneakers', 6774, 1, '/images/1748190178.jpg', 'ddd', 'hfjf@gmail.com', '09063918851', 'Nigeria', 'jkjkjkjk', 'jkjkjjkjk', 'hfhf', 'jkjdjdjdj', 'paid', 'processing', '2025-07-26 00:39:59', '2025-07-26 00:39:59'),
(7, 56, 1, 3, 'fashion', 'sneakers', 6774, 1, '/images/1748190178.jpg', 'ddd', 'hfjf@gmail.com', '09063918851', 'Nigeria', 'jkjkjkjk', 'jkjkjjkjk', 'hfhf', 'jkjdjdjdj', 'paid', 'processing', '2025-07-26 00:42:23', '2025-07-26 00:42:23');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_id` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` varchar(255) NOT NULL,
  `amount` varchar(255) NOT NULL,
  `currency` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `seller_id` int(11) NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` varchar(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `seller_id`, `product_category`, `product_name`, `product_price`, `product_image`, `product_description`, `created_at`, `updated_at`) VALUES
(1, 1, 'fashion', 'sneakers', '67899', '/images/1748188734.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing.</p>', '2025-05-25 14:58:54', '2025-05-25 14:58:54'),
(2, 1, 'fashion', 'sneakers', '13', '/images/1748190156.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:22:36', '2025-05-25 15:22:36'),
(3, 1, 'fashion', 'sneakers', '6774', '/images/1748190178.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:22:58', '2025-05-25 15:22:58'),
(4, 1, 'fashion', 'sneakers', '65455', '/images/1748190200.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:23:20', '2025-05-25 15:23:20'),
(5, 1, 'electronics', 'Television1', '677', '/images/1748190223.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:23:43', '2025-05-25 15:23:43'),
(6, 1, 'electronics', 'Television1', '78899', '/images/1748190246.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:24:06', '2025-05-25 15:24:06'),
(7, 1, 'fashion', 'Television1', '67789', '/images/1748190274.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:24:34', '2025-05-25 15:24:34'),
(8, 1, 'phone', 'iphone pro max', '7890', '/images/1748190315.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:25:15', '2025-05-25 15:25:15'),
(9, 1, 'phone', 'Television101', '4567', '/images/1748190344.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:25:44', '2025-05-25 15:25:44'),
(10, 1, 'food', 'vegetables', '64744', '/images/1748190373.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:26:13', '2025-05-25 15:26:13'),
(11, 1, 'food', 'vegetables', '33323', '/images/1748190405.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:26:45', '2025-05-25 15:26:45'),
(12, 1, 'food', 'vegetables', '44400', '/images/1748190434.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:27:14', '2025-05-25 15:27:14'),
(13, 1, 'Beauty', 'Canvas', '40000', '/images/1748190469.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:27:49', '2025-05-25 15:27:49'),
(14, 1, 'Beauty', 'Canvas', '55666', '/images/1748190495.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:28:15', '2025-05-25 15:28:15'),
(15, 1, 'Beauty', 'Canvas', '78999', '/images/1748190524.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:28:44', '2025-05-25 15:28:44'),
(16, 1, 'electronics', 'Television1', '45000', '/images/1748190629.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:30:29', '2025-05-25 15:30:29'),
(17, 1, 'Beauty', 'Canvas', '67000', '/images/1748190660.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:31:00', '2025-05-25 15:31:00'),
(18, 1, 'Beauty', 'Canvas', '30000', '/images/1748190742.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:32:22', '2025-05-25 15:32:22'),
(19, 1, 'Beauty', 'Canvas', '2000', '/images/1748190774.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:32:54', '2025-05-25 15:32:54'),
(20, 1, 'electronics', 'Television', '333333', '/images/1748190815.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:33:35', '2025-05-25 15:33:35'),
(21, 1, 'phone', 'iphone pro max', '3322', '/images/1748190882.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:34:42', '2025-05-25 15:34:42'),
(22, 1, 'phone', 'iphone pro max', '3322', '/images/1748190948.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:35:48', '2025-05-25 15:35:48'),
(23, 1, 'phone', 'iphone pro max', '3322', '/images/1748190961.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:36:01', '2025-05-25 15:36:01'),
(24, 1, 'electronics', 'Television1', '222222', '/images/1748191036.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:37:16', '2025-05-25 15:37:16'),
(25, 1, 'electronics', 'Television', '100000', '/images/1748191064.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:37:44', '2025-05-25 15:37:44'),
(26, 1, 'fashion', 'sneakers', '677382', '/images/1748191129.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:38:49', '2025-05-25 15:38:49'),
(27, 1, 'fashion', 'Canvas', '3221', '/images/1748191156.jpg', '<p><strong>Fashion</strong> is a term used interchangeably to describe the creation of <a href=\"https://en.wikipedia.org/wiki/Clothing\">clothing</a>, <a href=\"https://en.wikipedia.org/wiki/Footwear\">footwear</a>, <a href=\"https://en.wikipedia.org/wiki/Fashion_accessory\">accessories</a>, <a href=\"https://en.wikipedia.org/wiki/Cosmetics\">cosmetics</a>, and <a href=\"https://en.wikipedia.org/wiki/Jewellery\">jewellery</a> of different cultural <a href=\"https://en.wikipedia.org/wiki/Aesthetics\">aesthetics</a> and their mix and match into <a href=\"https://en.wikipedia.org/wiki/Clothing\">outfits</a> that depict distinctive ways of dressing (<a href=\"https://en.wikipedia.org/wiki/Style_(visual_arts)\">styles</a> and</p>', '2025-05-25 15:39:16', '2025-05-25 15:39:16'),
(28, 1, 'daily', 'hghghghhg', '789', '/images/1748193704.jpg', '<p>chhjhjxcjhjjfjkdfjkdfjkkjsjkskkks</p>', '2025-05-25 16:21:44', '2025-05-25 16:21:44'),
(29, 1, 'fashion', 'hjhhjjjf', '1234', '/images/1748350687.png', '<p>the is very good</p>', '2025-05-27 11:58:08', '2025-05-27 11:58:08'),
(30, 1, 'fashion', 'Canvas', '45000', '/images/1748350724.png', '<p>sddfdfdfdf</p>', '2025-05-27 11:58:44', '2025-05-27 11:58:44'),
(31, 1, 'fashion', 'sneakers', '556775', '/images/1748350750.png', '<p>dfffddfsds</p>', '2025-05-27 11:59:10', '2025-05-27 11:59:10'),
(32, 1, 'Beauty', 'Cherry', '400030', '/images/1748352383.png', '<p>ccffff</p>', '2025-05-27 12:26:23', '2025-05-27 12:26:23'),
(33, 1, 'Beauty', 'Mango', '456', '/images/1748352422.png', '<p>jdjdjdjjdjjd</p><p>jfjjf</p>', '2025-05-27 12:27:02', '2025-05-27 12:27:02'),
(34, 1, 'Beauty', 'Strawberry', '43222', '/images/1748352476.png', '<p>mjhdfjjdfjdf</p><p>jhhhd</p><p>jjhdjdjjd</p>', '2025-05-27 12:27:56', '2025-05-27 12:27:56'),
(38, 1, 'Beauty', 'vegetables', '1000', '/images/1748353125.png', '<p>gyujjgjkjjkbjmjmjkjkbjhujk</p>', '2025-05-27 12:38:45', '2025-05-27 12:38:45'),
(39, 1, 'Beauty', 'Da', '67888', '/images/1748353188.png', '<p>hfyjfyffyfvjvyvyjfyjguguiiugiuiuiui</p>', '2025-05-27 12:39:48', '2025-05-27 12:39:48'),
(36, 1, 'Beauty', 'vegetables', '1000', '/images/1748352593.png', '<p>Fruits are the mature ovary or ovaries of one or more flowers. They are found in three main anatomical categories: aggregate fruits, multiple fruits, and simple fruits. Fruitlike structures may develop directly from the seed itself rather than the ovary, such as a fleshy aril or sarcotesta.</p>', '2025-05-27 12:29:53', '2025-05-27 12:29:53');

-- --------------------------------------------------------

--
-- Table structure for table `saved`
--

CREATE TABLE `saved` (
  `id` int(255) NOT NULL,
  `user_id` int(255) NOT NULL,
  `seller_id` int(255) NOT NULL,
  `product_id` int(255) NOT NULL,
  `product_category` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` int(255) NOT NULL,
  `product_quantity` int(255) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `saved`
--

INSERT INTO `saved` (`id`, `user_id`, `seller_id`, `product_id`, `product_category`, `product_name`, `product_price`, `product_quantity`, `product_image`, `created_at`, `updated_at`) VALUES
(3, 62, 1, 1, 'fashion', 'sneakers', 67899, 1, '/images/1748188734.jpg', '2025-07-29 15:14:06', '2025-07-29 15:14:06'),
(2, 56, 1, 31, 'fashion', 'sneakers', 556775, 1, '/images/1748350750.png', '2025-07-28 22:54:21', '2025-07-28 22:54:21'),
(4, 81, 1, 1, 'fashion', 'sneakers', 67899, 1, '/images/1748188734.jpg', '2025-07-29 17:00:58', '2025-07-29 17:00:58'),
(5, 81, 1, 2, 'fashion', 'sneakers', 13, 1, '/images/1748190156.jpg', '2025-07-29 17:01:02', '2025-07-29 17:01:02');

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

CREATE TABLE `sellers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'seller',
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `sellers`
--

INSERT INTO `sellers` (`id`, `name`, `email`, `email_verified_at`, `password`, `type`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(23, 'TxKbxfSPgwWTPmf', 'lambjenny591419@yahoo.com', NULL, '$2y$12$162kR4gB0Fn.ay1H2xsK2eigAztt98aUeWO5Lw9Adm3.BfYnEd66K', 'seller', NULL, NULL, NULL, '2025-07-26 19:37:41', '2025-07-26 19:37:41'),
(22, 'PbXfmHXy', 'tikohiqo518@gmail.com', NULL, '$2y$12$QS.fwP9I6/562u7cGi4Op.97e6naCRMf2KfOApDjRruhywhymO/9G', 'seller', NULL, NULL, NULL, '2025-07-25 04:24:52', '2025-07-25 04:24:52'),
(21, 'hnNLWeYt', 'semtranpu6@gmail.com', NULL, '$2y$12$qde4wgrZ7KLjAUF4bYnXKeThtZWV9d985JryjN86FVm3mL8qU2yP2', 'seller', NULL, NULL, NULL, '2025-07-23 15:45:36', '2025-07-23 15:45:36'),
(20, 'KfZdPYdTyZjE', 'alisonfrey903047@yahoo.com', NULL, '$2y$12$EEKCER3JpqAC/nF1yBOaFekXHAkWOs89URYwPAlUHJn3CmbGUQawK', 'seller', NULL, NULL, NULL, '2025-07-23 10:17:15', '2025-07-23 10:17:15'),
(19, 'vopXmfAsQ', 'apafuvidi46@gmail.com', NULL, '$2y$12$4vJ9ZfK2reYl2UIKmk7eY.VRf1aTtD1uvp6qHylz5vk.xjKYoOUs2', 'seller', NULL, NULL, NULL, '2025-07-23 05:06:27', '2025-07-23 05:06:27'),
(1, 'Solomon Gbenga Aiyede', 'solomonaiyede@gmail.com', '2025-07-22 22:42:57', '$2y$12$2DoRBrSdXL98S2JDCxniceXOt0Mn863DHoGhSP09ZKYFD6wBvhlFC', 'seller', NULL, NULL, NULL, '2025-07-22 19:51:33', '2025-07-22 19:51:33'),
(24, 'anderKfVbeDAY', 'kgaeb2@gmail.com', NULL, '$2y$12$fDUkWGjtL4V230XnX2nND.R36L6L8YFzTuOQ.VYy9YmBQS/HfMo2q', 'seller', NULL, NULL, NULL, '2025-07-27 12:09:13', '2025-07-27 12:09:13'),
(25, 'IVrXmqhu', 'adupamana672@gmail.com', NULL, '$2y$12$sAbrZNxrPmqi1tzAnHk84eBRYGsO.LiOYaEjun4ynUIgGid3sg4gS', 'seller', NULL, NULL, NULL, '2025-07-27 18:24:07', '2025-07-27 18:24:07'),
(26, 'gOMiudcLrFWr', 'spiritlegu@gmail.com', NULL, '$2y$12$d05Os5MuItyO9sK/Q9slou5b6j7xBQu9TO0YClwf06fIjdkQsalSm', 'seller', NULL, NULL, NULL, '2025-07-27 19:19:55', '2025-07-27 19:19:55'),
(27, 'qsEvQAtqvLAc', 'abelcxc90@gmail.com', NULL, '$2y$12$h2wLdTc5ACUg2w6Oq2vmh.3FcqylixbCDjwBzpbvMpX9yBbJr.Gz2', 'seller', NULL, NULL, NULL, '2025-07-27 20:14:36', '2025-07-27 20:14:36'),
(28, 'nAjRSDZfVARE', 'mukoyiruba34@gmail.com', NULL, '$2y$12$xEcI2ZP5Raq4HQR9RlL/xeWk9tJVWRzu1SVlJIteY0GvA3CWky2r6', 'seller', NULL, NULL, NULL, '2025-07-27 21:55:36', '2025-07-27 21:55:36'),
(29, 'EZGqeDCYNZ', 'lygm20@gmail.com', NULL, '$2y$12$rA1oHE/fLLKnKUz8SeuwpOu8KwaE70Lxnh8BTC57kFn7FDstj4tpS', 'seller', NULL, NULL, NULL, '2025-07-28 00:02:07', '2025-07-28 00:02:07'),
(30, 'ZFfDLnLKomliOl', 'danielseldven@gmail.com', NULL, '$2y$12$aCsqwsWEo1IS21dJstAba.j50E4/K0mZLr1eWv6eiCe/9YFCMESFa', 'seller', NULL, NULL, NULL, '2025-07-28 15:01:42', '2025-07-28 15:01:42'),
(31, 'HWherOclKqgUDuO', 'manndastin1987@gmail.com', NULL, '$2y$12$mLKRiEOtWxAe6Vp7tFcFjuu5P5s4.h9VdFl1z0Dz.Q3nRXekUiSnm', 'seller', NULL, NULL, NULL, '2025-07-28 17:32:23', '2025-07-28 17:32:23'),
(32, 'eraqZrwOyT', 'ojimigebiri75@gmail.com', NULL, '$2y$12$A7CL/4fP9q1FXmQMuqnrdeKF8nePPQ29HvUk/F5YCUzdV7fmpvuoe', 'seller', NULL, NULL, NULL, '2025-07-29 11:28:34', '2025-07-29 11:28:34');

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
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('HwvJWJ9GfURpW9oTSCDOmcBucIH9T2lqLhsOEG9a', NULL, '198.235.24.41', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiUUNvRHpWU2pYUVNocGFVdDZvSGpjQ1VzTzg2NFk4NXRrMDVrNTRKWiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjQ6Imh0dHBzOi8vbWFpbC5tZWdjYXJ0LmNvbSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1753795112),
('GWThOlN0XHdycoywGmEAR6br1x6bzkRHf9tx51US', NULL, '49.232.151.112', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidXZCNWFhallHQ3FDNUtYWTRFUjE4OVBkVDVqVmpsVUhpc2JyZzBzZCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753795431),
('nnakCTFpNchjB65Om6v9o70KLThXdeAyTSwrhlTi', NULL, '147.185.132.51', 'Hello from Palo Alto Networks, find out more about our scans in https://docs-cortex.paloaltonetworks.com/r/1/Cortex-Xpanse/Scanning-activity', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRjJ5OGJpZVJoQjM4Q2lmWFFNOHhVdUxmSThoUjJnNEJRa3M1MnVSbSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753795871),
('1VOZV9oJc2veFYBB6A46L5vRfezqRNj1iAuM0DNE', NULL, '52.167.144.225', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWFRKRGltNGl5VGtnempWTzF3WmJMM3YzVktZczVkTzZUN2x0N0cwTyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753788845),
('GOBvYDS22ytAXK2T21YEqTJ95iJfOfkCsgK9FpJh', NULL, '52.167.144.225', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiclMydThHQ2NTUjVPbWN0alZSY1NINkgxeDJiUzZqZnJMb21wOVQ2WSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL2NhcnQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753788846),
('FjOeN8A1QTOYHww2OlK3JXpFsgTknMY7LJur3ZDP', NULL, '52.167.144.225', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZnVtRWZDS3Nld25sN1ljZkROYjFack8yWkdpZ0cyM2FpN3dVZ3FKbCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753788847),
('CWYYllRhopucgMDveaMECvLE8hhSvn7gBdMI4JIa', NULL, '40.77.167.37', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoidTlEYmJVR0tSNjN0OHdhMUpIQm5zUFdVQVhTWEc1cFdqQ0lpWHNkUiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753788848),
('DLPhLQ9mTr4jwDxj7fTtbpKj39SKMvIz5FXwkwM0', NULL, '157.55.39.192', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiaGhEZnVOQ1lvc052elUxNkswVlVEM1lqQ1FERWZDdjZoVndIeDZPMiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL2FsbF9wcm9kdWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753788849),
('2JpbGRWH5mo9g2QIqtkc1Q73kDI18Eq74KHKs5dM', NULL, '40.77.167.37', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkRNZkZsODl2WHRLb0w5elFvdkZZeXkwcGZJZG1haGVzbWxlcUNHeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753788849),
('OIKuVi9Keb2tnSqTGgQivEPY79oDK6Br0CC1sM12', NULL, '52.167.144.225', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN3prY3c2STZUTFlaRjdaZk9Nd25YN1R0Zk44MUhVZkcyYzU2clZOUyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjg6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL2NhcnQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753788854),
('FH8mh2G31Vhz40gBAEDFkuZwAxx54AMOtexJukWB', NULL, '157.55.39.192', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRjhQMHNqM2h1VkhpaExuUzJmNkN3c2F5YWw5Z2V0UERPQTdiZjdoNyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL2FsbF9wcm9kdWN0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753788858),
('v9sVpHiET7XcanP4rOX9kY6Zo7z0sqQorVHIhELr', NULL, '102.88.111.118', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVUZiNlQ3ekY3VDYxYlNkV1hPQmN1N1RVRm5MeXB0dXlpb0ltd1NnWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vbWVnY2FydC5jb20vdXNlci9yZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1753793738),
('udS52P1TxS5QrRkfbyH6AJuvZ0pEx23aKQn2ABg8', NULL, '51.68.111.245', 'Mozilla/5.0 (compatible; MJ12bot/v2.0.2; http://mj12bot.com/)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiTDh2SzhhYXUxZFdDM2pjdDZZYlZUbU5tRXBkdXVTNGpFRUJMenVTWSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHBzOi8vbWVnY2FydC5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753790915),
('3ol4vYkdBdixnqmKO1FrH4DxVCrqpoAcFBhzeQ2Z', NULL, '43.154.140.188', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMTlidWxqU2pNdmdzenc3eVNaM2pTM3NQMmVIVDRTVjhTcE1qT2JUZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753791040),
('VAicDjmydJCyCDGep1deP928oNm4z4C9YhadkkD8', NULL, '46.228.199.158', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.114 Safari/537.36 Edg/91.0.864.54', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiMFpEdXRyM1NjVGJUdnNWdHBLRE01NDJDVmUzRFAzMVZEYWRCektMQyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MTk6Imh0dHBzOi8vbWVnY2FydC5jb20iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753791780),
('13tkr3boNRQrnvQ1BtJJLbD3lWpUylQ8h0B2XZUL', NULL, '40.77.167.43', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYjM2NEJ6UG42ckRhOHVpMWZSMXltYjZ0ejJtRkFscGpta2tSQWlQUCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3Byb2R1Y3QtZGV0YWlsLzM0Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753792301),
('QwMDBhcv3tNpszDFBiJRKdL01Rsv2MxvItDwiGw1', NULL, '40.77.167.70', 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm) Chrome/116.0.1938.76 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZFNROXhrdm05eUpqc041YW90QTlJTHdHbE1oWEo3WjQwc054WTVwOSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvcmVnaXN0ZXIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753792551),
('fgJXm3eWbKR8KXK1TD7xtxONpStaVL7YNIBCe3Jg', NULL, '66.249.65.200', 'Mozilla/5.0 (Linux; Android 6.0.1; Nexus 5X Build/MMB29P) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.7204.157 Mobile Safari/537.36 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiakI4VHZ5Q2ttYm0yck1xRHVnY1pZM3lrZWFYYjRFM09YVmdSTTNDeCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vbWVnY2FydC5jb20vdXNlci9yZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1753792906),
('ive56dVdpreNhaOH7wFpRLELSfOZvOqtlXNbbPDs', NULL, '102.91.105.171', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoidjE4eXM0WWVDd2dsOXB2NjV6VVp1c0lBUE5Oa0pxZHd0eGZpSGFaSyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3Byb2R1Y3QtZGV0YWlsLzE2Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MToibG9naW5fdXNlcl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjgxO30=', 1753794166),
('oeLe2sjcwUeeYvuiDZ2zfZP36X5CUuwkgvb4pcOZ', NULL, '196.49.26.134', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/28.0 Chrome/130.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYzJTMGx1V3dsQ21URFBDbXZhUmhSb0tNMDNzdkJiS2htTFlPUERzTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753793870),
('vWOZEUl6KBKHTFizxvZVBt2pKy0vNhtSncgX6X4X', NULL, '142.250.32.40', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVXlYNVc2c3hDcEZSMnpNaE50QWRaU1VsTDlOb3hYYkNtaG5SbUc4NyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3RyYWNrIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753793950),
('SzPSke4gVCMYcnw46r6Wa45VmI0K2tQgeK5FqRdm', NULL, '142.250.32.40', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiOUVKRHNDdlFrbW1PNUZQWU5MRkJCY3pFNGdIZnhDWEJIbnBkY3BsNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753793951),
('mta4z0FEllfYPGA7GZG0ukOF16h6a3qBOCjylbcx', NULL, '196.49.26.134', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/135.0.0.0 Mobile Safari/537.36 OPR/89.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiV3hEMmJCd2JteTNLUkpXTU8zdlhpejBaTjJ3OE93Q0xjdlZ0Y0lZTSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3NlbGxlci9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1753793954),
('QrstJZuh8sUjdRRTzJPa2GDULRvwhIIHp37nXvLT', NULL, '142.250.32.40', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQ0FCWkpLVXREM3ZPRTNmT1RZT2w4RllsU3pCcnh0QU9QV3RrSXdGeSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvaG9tZSI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1753793960),
('CvkvvYz11o4fEeE8mZN8zfwkaXdIO6MKFPY1pcep', NULL, '142.250.32.40', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiVHR6SEdHTVhYYlhreldud1ZsU1E0RjlGbGx0djVlelJPU3p5NVo1ZiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753793960),
('fO2OtclXnGng6b9Q6Hu3C9cy6eJUN6NuaIYRfgRV', NULL, '142.250.32.32', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiYXdKc3AxY2E2eDRFRmlXdW1BSTNLWThneTBRcmhUTm80cnRJWWszaSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3NhdmVkIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1753794071),
('hmy4TVKsUm0EGDSHddy2gUr3VxQVf4oMkR63LHER', NULL, '142.250.32.40', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Mobile Safari/537.36 (compatible; Google-Read-Aloud; +https://support.google.com/webmasters/answer/1061943)', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZXkzV0JnU0RPWldIbWtIeVgxUDdhUVU3NjFnM21XOHdyUGFrMUwwRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHBzOi8vd3d3Lm1lZ2NhcnQuY29tL3VzZXIvbG9naW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1753794072);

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
  `type` varchar(255) NOT NULL DEFAULT 'user',
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `type`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(76, 'znTPpIEnn', 'danielseldven@gmail.com', NULL, '$2y$12$v5.DbCHNib3LASgsHTo6U.KAhjO2RhL1chjctAx7jMDyIR19dAUBS', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-28 15:02:02', '2025-07-28 15:02:02'),
(75, 'GuOGbWWbfgTfc', 'lygm20@gmail.com', NULL, '$2y$12$6uplObCWQXn5ViTVp/R/m.jaUz7GJLU4MLggHeUJ5lqSuE987jow.', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-28 00:02:18', '2025-07-28 00:02:18'),
(74, 'VoOgaowKQntlWq', 'mukoyiruba34@gmail.com', NULL, '$2y$12$hqc180c86.DUcWVIpk8O5uu/70K5HBkG.lI8a9suUhX/q8yFHUg/y', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27 21:55:47', '2025-07-27 21:55:47'),
(73, 'wrqIBVIpUibX', 'abelcxc90@gmail.com', NULL, '$2y$12$8LcBc4jAwuh0RisvrAqb/eLDmrZeqkdSienLrj2IeaJUio3Dq6y6K', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27 20:14:50', '2025-07-27 20:14:50'),
(72, 'itQbGTMCSM', 'spiritlegu@gmail.com', NULL, '$2y$12$gB.pI1gp6XGtrlZ9w3E2huDiSzPNzjTy0RRUIHQ/3treIJvfaKS/K', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27 19:20:08', '2025-07-27 19:20:08'),
(71, 'SimIRBvGrHeWm', 'adupamana672@gmail.com', NULL, '$2y$12$Cl/UPmMNApIUvTGTJfE3.eMV7VQRQdQsouRO3gyeDxtPksJhyvjy2', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27 18:24:18', '2025-07-27 18:24:18'),
(70, 'dNmQRwQIk', 'kgaeb2@gmail.com', NULL, '$2y$12$T8SjSlLDy8css1zDljmq4OnI/B/2OyyH35RKu1k8UdksQGgpxbZiK', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-27 12:09:25', '2025-07-27 12:09:25'),
(69, 'yKbkWicGDiTE', 'lambjenny591419@yahoo.com', NULL, '$2y$12$eacj1xU.p.QwTf6y8uNDsuPJONSYQOXM1SGUfNQcLDB/L3Z311Rmu', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-26 19:37:51', '2025-07-26 19:37:51'),
(68, 'Omorohwovo Perpetual', 'soloperpetual1@gmail.com', NULL, '$2y$12$inKN6ZqvTDqDpj01w5kpsOxOmQ84XORiUBn1oCBoOvYI/QvqgdzKm', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-26 00:58:09', '2025-07-26 00:58:09'),
(66, 'jIlsoaWbA', 'tikohiqo518@gmail.com', NULL, '$2y$12$YVZ.WIo10VzQhB/EDcY0OeJJG4hsPc0cIoe46NcAd1lTBBm1G0b46', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-25 04:25:10', '2025-07-25 04:25:10'),
(65, 'UgRUeKNsK', 'semtranpu6@gmail.com', NULL, '$2y$12$hMtnCd.KdPhz.SrNm6J2YuQgg7tc40rkq9AzbNOZEpNH3rCJwuHaq', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-23 15:45:54', '2025-07-23 15:45:54'),
(64, 'cUnAQQsUDfGn', 'alisonfrey903047@yahoo.com', NULL, '$2y$12$dVLQ6trwIhjFMlUFfJCA/uPAIzeniricLi1uMyuWeWH6wZo/eIMGO', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-23 10:17:28', '2025-07-23 10:17:28'),
(63, 'YsnuyrgND', 'apafuvidi46@gmail.com', NULL, '$2y$12$a.NBzwJU3bUj3/EWyLBkJ.LYYsbLVOBT4f/uF/H9n7XkIorEngwfa', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-23 05:06:43', '2025-07-23 05:06:43'),
(62, 'David', 'davidmonebi31711@gmail.com', '2025-07-23 00:25:24', '$2y$12$4Cw1A5ZUOCozK8VHr6A3F.R/FhI/zYw7NmxOR92H/QJnVUf4T1k3m', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-23 00:17:59', '2025-07-23 00:25:24'),
(61, 'XLqfxHDRpV', 'rozamondhw@gmail.com', NULL, '$2y$12$9WV9OgSXoHAX.SqvyNOi7.uqrXT.0kpOVgv5cUqQCrvgCzRrLMP6W', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-22 08:25:16', '2025-07-22 08:25:16'),
(60, 'wiONmbFZGFixv', 'lunadjohf44@gmail.com', NULL, '$2y$12$RbS4CqUFnssBFvMastfBIOsMd1qKICY0t1K/H2UDsYXZUwHlA.TSO', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-21 13:54:06', '2025-07-21 13:54:06'),
(59, 'WipXJpRMoDQRoOs', 'mmebvr4@gmail.com', NULL, '$2y$12$XgXLAw376TDoLmHVOQJfb.bLZf908Q2tQLEHO3MeIjq8qZmJRU02.', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-21 09:29:17', '2025-07-21 09:29:17'),
(58, 'DEkuuUbTRS', 'nezucocamaj85@gmail.com', NULL, '$2y$12$BvM2tNPmso26tjlwiX0uiuBscmmkhchyL2NJ9zG5MShj3YmGjVpDu', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-21 03:16:38', '2025-07-21 03:16:38'),
(67, 'Rufus Oghenenyore Omorohwovo', 'Solonrufus@gmail.com', '2025-07-26 00:42:18', '$2y$12$aZ97h9DNsq.1ei93y5ymLup44SXi8O8FWWHyrtH0HfyzyBALQe2OG', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-26 00:37:06', '2025-07-26 00:42:18'),
(57, 'zSsOZVwBFNvVmfO', 'odumaxoquni657@gmail.com', NULL, '$2y$12$4X0KAGD8U5D7cbFrYfLJsu7QtqlA/8J0E8nstv1FK8B6XP6O0NyFi', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-19 20:42:14', '2025-07-19 20:42:14'),
(56, 'Solomon Gbenga Aiyede', 'solomonaiyede@gmail.com', '2025-07-25 13:13:37', '$2y$12$pcTaKQRWEh4cha7481iYtO62hR72frPN8tPuAmA3U.AuBZoQDzrtG', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-19 19:47:05', '2025-07-19 19:47:05'),
(77, 'UkPuiwePwbS', 'manndastin1987@gmail.com', NULL, '$2y$12$vJacDQJfU8UCV8togpY6Oejx2PGWi3gQcr6Y/Zhoo1HH63WTiQEoy', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-28 17:32:37', '2025-07-28 17:32:37'),
(78, 'sjnQjjcop', 'ojimigebiri75@gmail.com', NULL, '$2y$12$AYSsXBvWQD/0sm..eL3nze025/qVU6m1nMqhNRXxjTvnHyE46Hm..', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-29 11:28:43', '2025-07-29 11:28:43'),
(80, 'Solomon Gbenga Aiyede', 'breetek@gmail.com', NULL, '$2y$12$OmWVfaq2Efp0TbRdbLPpduxymxQNuu.Wtg1ZROoFJMgsEeXjM4bGe', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-29 16:21:26', '2025-07-29 16:21:26'),
(81, 'Muhammad Muhammad', 'mminuwaali@gmail.com', '2025-07-29 16:58:23', '$2y$12$nAQS.AMWy2n2WK765ScoB.VfkkqtcEhCk5H3F1uuihVbPwhnw.xga', 'user', NULL, NULL, NULL, NULL, NULL, NULL, '2025-07-29 16:57:55', '2025-07-29 16:58:23');

-- --------------------------------------------------------

--
-- Table structure for table `wallets`
--

CREATE TABLE `wallets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Dumping data for table `wallets`
--

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `created_at`, `updated_at`) VALUES
(73, 76, 0.00, '2025-07-28 15:02:02', '2025-07-28 15:02:02'),
(72, 75, 0.00, '2025-07-28 00:02:18', '2025-07-28 00:02:18'),
(71, 74, 0.00, '2025-07-27 21:55:47', '2025-07-27 21:55:47'),
(70, 73, 0.00, '2025-07-27 20:14:50', '2025-07-27 20:14:50'),
(69, 72, 0.00, '2025-07-27 19:20:08', '2025-07-27 19:20:08'),
(68, 71, 0.00, '2025-07-27 18:24:18', '2025-07-27 18:24:18'),
(67, 70, 0.00, '2025-07-27 12:09:25', '2025-07-27 12:09:25'),
(66, 69, 0.00, '2025-07-26 19:37:51', '2025-07-26 19:37:51'),
(65, 68, 0.00, '2025-07-26 00:58:09', '2025-07-26 00:58:09'),
(64, 67, 50000.00, '2025-07-26 00:37:06', '2025-07-26 00:55:22'),
(63, 66, 0.00, '2025-07-25 04:25:10', '2025-07-25 04:25:10'),
(62, 65, 0.00, '2025-07-23 15:45:54', '2025-07-23 15:45:54'),
(61, 64, 0.00, '2025-07-23 10:17:28', '2025-07-23 10:17:28'),
(60, 63, 0.00, '2025-07-23 05:06:43', '2025-07-23 05:06:43'),
(59, 62, 0.00, '2025-07-23 00:17:59', '2025-07-23 00:17:59'),
(58, 61, 0.00, '2025-07-22 08:25:16', '2025-07-22 08:25:16'),
(57, 60, 0.00, '2025-07-21 13:54:06', '2025-07-21 13:54:06'),
(56, 59, 0.00, '2025-07-21 09:29:17', '2025-07-21 09:29:17'),
(55, 58, 0.00, '2025-07-21 03:16:38', '2025-07-21 03:16:38'),
(54, 56, 3226.00, '2025-07-19 20:42:14', '2025-07-26 00:42:23'),
(74, 77, 0.00, '2025-07-28 17:32:37', '2025-07-28 17:32:37'),
(75, 78, 0.00, '2025-07-29 11:28:43', '2025-07-29 11:28:43'),
(76, 79, 0.00, '2025-07-29 16:08:45', '2025-07-29 16:08:45'),
(77, 80, 0.00, '2025-07-29 16:21:26', '2025-07-29 16:21:26'),
(78, 81, 1000.00, '2025-07-29 16:57:55', '2025-07-29 17:00:07');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `saved`
--
ALTER TABLE `saved`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sellers_email_unique` (`email`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `wallets`
--
ALTER TABLE `wallets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `wallets_user_id_unique` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `saved`
--
ALTER TABLE `saved`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `wallets`
--
ALTER TABLE `wallets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
