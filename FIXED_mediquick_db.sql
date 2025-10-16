-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 27, 2025 at 12:15 AM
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
-- Database: `mediquick_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `name`, `created_at`) VALUES
(1, 'admin', '$2y$10$MtJsjvT7uWJu2Q5UuvV.k.66cXR9obc5/A/cLsBNY0JoYMNMvr2Na', 'Admin User', '2025-08-31 21:38:31');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Prescription Medicines', 'Prescription drugs requiring doctor\'s prescription', '2025-08-31 21:38:31'),
(2, 'OTC Medicines', 'Over-the-counter medicines available without prescription', '2025-08-31 21:38:31'),
(3, 'Supplements & Vitamins', 'Nutritional supplements and vitamins', '2025-08-31 21:38:31'),
(4, 'Personal & Baby Care', 'Personal hygiene and baby care products', '2025-08-31 21:38:31'),
(5, 'Skin & Dental Care', 'Skincare and dental hygiene products', '2025-08-31 21:38:31'),
(6, 'Medical Accessories', 'Medical tools and accessories', '2025-08-31 21:38:31');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `username`, `password`, `name`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 'customer', '$2y$10$92hzJkmdYBE5yXiSVzxr2e.WQBvybtLK/fhCNNl4s1IUIqxMTWx.W', 'John Customer', 'john@example.com', '01712345678', '123 Main Street, Dhaka', '2025-09-27 00:00:01');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `name`, `price`, `quantity`, `category_id`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Amoxicillin 500mg', 15.99, 50, 1, 'Antibiotic medication', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(2, 'Lisinopril 10mg', 8.50, 75, 1, 'Blood pressure medication', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(3, 'Metformin 850mg', 12.75, 100, 1, 'Diabetes medication', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(4, 'Ibuprofen 400mg', 6.99, 200, 2, 'Pain reliever and anti-inflammatory', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(5, 'Paracetamol 500mg', 4.50, 150, 2, 'Pain and fever reducer', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(6, 'Cough Syrup', 9.25, 80, 2, 'For dry and wet cough', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(7, 'Vitamin D3 2000IU', 18.99, 120, 3, 'Bone and immune health', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(8, 'Omega-3 Fish Oil', 24.50, 90, 3, 'Heart and brain health', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(9, 'Multivitamin', 16.75, 110, 3, 'Daily nutritional support', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(10, 'Baby Shampoo', 7.99, 59, 4, 'Gentle baby shampoo', '2025-08-31 21:38:31', '2025-08-31 21:45:17'),
(11, 'Hand Sanitizer', 3.50, 300, 4, '70% alcohol sanitizer', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(12, 'Baby Diapers', 22.75, 40, 4, 'Size medium, pack of 30', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(13, 'Moisturizing Cream', 12.99, 85, 5, 'For dry skin', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(14, 'Fluoride Toothpaste', 4.25, 140, 5, 'Cavity protection', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(15, 'Antiseptic Mouthwash', 8.75, 95, 5, 'Kills germs and bacteria', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(16, 'Digital Thermometer', 15.99, 25, 6, 'Quick and accurate', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(17, 'Face Masks (Pack of 50)', 12.50, 200, 6, 'Disposable surgical masks', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(18, 'Elastic Bandages', 6.75, 75, 6, 'For sprains and injuries', '2025-08-31 21:38:31', '2025-08-31 21:38:31'),
(19, 'Paracetamol 500mg', 45.00, 150, 2, 'Pain and fever reducer', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(20, 'Antiseptic Mouthwash', 87.50, 95, 5, 'Kills germs and bacteria', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(21, 'Elastic Bandages', 67.50, 75, 6, 'For sprains and injuries', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(22, 'Azithromycin 500mg', 150.00, 50, 1, 'Antibiotic', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(23, 'Amlodipine 5mg', 50.00, 60, 1, 'Blood pressure medication', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(24, 'Cetirizine 10mg', 40.00, 80, 2, 'Allergy relief', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(25, 'Vitamin D3 2000IU', 189.00, 120, 3, 'Bone and immune health', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(26, 'Omeprazole 20mg', 90.00, 55, 1, 'Acid reflux treatment', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(27, 'Ibuprofen 400mg', 70.00, 200, 2, 'Pain reliever and anti-inflammatory', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(28, 'Metformin 850mg', 127.00, 100, 1, 'Diabetes medication', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(29, 'Amoxicillin 500mg', 160.00, 50, 1, 'Antibiotic', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(30, 'Antacid Tablet', 30.00, 130, 2, 'Relieves heartburn and indigestion', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(31, 'Mupirocin Ointment 2%', 110.00, 40, 5, 'Antibiotic ointment', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(32, 'Dextromethorphan Syrup', 85.00, 70, 2, 'Cough suppressant', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(33, 'Vitamin B Complex', 175.00, 90, 3, 'Energy and nerve health', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(34, 'Multivitamin Tablet', 167.50, 110, 3, 'Daily nutritional support', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(35, 'Hydrocortisone Cream', 120.00, 60, 5, 'Anti-inflammatory cream', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(36, 'Salbutamol Inhaler', 300.00, 50, 1, 'Asthma inhaler', '2025-08-31 22:10:19', '2025-08-31 22:17:50'),
(37, 'Cefixime 200mg', 190.00, 30, 1, 'Antibiotic', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(38, 'Paracetamol Suspension', 45.00, 85, 2, 'Pediatric fever reducer', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(39, 'Calcium Carbonate', 80.00, 70, 3, 'Calcium supplement', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(40, 'Zinc Sulphate Tablet', 55.00, 60, 3, 'Mineral supplement', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(41, 'Fluoride Toothpaste', 42.50, 140, 5, 'Cavity protection', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(42, 'Antiseptic Mouthwash', 87.50, 95, 5, 'Oral hygiene', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(43, 'Face Masks Pack', 125.00, 200, 6, 'Surgical face masks', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(44, 'Digital Thermometer', 160.00, 25, 6, 'Temperature measurement', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(45, 'Hand Sanitizer 70%', 35.00, 300, 4, 'Alcohol sanitizer', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(46, 'Baby Diapers Pack', 227.50, 40, 4, 'Size medium diapers', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(47, 'Cough Syrup', 92.50, 80, 2, 'For dry and wet cough', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(48, 'Albendazole 400mg', 50.50, 55, 1, 'Antiparasitic', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(49, 'Metronidazole 200mg', 65.00, 50, 1, 'Antibiotic', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(50, 'Montelukast 10mg', 80.00, 45, 1, 'Allergy and asthma treatment', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(51, 'Diclofenac 100mg', 35.00, 105, 2, 'Pain relief', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(52, 'Vitamin C Tablet 500mg', 40.00, 90, 3, 'Immune system support', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(53, 'Omeprazole Suspension', 70.00, 60, 1, 'Acid reflux treatment', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(54, 'Cetirizine Syrup', 45.00, 75, 2, 'Allergy relief', '2025-08-31 22:10:19', '2025-08-31 22:10:19'),
(55, 'Amlodipine 10mg', 70.50, 40, 1, 'Blood pressure medication', '2025-08-31 22:10:19', '2025-08-31 22:10:19');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(100) DEFAULT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `customer_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `order_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `customer_name`, `customer_email`, `customer_phone`, `customer_address`, `total_amount`, `customer_id`, `order_date`, `status`) VALUES
(1, 'Mushfiqur Muaz', 'moyazmoyaz005@gmail.com', '01857317559', 'Bashundhara R/A, Block F, Road 9, House 404, Lift 6', 7.99, NULL, '2025-08-31 21:45:17', 'pending'),
(2, 'John Customer', 'john@example.com', '01712345678', '123 Main Street, Dhaka', 175.99, 1, '2025-09-27 00:05:00', 'processing'),
(3, 'John Customer', 'john@example.com', '01712345678', '123 Main Street, Dhaka', 89.25, 1, '2025-09-26 18:30:00', 'delivered');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `medicine_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `medicine_id`, `quantity`, `price`) VALUES
(1, 1, 10, 1, 7.99),
(2, 2, 22, 1, 150.00),
(3, 2, 5, 1, 4.50),
(4, 2, 11, 2, 3.50),
(5, 2, 14, 1, 4.25),
(6, 2, 6, 1, 9.25),
(7, 3, 7, 1, 18.99),
(8, 3, 27, 1, 70.00);

-- --------------------------------------------------------

--
-- Table structure for table `pharmacists`
--

CREATE TABLE `pharmacists` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `employee_id` varchar(20) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pharmacists`
--

INSERT INTO `pharmacists` (`id`, `username`, `password`, `name`, `employee_id`, `created_at`) VALUES
(1, 'pharmacist', '$2y$10$bGp0cxNjSh1fa3Nx3KmF4OodERZddGMoY4o1gacNhbIJ1dIFaiqBe', 'Dr. Sarah Wilson', 'PH001', '2025-08-31 21:38:31'),
(2, 'john_pharm', '$2y$10$KCmhPo6yQf1Od.gDIGd2..9rNRJ6UAa7rNukVtYk87OPbYE2Gg4zi', 'John Anderson', 'PH002', '2025-08-31 21:38:31');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_id` (`customer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `pharmacists`
--
ALTER TABLE `pharmacists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `employee_id` (`employee_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `pharmacists`
--
ALTER TABLE `pharmacists`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;