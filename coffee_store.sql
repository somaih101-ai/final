-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 16, 2026 at 01:04 PM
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
-- Database: `coffee_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`) VALUES
(1, 'admin', '1234');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` mediumtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `message`, `created_at`) VALUES
(1, 'somaih', '2230005024@iau.edu.sa', 'hhhhhhhhhhhhhhhhhhhhhhhh', '2026-05-15 20:33:45'),
(2, 'Somaih Alnaim', '2230005024@iau.edu.sa', 'helllllllllll', '2026-05-15 21:46:39');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `order_id` int(11) NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_address` text NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`order_id`, `customer_name`, `customer_address`, `customer_email`, `payment_method`, `total_amount`, `status`, `order_date`) VALUES
(1, 'Somaih Alnaim', 'somaih101@gmail.com', 'somaih101@gmail.com', 'Cash', 2100.00, 'Pending', '2026-05-15 18:11:48'),
(2, 'Somaih Alnaim', '1234', 'somaih101@gmail.com', 'Cash on Delivery', 90.00, 'Pending', '2026-05-15 18:15:11'),
(3, 'somaih', '1234', 'somaih101@gmail.com', 'Cash on Delivery', 270.00, 'Pending', '2026-05-15 18:25:09'),
(4, 'somaih', '1234', 'somaih101@gmail.com', 'Credit Card', 270.00, 'Pending', '2026-05-15 18:25:32'),
(5, 'somaih', '1234', 'somaih101@gmail.com', 'Cash on Delivery', 90.00, 'Pending', '2026-05-15 21:09:23'),
(6, 'somaih', '1234', 'somaih101@gmail.com', 'Cash on Delivery', 450.00, 'Pending', '2026-05-15 21:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `product_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`product_id`, `name`, `category`, `price`, `quantity`, `description`, `image`) VALUES
(1, 'Espresso Machine', 'Coffee Machines', 99.99, 10, 'A high-quality professional espresso machine designed to deliver rich, full-bodied shots with perfect crema and a powerful steam wand.', 'machin.png'),
(2, 'Drip Coffee Maker', 'Coffee Machines', 300.00, 15, 'An easy-to-use drip coffee maker that ensures a consistent brewing temperature for a smooth and reliable morning cup.', '1778854095_Drip Coffee Maker.png'),
(3, 'Capsule Coffee Machine', 'Coffee Machines', 450.00, 12, 'A sleek and compact capsule system offering maximum convenience and variety, perfect for a quick, mess-free coffee experience.', '1778854078_CapsuleCoffeeMachine.png'),
(4, 'Manual Grinder', 'Coffee Grinders', 120.00, 20, 'A durable manual coffee grinder with adjustable ceramic burrs, ideal for travel or for the tactile ritual of hand-grinding.', '5974305182847798466.jpg'),
(5, 'Electric Grinder', 'Coffee Grinders', 220.00, 18, 'A high-speed electric coffee grinder that provides a uniform grind size at the touch of a button for various brewing methods.', '5974305182847798469.jpg'),
(6, 'Coffee Grinder', 'Coffee Grinders', 350.00, 10, 'A professional-grade grinder featuring precision steel burrs and multiple settings for ultimate control over extraction.', '1778854061_ElectricGrinder.png'),
(8, 'Digital Coffee Scale', 'Brewing Tools', 90.00, 10, 'A high-precision digital scale with a built-in timer, essential for measuring coffee-to-water ratio with absolute accuracy.', '1778853928_DigitalCoffeeScale.png'),
(9, 'Gooseneck Kettle', 'Brewing Tools', 150.00, 0, 'A specialized pour-over kettle with a narrow gooseneck spout, providing steady flow control needed for perfect manual brewing.', '1778853950_GooseneckKettle.png'),
(10, 'Paper Filter', 'Coffee Filters', 30.00, 37, 'Premium disposable paper filters designed to trap fine particles and oils, resulting in a clean and bright cup of coffee.', '1778854003_PaperFilter.png'),
(11, 'Metal Filter', 'Coffee Filters', 60.00, 35, 'A reusable stainless steel mesh filter that allows natural oils to pass through, giving your coffee a richer flavor profile.', '1778854148_Filter.png'),
(12, 'V60 Dripper', 'Coffee Filters', 120.00, 20, 'The classic V60 ceramic dripper, featuring an internal spiral design to optimize airflow and water flow for superior pour-over.', '1778854033_V60Dripper.png'),
(13, 'Coffee Tamper', 'Brewing Tools', 80.00, 8, 'A heavy-duty ergonomic tamper designed to apply even pressure to your coffee grounds for a perfectly balanced espresso.', '1778881677_BurrGrinder.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
