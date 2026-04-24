-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 21 Nov 2025 pada 16.36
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
-- Database: `bongsu_signature`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `image_url`, `created_at`) VALUES
(1, 'Signature Espresso', 'Our premium espresso-based creations crafted with single-origin beans', 'signature-espresso.jpg', '2025-10-28 01:04:15'),
(2, 'Manual Brew', 'Artisanal pour-over and manual brewing methods for coffee connoisseurs', 'manual-brew.jpg', '2025-10-28 01:04:15'),
(3, 'Cold Brew Series', 'Smooth cold brew coffee with unique flavor infusions', 'cold-brew-series.jpg', '2025-10-28 01:04:15'),
(4, 'Coffee Creations', 'Innovative coffee drinks with creative twists', 'coffee-creations.jpg', '2025-10-28 01:04:15'),
(5, 'Traditional Brew', 'Classic Indonesian coffee brewing methods', 'traditional-brew.jpg', '2025-10-28 01:04:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `coffee_menu`
--

CREATE TABLE `coffee_menu` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `is_available` tinyint(1) DEFAULT 1,
  `caffeine_level` enum('low','medium','high') DEFAULT 'medium',
  `preparation_time` int(11) DEFAULT 5,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `coffee_menu`
--

INSERT INTO `coffee_menu` (`id`, `category_id`, `name`, `description`, `price`, `image_url`, `stock`, `is_available`, `caffeine_level`, `preparation_time`, `created_at`) VALUES
(1, 1, 'Bongsu Signature Blend', 'Our house blend with notes of dark chocolate, caramel and citrus', 45000.00, 'bongsu-signature.jpg', 50, 1, 'high', 5, '2025-10-28 01:04:15'),
(2, 1, 'Single Origin Aceh Gayo', 'Premium Arabica from Aceh with floral aroma and clean finish', 52000.00, 'aceh-gayo.jpg', 45, 1, 'high', 6, '2025-10-28 01:04:15'),
(3, 1, 'Toraja Kalosi', 'Earthy and spicy with complex flavor profile from South Sulawesi', 48000.00, 'toraja-kalosi.jpg', 40, 1, 'high', 6, '2025-10-28 01:04:15'),
(4, 1, 'Flores Bajawa', 'Sweet and smooth with hints of tobacco and dark fruit', 49000.00, 'flores-bajawa.jpg', 35, 1, 'medium', 6, '2025-10-28 01:04:15'),
(5, 1, 'Espresso Macchiato', 'Strong espresso \"stained\" with a dollop of steamed milk', 35000.00, 'espresso-macchiato.jpeg', 60, 1, 'high', 4, '2025-10-28 01:04:15'),
(6, 2, 'V60 Pour Over', 'Clean and bright coffee using Japanese pour-over method', 55000.00, 'v60-pour-over.jpg', 30, 1, 'medium', 8, '2025-10-28 01:04:15'),
(7, 2, 'Aeropress', 'Rich and smooth coffee with low acidity and full body', 48000.00, 'aeropress.jpg', 25, 1, 'medium', 7, '2025-10-28 01:04:15'),
(8, 2, 'Syphon Coffee', 'Theatrical brewing method producing clean and aromatic coffee', 65000.00, 'syphon-coffee.jpg', 20, 1, 'medium', 10, '2025-10-28 01:04:15'),
(9, 2, 'French Press', 'Full-bodied coffee with rich oils and deep flavor', 42000.00, 'french-press.jpg', 35, 1, 'medium', 6, '2025-10-28 01:04:15'),
(10, 2, 'Chemex Brew', 'Crystal clear coffee with exceptional clarity and sweetness', 58000.00, 'chemex-brew.jpg', 28, 1, 'medium', 9, '2025-10-28 01:04:15'),
(11, 3, 'Classic Cold Brew', 'Smooth 18-hour cold brewed coffee served over ice', 38000.00, 'classic-cold-brew.jpg', 48, 1, 'medium', 2, '2025-10-28 01:04:15'),
(12, 3, 'Nitrogen Cold Brew', 'Cascading cold brew infused with nitrogen for creamy texture', 55000.00, 'nitrogen-cold-brew.jpg', 32, 1, 'medium', 3, '2025-10-28 01:04:15'),
(13, 3, 'Orange Infused Cold Brew', 'Cold brew infused with fresh orange zest and cinnamon', 45000.00, 'orange-cold-brew.jpg', 40, 1, 'medium', 4, '2025-10-28 01:04:15'),
(14, 3, 'Coconut Cold Brew', 'Tropical cold brew with fresh coconut water and pulp', 42000.00, 'coconut-cold-brew.jpg', 44, 1, 'medium', 3, '2025-10-28 01:04:15'),
(15, 3, 'Vanilla Bean Cold Brew', 'Sweet vanilla infused cold brew with creamy finish', 46000.00, 'vanilla-cold-brew.jpg', 38, 1, 'medium', 3, '2025-10-28 01:04:15'),
(16, 4, 'Sea Salt Caramel Cloud', 'Espresso with sea salt caramel and cloud-like milk foam', 52000.00, 'sea-salt-caramel.jpg', 41, 1, 'medium', 7, '2025-10-28 01:04:15'),
(17, 4, 'Matcha Espresso Fusion', 'Layered matcha green tea and espresso with creamy texture', 48000.00, 'matcha-espresso.jpg', 33, 1, 'medium', 6, '2025-10-28 01:04:15'),
(18, 4, 'Hazelnut Praline Latte', 'Rich hazelnut praline sauce with single-origin espresso', 49000.00, 'hazelnut-praline.jpg', 44, 1, 'medium', 6, '2025-10-28 01:04:15'),
(19, 4, 'Cinnamon Dolce Latte', 'Warm cinnamon spice with brown sugar and espresso', 45000.00, 'cinnamon-dolce.jpg', 44, 1, 'medium', 5, '2025-10-28 01:04:15'),
(20, 4, 'Black Sesame Latte', 'Unique Asian-inspired latte with roasted black sesame', 52000.00, 'black-sesame-latte.jpg', 27, 1, 'medium', 7, '2025-10-28 01:04:15'),
(21, 4, 'Pandan Coconut Latte', 'Tropical pandan aroma with coconut milk and espresso', 47000.00, 'pandan-coconut.jpg', 37, 1, 'medium', 6, '2025-10-28 01:04:15'),
(22, 5, 'Kopi Tubruk', 'Traditional Indonesian coffee with coarse grounds', 25000.00, 'kopi-tubruk.jpg', 60, 1, 'high', 4, '2025-10-28 01:04:15'),
(23, 5, 'Kopi Jahe', 'Indonesian coffee with fresh ginger and palm sugar', 32000.00, 'kopi-jahe.jpg', 45, 1, 'medium', 5, '2025-10-28 01:04:15'),
(24, 5, 'Kopi Susu Gula Aren', 'Coffee with fresh milk and coconut palm sugar', 35000.00, 'kopi-susu-aren.jpg', 52, 1, 'medium', 5, '2025-10-28 01:04:15'),
(25, 5, 'Kopi Rempah', 'Spiced coffee with cinnamon, clove and cardamom', 38000.00, 'kopi-rempah.jpeg', 40, 1, 'medium', 6, '2025-10-28 01:04:15'),
(26, 5, 'Kopi Luwak', 'Premium civet coffee with smooth and complex flavor', 120000.00, 'kopi-luwak.jpg', 15, 1, 'medium', 7, '2025-10-28 01:04:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `coffee_shop_settings`
--

CREATE TABLE `coffee_shop_settings` (
  `id` int(11) NOT NULL DEFAULT 1,
  `shop_name` varchar(255) NOT NULL DEFAULT 'Bongsu Coffee',
  `contact_email` varchar(255) NOT NULL DEFAULT 'hello@bongsu.com',
  `contact_phone` varchar(50) NOT NULL DEFAULT '+62 21 1234 5678',
  `address` text NOT NULL DEFAULT 'Jl. Coffee Excellence No. 123, Jakarta Selatan',
  `opening_time` time NOT NULL DEFAULT '07:00:00',
  `closing_time` time NOT NULL DEFAULT '22:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `coffee_shop_settings`
--

INSERT INTO `coffee_shop_settings` (`id`, `shop_name`, `contact_email`, `contact_phone`, `address`, `opening_time`, `closing_time`) VALUES
(1, 'Bongsu Coffee', 'hello@bongsu.com', '+62 21 1234 5678', 'Jl. Coffee Excellence No. 123, Jakarta Selatan', '07:00:00', '22:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_number` varchar(20) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `order_type` enum('dine_in','takeaway') DEFAULT 'dine_in',
  `table_number` varchar(10) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_amount`, `status`, `order_type`, `table_number`, `notes`, `created_at`) VALUES
(1, 2, 'BONGSU20251104024515', 52000.00, 'confirmed', 'dine_in', '', '', '2025-11-04 01:45:15'),
(2, 2, 'BONGSU20251104030444', 48000.00, 'processing', 'dine_in', '', '', '2025-11-04 02:04:44'),
(3, 2, 'BONGSU20251106054241', 45000.00, 'pending', 'dine_in', '', '', '2025-11-06 04:42:41'),
(4, 2, 'BONGSU20251106054354', 45000.00, 'pending', 'dine_in', '', '', '2025-11-06 04:43:54'),
(5, 2, 'BONGSU20251111015105', 45000.00, 'pending', 'dine_in', '', '', '2025-11-11 00:51:05'),
(6, 2, 'BONGSU20251111015148', 52000.00, 'pending', 'dine_in', '', '', '2025-11-11 00:51:48'),
(7, 2, 'BONGSU20251111021640', 52000.00, 'pending', 'dine_in', '', '', '2025-11-11 01:16:40'),
(8, 2, 'BONGSU20251111022801', 47000.00, 'pending', 'dine_in', '', '', '2025-11-11 01:28:01'),
(9, 2, 'BONGSU20251111024040', 52000.00, 'pending', 'dine_in', '', '', '2025-11-11 01:40:40'),
(10, 2, 'BONGSU20251111030943', 46800.00, 'pending', 'dine_in', '', '', '2025-11-11 02:09:43'),
(11, 1, 'BONGSU20251111041324', 77600.00, 'pending', 'dine_in', '', '', '2025-11-11 03:13:24'),
(12, 3, 'BONGSU20251111041610', 45000.00, 'pending', 'dine_in', '', '', '2025-11-11 03:16:10'),
(13, 2, 'BONGSU20251114015730', 45000.00, 'completed', 'dine_in', '', '', '2025-11-14 00:57:30'),
(14, 2, 'BONGSU20251114025756', 48000.00, 'processing', 'dine_in', '', '', '2025-11-14 01:57:56'),
(15, 1, 'BONGSU20251114031127', 48000.00, 'completed', 'dine_in', '', '', '2025-11-14 02:11:27'),
(16, 1, 'BONGSU20251114032412', 52000.00, 'completed', 'dine_in', '', '', '2025-11-14 02:24:12'),
(17, 2, 'BONGSU20251118022848', 29800.00, 'processing', 'dine_in', '', '', '2025-11-18 01:28:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `coffee_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `size` enum('small','medium','large') DEFAULT 'medium',
  `sugar_level` enum('less','normal','extra') DEFAULT 'normal',
  `milk_type` enum('regular','almond','soy','oat','coconut') DEFAULT 'regular',
  `temperature` enum('hot','iced','blended') DEFAULT 'hot',
  `unit_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `special_instructions` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `coffee_id`, `quantity`, `size`, `sugar_level`, `milk_type`, `temperature`, `unit_price`, `subtotal`, `special_instructions`) VALUES
(1, 1, 20, 1, 'medium', 'normal', 'regular', 'hot', 52000.00, 52000.00, ''),
(2, 2, 17, 1, 'medium', 'normal', 'regular', 'hot', 48000.00, 48000.00, ''),
(3, 3, 19, 1, 'medium', 'normal', 'regular', 'hot', 45000.00, 45000.00, ''),
(4, 4, 19, 1, 'medium', 'normal', 'regular', 'hot', 45000.00, 45000.00, ''),
(5, 5, 19, 1, 'medium', 'normal', 'regular', 'hot', 45000.00, 45000.00, ''),
(6, 6, 20, 1, 'medium', 'normal', 'regular', 'hot', 52000.00, 52000.00, ''),
(7, 7, 20, 1, 'medium', 'normal', 'regular', 'hot', 52000.00, 52000.00, ''),
(8, 8, 21, 1, 'medium', 'normal', 'regular', 'hot', 47000.00, 47000.00, ''),
(9, 9, 16, 1, 'medium', 'normal', 'regular', 'hot', 52000.00, 52000.00, ''),
(10, 10, 19, 1, 'medium', 'normal', 'regular', 'hot', 45000.00, 45000.00, ''),
(11, 11, 20, 1, 'large', 'normal', 'almond', 'blended', 77600.00, 77600.00, ''),
(12, 12, 19, 1, 'small', 'extra', 'oat', 'blended', 45000.00, 45000.00, ''),
(13, 13, 19, 1, 'medium', 'normal', 'regular', 'hot', 45000.00, 45000.00, ''),
(14, 14, 17, 1, 'medium', 'normal', 'regular', 'hot', 48000.00, 48000.00, ''),
(15, 15, 17, 1, 'medium', 'normal', 'regular', 'hot', 48000.00, 48000.00, ''),
(16, 16, 20, 1, 'medium', 'normal', 'regular', 'hot', 52000.00, 52000.00, ''),
(17, 17, 14, 1, 'large', 'normal', 'regular', 'blended', 59600.00, 59600.00, '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','debit_card','credit_card','qris','ewallet') NOT NULL,
  `payment_status` enum('pending','paid','failed') DEFAULT 'pending',
  `transaction_id` varchar(100) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `amount`, `payment_method`, `payment_status`, `transaction_id`, `paid_at`, `created_at`) VALUES
(1, 1, 52000.00, 'debit_card', 'paid', 'QRIS1762220718189108', NULL, '2025-11-04 01:45:45'),
(2, 10, 46800.00, 'ewallet', 'paid', 'TRX20251111031025965', '2025-11-11 02:10:25', '2025-11-11 02:10:25'),
(3, 13, 45000.00, 'ewallet', 'paid', 'TRX20251114022716950', '2025-11-14 01:27:16', '2025-11-14 01:27:16'),
(4, 14, 48000.00, 'qris', 'paid', 'TRX20251114025758733', '2025-11-14 01:57:58', '2025-11-14 01:57:58'),
(5, 15, 48000.00, 'qris', 'paid', 'TRX20251114031129675', '2025-11-14 02:11:29', '2025-11-14 02:11:29'),
(6, 16, 52000.00, 'qris', 'paid', 'TRX20251114032415953', '2025-11-14 02:24:15', '2025-11-14 02:24:15'),
(7, 17, 29800.00, 'qris', 'paid', 'TRX20251118022910541', '2025-11-18 01:29:10', '2025-11-18 01:29:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `promo_code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `min_purchase` decimal(10,2) DEFAULT 0.00,
  `max_discount` decimal(10,2) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `promos`
--

INSERT INTO `promos` (`id`, `name`, `description`, `promo_code`, `discount_type`, `discount_value`, `min_purchase`, `max_discount`, `start_date`, `end_date`, `usage_limit`, `used_count`, `is_active`, `created_at`) VALUES
(1, 'Happy Hour Special', '50% off all manual brew coffees from 2 PM - 5 PM every weekday', 'HAPPY50', 'percentage', 50.00, 0.00, NULL, '2025-01-01 00:00:00', '2025-12-31 23:59:59', NULL, 2, 1, '2025-11-11 01:10:27'),
(2, 'Student Discount', '25% off all coffee drinks for students', 'STUDENT25', 'percentage', 25.00, 0.00, NULL, '2025-01-01 00:00:00', '2025-12-31 23:59:59', NULL, 1, 1, '2025-11-11 01:10:27'),
(3, 'Welcome Discount', '10% off for new customers', 'WELCOME10', 'percentage', 10.00, 0.00, NULL, '2025-01-01 00:00:00', '2025-12-31 23:59:59', NULL, 1, 1, '2025-11-11 01:10:27'),
(4, 'Early Bird Special', '30% off breakfast coffee combos', 'EARLYBIRD30', 'percentage', 30.00, 0.00, NULL, '2025-01-01 00:00:00', '2025-12-31 23:59:59', NULL, 1, 1, '2025-11-11 01:10:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `promo_claims`
--

CREATE TABLE `promo_claims` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `promo_id` int(11) NOT NULL,
  `claim_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `promo_claims`
--

INSERT INTO `promo_claims` (`id`, `user_id`, `promo_id`, `claim_date`) VALUES
(2, 2, 2, '2025-11-11 01:15:54'),
(4, 2, 4, '2025-11-11 01:24:37'),
(5, 3, 1, '2025-11-11 03:15:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `created_at`, `reset_token`, `reset_expiry`) VALUES
(1, 'Admin Bongsu', 'admin@bongsu.com', '081234567890', '$2y$10$aImPSI3l1JqqJ3TcApDmDeoLXQ7pXgGJs0xERpwJUNP9DjaFQcxC6', 'admin', '2025-10-28 01:04:15', NULL, NULL),
(2, 'John Doe', 'john@example.com', '081234567891', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '2025-10-28 01:04:15', 'c54ef100c5a537b80d8999daa9ae9036', '2025-11-06 21:39:20'),
(3, 'Rapa', 'rafaalgiputra@gmail.com', '083877074420', '$2y$10$fjonoTLwNncSC.mv6weZBOhbrRAvAUFIRsXLk1QF69H5XiV8fCHRa', 'customer', '2025-11-11 03:15:07', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `coffee_menu`
--
ALTER TABLE `coffee_menu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `coffee_shop_settings`
--
ALTER TABLE `coffee_shop_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `coffee_id` (`coffee_id`);

--
-- Indeks untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promo_code` (`promo_code`);

--
-- Indeks untuk tabel `promo_claims`
--
ALTER TABLE `promo_claims`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`promo_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `coffee_menu`
--
ALTER TABLE `coffee_menu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `promo_claims`
--
ALTER TABLE `promo_claims`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `coffee_menu`
--
ALTER TABLE `coffee_menu`
  ADD CONSTRAINT `coffee_menu_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Ketidakleluasaan untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`coffee_id`) REFERENCES `coffee_menu` (`id`);

--
-- Ketidakleluasaan untuk tabel `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
