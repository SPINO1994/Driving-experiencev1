-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 20, 2025 at 06:02 PM
-- Server version: 8.0.42-0ubuntu0.24.04.1
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `DrivingExperienceRH`
--

-- --------------------------------------------------------

--
-- Table structure for table `Driving_Experience`
--

CREATE TABLE `Driving_Experience` (
  `id_experience` int NOT NULL,
  `date` date NOT NULL,
  `starting_time` time NOT NULL,
  `end_time` time NOT NULL,
  `mileage` int NOT NULL,
  `id_user` int NOT NULL,
  `id_start_location` int NOT NULL,
  `id_end_location` int NOT NULL,
  `id_timeofday` int NOT NULL,
  `id_traffic` int NOT NULL,
  `id_weather` int NOT NULL,
  `id_road_type` int NOT NULL,
  `id_vehicle_type` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Driving_Experience`
--

INSERT INTO `Driving_Experience` (`id_experience`, `date`, `starting_time`, `end_time`, `mileage`, `id_user`, `id_start_location`, `id_end_location`, `id_timeofday`, `id_traffic`, `id_weather`, `id_road_type`, `id_vehicle_type`) VALUES
(1, '2023-10-01', '08:30:00', '09:15:00', 25, 1, 1, 2, 1, 1, 1, 1, 1),
(2, '2023-10-02', '17:45:00', '18:30:00', 15, 1, 2, 3, 3, 2, 2, 2, 2),
(3, '2023-10-03', '12:00:00', '12:45:00', 10, 2, 3, 1, 2, 3, 3, 3, 3);

-- --------------------------------------------------------

--
-- Table structure for table `location`
--

CREATE TABLE `location` (
  `id_location` int NOT NULL,
  `location_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `location`
--

INSERT INTO `location` (`id_location`, `location_name`) VALUES
(1, 'New York, NY'),
(2, 'Los Angeles, CA'),
(3, 'Chicago, IL');

-- --------------------------------------------------------

--
-- Table structure for table `Road_Types`
--

CREATE TABLE `Road_Types` (
  `id_road_type` int NOT NULL,
  `label` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Road_Types`
--

INSERT INTO `Road_Types` (`id_road_type`, `label`) VALUES
(1, 'Highway'),
(2, 'Urban'),
(3, 'Rural');

-- --------------------------------------------------------

--
-- Table structure for table `Time_Of_Day`
--

CREATE TABLE `Time_Of_Day` (
  `id_timeofday` int NOT NULL,
  `label` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Time_Of_Day`
--

INSERT INTO `Time_Of_Day` (`id_timeofday`, `label`) VALUES
(1, 'Morning'),
(2, 'Afternoon'),
(3, 'Evening');

-- --------------------------------------------------------

--
-- Table structure for table `Traffic_Conditions`
--

CREATE TABLE `Traffic_Conditions` (
  `id_traffic` int NOT NULL,
  `label` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Traffic_Conditions`
--

INSERT INTO `Traffic_Conditions` (`id_traffic`, `label`) VALUES
(1, 'Light'),
(2, 'Moderate'),
(3, 'Heavy');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `user_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `user_name`) VALUES
(1, 'John Doe'),
(2, 'Jane Smith');

-- --------------------------------------------------------

--
-- Table structure for table `Vehicle_Type`
--

CREATE TABLE `Vehicle_Type` (
  `id_vehicle_type` int NOT NULL,
  `label` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Vehicle_Type`
--

INSERT INTO `Vehicle_Type` (`id_vehicle_type`, `label`) VALUES
(1, 'Sedan'),
(2, 'SUV'),
(3, 'Truck');

-- --------------------------------------------------------

--
-- Table structure for table `Weather_Conditions`
--

CREATE TABLE `Weather_Conditions` (
  `id_weather` int NOT NULL,
  `label` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Weather_Conditions`
--

INSERT INTO `Weather_Conditions` (`id_weather`, `label`) VALUES
(1, 'Sunny'),
(2, 'Rainy'),
(3, 'Snowy');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Driving_Experience`
--
ALTER TABLE `Driving_Experience`
  ADD PRIMARY KEY (`id_experience`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_start_location` (`id_start_location`),
  ADD KEY `id_end_location` (`id_end_location`),
  ADD KEY `id_timeofday` (`id_timeofday`),
  ADD KEY `id_traffic` (`id_traffic`),
  ADD KEY `id_weather` (`id_weather`),
  ADD KEY `id_road_type` (`id_road_type`),
  ADD KEY `id_vehicle_type` (`id_vehicle_type`);

--
-- Indexes for table `location`
--
ALTER TABLE `location`
  ADD PRIMARY KEY (`id_location`);

--
-- Indexes for table `Road_Types`
--
ALTER TABLE `Road_Types`
  ADD PRIMARY KEY (`id_road_type`);

--
-- Indexes for table `Time_Of_Day`
--
ALTER TABLE `Time_Of_Day`
  ADD PRIMARY KEY (`id_timeofday`);

--
-- Indexes for table `Traffic_Conditions`
--
ALTER TABLE `Traffic_Conditions`
  ADD PRIMARY KEY (`id_traffic`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`);

--
-- Indexes for table `Vehicle_Type`
--
ALTER TABLE `Vehicle_Type`
  ADD PRIMARY KEY (`id_vehicle_type`);

--
-- Indexes for table `Weather_Conditions`
--
ALTER TABLE `Weather_Conditions`
  ADD PRIMARY KEY (`id_weather`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Driving_Experience`
--
ALTER TABLE `Driving_Experience`
  MODIFY `id_experience` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `location`
--
ALTER TABLE `location`
  MODIFY `id_location` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Road_Types`
--
ALTER TABLE `Road_Types`
  MODIFY `id_road_type` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Time_Of_Day`
--
ALTER TABLE `Time_Of_Day`
  MODIFY `id_timeofday` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Traffic_Conditions`
--
ALTER TABLE `Traffic_Conditions`
  MODIFY `id_traffic` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Vehicle_Type`
--
ALTER TABLE `Vehicle_Type`
  MODIFY `id_vehicle_type` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Weather_Conditions`
--
ALTER TABLE `Weather_Conditions`
  MODIFY `id_weather` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Driving_Experience`
--
ALTER TABLE `Driving_Experience`
  ADD CONSTRAINT `Driving_Experience_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `Driving_Experience_ibfk_2` FOREIGN KEY (`id_start_location`) REFERENCES `location` (`id_location`),
  ADD CONSTRAINT `Driving_Experience_ibfk_3` FOREIGN KEY (`id_end_location`) REFERENCES `location` (`id_location`),
  ADD CONSTRAINT `Driving_Experience_ibfk_4` FOREIGN KEY (`id_timeofday`) REFERENCES `Time_Of_Day` (`id_timeofday`),
  ADD CONSTRAINT `Driving_Experience_ibfk_5` FOREIGN KEY (`id_traffic`) REFERENCES `Traffic_Conditions` (`id_traffic`),
  ADD CONSTRAINT `Driving_Experience_ibfk_6` FOREIGN KEY (`id_weather`) REFERENCES `Weather_Conditions` (`id_weather`),
  ADD CONSTRAINT `Driving_Experience_ibfk_7` FOREIGN KEY (`id_road_type`) REFERENCES `Road_Types` (`id_road_type`),
  ADD CONSTRAINT `Driving_Experience_ibfk_8` FOREIGN KEY (`id_vehicle_type`) REFERENCES `Vehicle_Type` (`id_vehicle_type`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
