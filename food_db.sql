-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 18, 2024 at 06:44 PM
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
-- Database: `food_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `password`) VALUES
(1, 'admin', '8cb2237d0679ca88db6464eac60da96345513964'),
(3, 'delicio', '8cb2237d0679ca88db6464eac60da96345513964');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `pid` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `quantity` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `pid`, `name`, `price`, `quantity`, `image`) VALUES
(8, 1, 1, 'pizza', 350, 1, 'home-img-1.png');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `user_id`, `name`, `email`, `number`, `message`) VALUES
(1, 1, 'sakshi karna', 'sakshikarna990@gmail.com', '9865395022', 'Food is really good in taste');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `number` varchar(10) NOT NULL,
  `email` varchar(50) NOT NULL,
  `method` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL,
  `total_products` varchar(1000) NOT NULL,
  `total_price` int(100) NOT NULL,
  `placed_on` date NOT NULL DEFAULT current_timestamp(),
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `name`, `number`, `email`, `method`, `address`, `total_products`, `total_price`, `placed_on`, `payment_status`) VALUES
(2, 1, 'sakshi karna', '9865395022', 'sakshikarna990@gmail.com', 'cash on delivery', '12, 2, kupondole, lalitpur, lalitur, lalitpur, nepal - 1235', 'pizza (350 x 1) - ', 350, '2024-05-18', 'completed'),
(3, 2, 'pooja', '9876543210', 'pooja@gmail.com', 'cash on delivery', '4, 12, Balkumari, lalitpur, lalitur, lalitpur, nepal - 2222', 'pizza (350 x 3) - ', 1050, '2024-05-18', 'completed'),
(4, 2, 'pooja', '9876543210', 'pooja@gmail.com', 'cash on delivery', '4, 12, Balkumari, lalitpur, lalitur, lalitpur, nepal - 2222', 'Choco lava cake (120 x 3) - ', 360, '2024-05-18', 'pending'),
(5, 1, 'sakshi karna', '9865395022', 'sakshikarna990@gmail.com', 'credit card', '12, 2, kupondole, lalitpur, lalitur, lalitpur, nepal - 1235', 'Burger (250 x 1) - ', 250, '2024-05-18', 'pending'),
(6, 1, 'sakshi karna', '9865395022', 'sakshikarna990@gmail.com', 'cash on delivery', '12, 2, kupondole, lalitpur, lalitur, lalitpur, nepal - 1235', 'Chicken Biryani (350 x 1) - ', 350, '2024-05-18', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(100) NOT NULL,
  `price` int(10) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`) VALUES
(1, 'pizza', 'fast food', 350, 'home-img-1.png'),
(2, 'Burger', 'fast food', 250, 'burger.png'),
(3, 'Noodle', 'fast food', 130, 'noodle.png'),
(10, 'Butter Chicken and Butter Nan', 'main dish', 400, 'chiNan.jpg'),
(12, 'Masala Dosa', 'main dish', 200, 'dosa.jpg'),
(13, 'Vegetable Salad', 'main dish', 300, 'salad.png'),
(14, 'Rosted vegetables', 'main dish', 400, 'rostedVeg.jpg'),
(16, 'Gulab Jamun', 'desserts', 30, 'gulabJamun.jpg'),
(17, 'Choco lava cake', 'desserts', 120, 'ChocoLava.jpg'),
(18, 'Cheese cake', 'desserts', 300, 'cheeseCake.jpg'),
(19, 'Rasmalai', 'desserts', 30, 'Rasmalai.jpg'),
(20, 'Ice Creame', 'desserts', 50, 'Icecreame.jpg'),
(21, 'Chowmein', 'fast food', 100, 'dish-2.png'),
(22, 'Chi. momo', 'fast food', 150, 'momo.png'),
(23, 'Latte', 'drinks', 300, 'iced.png'),
(24, 'Boba Tea', 'drinks', 300, '5.png'),
(25, 'Blueberry Mojito', 'drinks', 500, '3.png'),
(26, 'Virgin Mojito', 'drinks', 500, '2.png'),
(27, 'Strawberry Mojito', 'drinks', 500, '1.png'),
(28, 'Chicken Thakali Khana Set', 'main dish', 700, 'thakali3.png');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(100) NOT NULL,
  `name` varchar(20) NOT NULL,
  `email` varchar(50) NOT NULL,
  `number` varchar(10) NOT NULL,
  `password` varchar(50) NOT NULL,
  `address` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `number`, `password`, `address`) VALUES
(1, 'sakshi karna', 'sakshikarna990@gmail.com', '9865395022', '8cb2237d0679ca88db6464eac60da96345513964', '12, 2, kupondole, lalitpur, lalitur, lalitpur, nepal - 1235'),
(2, 'pooja', 'pooja@gmail.com', '9876543210', '6934105ad50010b814c933314b1da6841431bc8b', '4, 12, Balkumari, lalitpur, lalitur, lalitpur, nepal - 2222');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
