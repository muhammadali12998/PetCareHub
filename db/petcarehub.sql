-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 13, 2025 at 01:18 AM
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
-- Database: `petcarehub`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `vet_id` int(11) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `pet_id`, `vet_id`, `appointment_date`, `appointment_time`, `reason`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 3, '2025-09-25', '11:30:00', 'Bella Is not Eating', 'pending', '2025-09-12 15:29:47', '2025-09-12 15:29:47'),
(2, 4, 3, '2025-09-25', '11:30:00', 'Bella Is not Eating', 'pending', '2025-09-12 15:31:52', '2025-09-12 15:31:52'),
(3, 4, 3, '2025-09-25', '11:30:00', 'Bella Is not Eating', 'pending', '2025-09-12 15:32:08', '2025-09-12 15:32:08'),
(4, 4, 3, '2025-09-25', '11:30:00', 'Bella Is not Eating', 'pending', '2025-09-12 15:33:44', '2025-09-12 15:33:44'),
(5, 7, 1, '2025-10-01', '14:46:00', 'asdfafa', 'confirmed', '2025-09-12 15:46:55', '2025-09-12 20:10:06'),
(6, 5, 1, '2025-09-13', '09:00:00', 'vacination', 'confirmed', '2025-09-12 21:53:47', '2025-09-12 21:54:52');

-- --------------------------------------------------------

--
-- Table structure for table `health_records`
--

CREATE TABLE `health_records` (
  `record_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `description` text NOT NULL,
  `medication` text DEFAULT NULL,
  `next_visit` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `health_records`
--

INSERT INTO `health_records` (`record_id`, `pet_id`, `record_date`, `description`, `medication`, `next_visit`, `created_at`) VALUES
(1, 7, '2025-09-10', 'daily checkup', 'vacination', '2025-09-26', '2025-09-12 14:41:05'),
(2, 7, '2025-09-10', 'daily checkup', 'vacination', '2025-09-26', '2025-09-12 14:44:51'),
(3, 7, '2025-09-10', 'daily checkup', 'vacination', '2025-09-26', '2025-09-12 14:48:06');

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `record_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `vet_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `record_date` date NOT NULL,
  `record_time` time DEFAULT NULL,
  `diagnosis` text NOT NULL,
  `treatment` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `follow_up_required` tinyint(1) DEFAULT 0,
  `follow_up_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `my brain`
--

CREATE TABLE `my brain` (
  `pet_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `pet_name` varchar(100) NOT NULL,
  `breed` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `animal_type` enum('dog','cat','bird','other') NOT NULL,
  `health_info` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `pet_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `pet_name` varchar(100) NOT NULL,
  `breed` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `animal_type` enum('dog','cat','bird','other') NOT NULL,
  `health_info` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`pet_id`, `owner_id`, `pet_name`, `breed`, `age`, `animal_type`, `health_info`, `photo`, `created_at`) VALUES
(4, 1, 'Bella', 'youh', 22, 'cat', 'asdasd', 'uploads/68c425451ddc6.jpg', '2025-09-12 13:51:01'),
(5, 1, 'dwqed', 'youh', 6, 'other', 'edawd', 'uploads/68c4263f6f303.jpg', '2025-09-12 13:55:11'),
(6, 3, 'Luna,', 'burger', 12, 'bird', 'asddadaw', 'uploads/68c4285fe327f.jpg', '2025-09-12 14:04:15'),
(7, 1, 'shizu', 'cat', 1, 'cat', 'carona', 'uploads/68c429e146649.jpg', '2025-09-12 14:10:41');

-- --------------------------------------------------------

--
-- Table structure for table `pet_owners`
--

CREATE TABLE `pet_owners` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_owners`
--

INSERT INTO `pet_owners` (`id`, `first_name`, `last_name`, `email`, `password`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'Muhammad', 'Umer', 'Umer@gmail.com', '$2y$10$QxWJ6vRYtt9iRu0d.kNM..tFQASsyeRiL/dzEOEeeUe9.hkPg0Zri', '03150123736', '2025-09-11 17:09:45', '2025-09-11 17:09:45'),
(2, 'sds', 'dsad', 'sdw@gmail.com', '$2y$10$sEWNvogvq7FG1kDmMjKcx.rf8P7oglYX5Dv6.xzd2fvIA0pF.4xiC', 'dsad', '2025-09-11 17:11:06', '2025-09-11 17:11:06'),
(3, 'ALI', 'Khan', 'ali@gmail.com', '$2y$10$iMQ71sbIKUIpOaiqXIhBg.iBlTaFwWOQsfpsfBQEgmzjOscv./ye2', '04246826', '2025-09-11 17:18:58', '2025-09-11 17:18:58');

-- --------------------------------------------------------

--
-- Table structure for table `reminders`
--

CREATE TABLE `reminders` (
  `reminder_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'ID of the pet owner',
  `pet_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `due_date` date NOT NULL,
  `type` enum('vaccination','appointment','medication','follow_up','other') NOT NULL DEFAULT 'other',
  `status` enum('pending','completed','dismissed') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `shelters`
--

CREATE TABLE `shelters` (
  `id` int(11) NOT NULL,
  `shelter_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shelters`
--

INSERT INTO `shelters` (`id`, `shelter_name`, `email`, `password`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Idare Noor e Haq', 'Idare@gmail.com', '$2y$10$kibOvNdDNNN7bZjYJMyjBeae/NZanRDD3gCaIN8U6BLNHbhQjMQbe', 'Burns Road near peoples square Karachi', '2025-09-11 17:33:22', '2025-09-11 17:33:22'),
(2, 'Ali', 'ali@gmail.com', '$2y$10$Gk1qO5M4FBWQ8CCwzQwTjurSZJbqCjXPfDWt8mau.Q90e/Itotvi2', 'lahore', '2025-09-12 21:10:18', '2025-09-12 21:10:18');

-- --------------------------------------------------------

--
-- Table structure for table `veterinarians`
--

CREATE TABLE `veterinarians` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `experience` int(11) DEFAULT NULL,
  `clinic_name` varchar(100) DEFAULT NULL,
  `clinic_address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `veterinarians`
--

INSERT INTO `veterinarians` (`id`, `first_name`, `last_name`, `email`, `password`, `specialization`, `bio`, `experience`, `clinic_name`, `clinic_address`, `phone`, `profile_image`, `created_at`, `updated_at`) VALUES
(1, 'Muhammad', 'DANIYAL', 'daniyal@gmail.com', '$2y$10$ECcLKPbYnybwQ6CehFHqWu2NUzqzdFZFgXjQ6Cgv4l3.J61a5WdlC', 'Surgery', 'Dr. Daniyal is an experienced Veterinary Surgery Specialist, skilled in performing complex surgical procedures on animals. Dedicated to providing safe and successful treatment for every patient.', 3, 'Dani Clinic', 'street # 4 korangi crossing pet cilinic', '0032315454', 'vet_1_1757717431.jpeg', '2025-09-11 17:26:04', '2025-09-12 22:50:31'),
(2, 'saddam', 'ali', 'saddam@gmail.com', '$2y$10$.5FAYRHrvMxk1ZtZkHMNl.M3PV9Nn2cS/iuksL.WjwLw6BL9vGohO', 'small animals', NULL, NULL, NULL, NULL, NULL, NULL, '2025-09-12 14:54:47', '2025-09-12 14:54:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `vet_id` (`vet_id`);

--
-- Indexes for table `health_records`
--
ALTER TABLE `health_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `vet_id` (`vet_id`);

--
-- Indexes for table `my brain`
--
ALTER TABLE `my brain`
  ADD PRIMARY KEY (`pet_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`pet_id`),
  ADD KEY `owner_id` (`owner_id`);

--
-- Indexes for table `pet_owners`
--
ALTER TABLE `pet_owners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `reminders`
--
ALTER TABLE `reminders`
  ADD PRIMARY KEY (`reminder_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `due_date` (`due_date`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `shelters`
--
ALTER TABLE `shelters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `veterinarians`
--
ALTER TABLE `veterinarians`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `health_records`
--
ALTER TABLE `health_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `record_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `my brain`
--
ALTER TABLE `my brain`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `pet_owners`
--
ALTER TABLE `pet_owners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reminders`
--
ALTER TABLE `reminders`
  MODIFY `reminder_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shelters`
--
ALTER TABLE `shelters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `veterinarians`
--
ALTER TABLE `veterinarians`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`vet_id`) REFERENCES `pet_owners` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `health_records`
--
ALTER TABLE `health_records`
  ADD CONSTRAINT `health_records_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medical_records_ibfk_2` FOREIGN KEY (`vet_id`) REFERENCES `veterinarians` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
