-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 18, 2021 at 06:54 AM
-- Server version: 10.4.17-MariaDB
-- PHP Version: 8.0.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pgac`
--

-- --------------------------------------------------------

--
-- Table structure for table `add_room`
--

CREATE TABLE `add_room` (
  `id` int(40) NOT NULL,
  `room_name` varchar(100) NOT NULL,
  `room_price` varchar(100) NOT NULL,
  `telephone` varchar(100) NOT NULL,
  `room_adress` varchar(100) NOT NULL,
  `room_description` varchar(100) NOT NULL,
  `room_catagories` varchar(100) NOT NULL,
  `room_aera` varchar(100) NOT NULL,
  `min_bed` varchar(100) NOT NULL,
  `min_bath` varchar(100) NOT NULL,
  `facilities` varchar(100) NOT NULL,
  `room_status` varchar(100) NOT NULL,
  `image` varchar(1000) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date` varchar(10) NOT NULL,
  `time` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `add_room`
--

INSERT INTO `add_room` (`id`, `room_name`, `room_price`, `telephone`, `room_adress`, `room_description`, `room_catagories`, `room_aera`, `min_bed`, `min_bath`, `facilities`, `room_status`, `image`, `status`, `date`, `time`) VALUES
(1, 'executive room', '21,000', '03067857786', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Executive Room', '1st floor', '2', '1', 'Bike park area', 'Reserved ', '1623604271e-11.jpg', 1, '2021-06-13', '10:11:11'),
(2, 'executive room', '23,000', '0308787052', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually play around with colors and textures.', 'Executive Room', '2nd floor', '1', '1', 'Bike park area', 'Reserved ', '1623604441e-13.jpg', 1, '2021-06-13', '10:14:01'),
(3, 'executive room', '20,000', '0308787052', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually play around with colors and textures.', 'Executive Room', '1st floor', '3', '1', 'Bike park area', 'Available ', '1623604536e-14.jpg', 1, '2021-06-13', '10:15:36'),
(4, 'executive room', '24,000', '03087098092', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually play around with colors and textures.', 'Executive Room', '2nd floor', '1', '1', 'Bike park area', 'Available Room', '1623604662e-15.jpg', 1, '2021-06-13', '10:17:42'),
(5, 'executive room', '19,000', '03087043921', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually around with colors and textures.', 'Select_Catagories', '2nd floor', '2', '1', 'Bike park area', 'Available Room', '1623604830e-16.jpg', 1, '2021-06-13', '10:20:30'),
(6, 'executive room', '21,000', '3097390912', ' Mian chowk people’s colony No 2 Faisalabad', ' virtually play around with colors, textures, and finishes.', 'Executive Room', '3rd floor', '2', '2', 'Bike park area', 'Available Room', '1623605164e-17.jpg', 1, '2021-06-13', '10:26:04'),
(7, 'executive room', '22,000', '03089078520', ' Mian chowk people’s colony No 2 Faisalabad', ' virtually play around with colors and textures.', 'Executive Room', '1st floor', '1', '1', 'Lawn', 'Available Room', '1623606006e-18.jpg', 1, '2021-06-13', '10:40:06'),
(8, 'executive room', '25,000', '0302702181', ' Mian chowk people’s colony No 2 Faisalabad', ' virtually play around with colors and textures.', 'Executive Room', '2nd floor', '3', '2', 'Bike park area', 'Available Room', '1623606101e-19.jpg', 1, '2021-06-13', '10:41:41'),
(9, 'Standard Room', '21,000', '03078878240', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '1st floor', '2', '2', '', 'Available Room', '1623606706s-3.jpg', 1, '2021-06-13', '10:51:46'),
(10, 'Standard Room', '20,000', '03078234561', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '2nd floor', '3', '2', 'Bike park area', 'Available Room', '1623606868s-5.jpg', 1, '2021-06-13', '10:54:28'),
(11, 'Standard Room', '23,000', '03098123451', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '2nd floor', '2', '2', 'Lawn', 'Available Room', '1623606974s-6.jpg', 1, '2021-06-13', '10:56:14'),
(12, 'Standard Room', '21,000', '03143011214', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '2nd floor', '1', '1', 'Lawn', 'Available Room', '1623607047s-7.jpg', 1, '2021-06-13', '10:57:27'),
(13, 'Standard Room', '24,000', '03146754219', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '3rd floor', '3', '3', 'Lawn', 'Available Room', '1623607140ss-9.jpg', 1, '2021-06-13', '10:59:00'),
(14, 'Standard Room', '23,000', '0315784590', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '1st floor', '2', '2', 'Bike park area', 'Reserved Room', '1623607245ss-7.jpg', 1, '2021-06-13', '11:00:45'),
(15, 'Standard Room', '21,000', '03211578098', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '2nd floor', '1', '1', 'Bike park area', 'Reserved Room', '1623607321s-18.jpg', 1, '2021-06-13', '11:02:01'),
(16, 'Standard Room', '20,000', '0342408729', ' Mian chowk people’s colony No 2 Faisalabad', 'decorate with colors and textures.', 'Standard Room', '2nd floor', '2', '1', 'Lawn', 'Available Room', '1623607496ss-8.jpg', 1, '2021-06-13', '11:04:56'),
(17, 'Normal room', '10,000', '03023434556', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal_Room', '1st floor', '1', '1', 'Bike park area', 'Available Room', '1623607912n-10.jpg', 1, '2021-06-13', '11:11:52'),
(18, 'Normal room', '11,000', '03097865432', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal_Room', '2nd floor', '1', '1', 'Lawn', 'Available Room', '1623608050n-5.jpg', 1, '2021-06-13', '11:14:10'),
(19, 'Normal room', '12,000', '03087677543', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal_Room', '1st floor', '2', '1', 'Bike park area', 'Available Room', '1623608122n-12.jpg', 1, '2021-06-13', '11:15:22'),
(20, 'Normal room', '11,000', '03047766567', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal Room', '1st floor', '1', '1', 'Bike park area', '', '1623608349n-13.jpg', 1, '2021-06-13', '11:19:09'),
(21, 'Normal room', '10,000', '03098879098', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal Room', '2nd floor', '2', '2', 'Lawn', '', '1623608572n-14.jpg', 1, '2021-06-13', '11:22:52'),
(22, 'Normal room', '12,000', '03087789678', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal Room', '3rd floor', '2', '1', 'Bike park area', '', '1623608661n-15.jpg', 1, '2021-06-13', '11:24:21'),
(23, 'Normal room', '12,000', '03090878678', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal Room', '1st floor', '2', '2', 'Lawn', '', '1623608805n-16.jpg', 1, '2021-06-13', '11:26:45'),
(24, 'Normal room', '13,000', '03159088765', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Normal Room', '2nd floor', '3', '1', 'Bike park area', '', '1623608868n-17.jpg', 1, '2021-06-13', '11:27:48'),
(25, 'Furnished room', '22,000', '03142544567', ' Mian chowk people’s colony No 2 Faisalabad', 'pick a style virtually play around with colors.', 'Furnished Room', '1st floor', '2', '2', 'Lawn', '', '1623609090f-13.jpg', 1, '2021-06-13', '11:31:30'),
(26, 'Furnished room', '23,000', '03136788908', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '1st floor', '1', '1', 'Lawn', '', '1623609175f-14.jpg', 1, '2021-06-13', '11:32:55'),
(27, 'Furnished room', '20,000', '03125674339', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '2nd floor', '2', '1', 'Lawn', '', '1623609277f-15.jpg', 1, '2021-06-13', '11:34:37'),
(28, 'Furnished room', '24,000', '03098899076', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '3rd floor', '3', '2', 'Lawn', '', '1623609355f-16.jpg', 1, '2021-06-13', '11:35:55'),
(29, 'Furnished room', '19,000', '0307656786', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '2nd floor', '2', '1', 'Lawn', '', '1623609427f-17.jpg', 1, '2021-06-13', '11:37:07'),
(30, 'Furnished room', '21,000', '0313768852', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '1st floor', '3', '2', 'Bike park area', '', '1623609546f-18.jpg', 1, '2021-06-13', '11:39:06'),
(31, 'Furnished room', '22,000', '031497890', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '2nd floor', '2', '1', 'Lawn', '', '1623609645f-19.png', 1, '2021-06-13', '11:40:45'),
(32, 'Furnished room', '25,000', '03137655432', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Furnished Room', '3rd floor', '3', '2', 'Lawn', '', '1623609734f-23.jpg', 1, '2021-06-13', '11:42:14'),
(33, 'Modern Room', '21,000', '03167890632', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style pick play around with colors.', 'Modern Room', '2nd floor', '2', '2', 'Bike park area', '', '1623610144m14.jpg', 1, '2021-06-13', '11:49:04'),
(34, 'Modern Room', '22,000', '03135879920', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '1st floor', '3', '1', 'Lawn', '', '1623610239m13.jpg', 1, '2021-06-13', '11:50:39'),
(35, 'Modern Room', '20,000', '03097654324', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '2nd floor', '2', '2', 'Lawn', '', '1623610309m12.jpg', 1, '2021-06-13', '11:51:49'),
(36, 'Modern Room', '21,000', '03176799876', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '3rd floor', '3', '2', 'Lawn', '', '1623610378m11.jpg', 1, '2021-06-13', '11:52:58'),
(37, 'Modern Room', '23,000', '03186544321', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '2nd floor', '2', '1', 'Bike park area', '', '1623610524m10.jpg', 1, '2021-06-13', '11:55:24'),
(38, 'Modern Room', '21,000', '03109873654', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '1st floor', '3', '2', 'Lawn', '', '1623610585m9.jpg', 1, '2021-06-13', '11:56:25'),
(39, 'Modern Room', '19,000', '03118763521', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '3rd floor', '2', '1', 'Lawn', '', '1623610642m8.jpg', 1, '2021-06-13', '11:57:22'),
(40, 'Modern Room', '25,000', '03187666543', ' Mian chowk people’s colony No 2 Faisalabad', 'virtually style around with colors and texture', 'Modern Room', '1st floor', '1', '1', 'Bike park area', '', '1623610712m2.jpg', 1, '2021-06-13', '11:58:32'),
(41, 'shared room', '10,000', '03198765430', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '2nd floor', '3', '2', 'Lawn', '', '1623639250s-4.jpeg', 1, '2021-06-13', '19:54:10'),
(42, 'shared room', '11,000', '03012467543', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '3rd floor', '3', '1', 'Lawn', '', '1623639312s-5.jpeg', 1, '2021-06-13', '19:55:12'),
(43, 'shared room', '13,000', '03064532189', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '2nd floor', '2', '2', 'Lawn', '', '1623639374s-6.jpeg', 1, '2021-06-13', '19:56:14'),
(44, 'shared room', '12,000', '03156787623', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '1st floor', '3', '2', 'Lawn', '', '1623639459s-7.jpg', 1, '2021-06-13', '19:57:39'),
(45, 'shared room', '8,000', '03176543213', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '2nd floor', '2', '1', 'Lawn', '', '1623639511s-8.jpg', 1, '2021-06-13', '19:58:31'),
(46, 'shared room', '9,000', '03065432789', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '3rd floor', '3', '2', 'Bike park area', '', '16236395711.jpg', 1, '2021-06-13', '19:59:31'),
(47, 'shared room', '10,000', '03146755432', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '1st floor', '2', '1', 'Bike park area', '', '1623639632s-1.jpeg', 1, '2021-06-13', '20:00:32'),
(48, 'shared room', '12,000', '03987654908', ' Mian chowk people’s colony No 2 Faisalabad', 'pick style around with colors and texture', 'Shared Room', '2nd floor', '3', '2', 'Lawn', '', '1623639689s-10.jpg', 1, '2021-06-13', '20:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(30) NOT NULL,
  `room_id` int(100) NOT NULL,
  `name` varchar(40) NOT NULL,
  `room` varchar(40) NOT NULL,
  `cnic` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `check_in` varchar(30) NOT NULL,
  `check_out` varchar(30) NOT NULL,
  `message` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `time` varchar(30) NOT NULL,
  `date` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `room_id`, `name`, `room`, `cnic`, `email`, `check_in`, `check_out`, `message`, `status`, `time`, `date`) VALUES
(1, 0, 'nisha', 'Normal Room', '33104-2503682-4', 'taniayousaf783@gmail.com', '2021-06-04', '2021-06-11', 'hh', 1, '01:01:02', '2021-06-11'),
(2, 0, 'faiza', 'Executive Room', '33104-2507682-4', 'tbisma24@gmail.com', '2021-06-01', '2021-06-02', 'i want 2 rooms\r\n', 1, '01:38:33', '2021-06-11'),
(3, 0, 'bisma', 'Executive Room', '33104-2503682-4', 'tbisma24@gmail.com', '2021-06-01', '2021-06-07', 'i want 2 rooms\r\n', 1, '07:58:01', '2021-06-13'),
(4, 0, 'nida', 'Modern Room', '33104-2507682-4', 'taniayousaf783@gmail.com', '2021-06-01', '2021-06-10', 'i want 3 bed', 1, '09:46:22', '2021-06-13'),
(5, 0, 'nisha', 'Normal Room', '33104-2503682-4', 'tbisma24@gmail.com', '2021-06-18', '2021-06-25', 'i want 4 bed\r\n', 1, '10:35:10', '2021-06-14'),
(6, 0, 'ayesha', 'Executive Room', '33104-2503682-4', 'tbisma24@gmail.com', '2021-06-18', '2021-06-25', 'i want 4 bed\r\n', 1, '21:11:05', '2021-06-14'),
(7, 0, 'misha', 'Normal Room', '33104-2507865-4', 'sanaasaira@gmail.com', '2021-06-01', '2021-06-01', 'i want 2 rooms', 1, '12:04:51', '2021-06-15'),
(8, 0, 'misha', 'Normal Room', '33104-2507865-4', 'sanaasaira@gmail.com', '2021-06-01', '2021-06-01', 'i want 2 rooms', 1, '12:09:23', '2021-06-15'),
(9, 17, 'misha', 'Normal Room', '33104-2501234-4', 'misha24@gmail.com', '2021-06-01', '2021-06-03', 'i want  2 rooms', 1, '12:11:43', '2021-06-15'),
(10, 17, 'misha', 'Normal Room', '33104-2501234-4', 'misha24@gmail.com', '2021-06-01', '2021-06-03', 'i want  2 rooms', 1, '12:12:28', '2021-06-15'),
(11, 1, 'nisha', 'Normal Room', '33104-2503682-4', 'tbisma24@gmail.com', '2021-06-01', '2021-06-10', 'i want 2 bed', 1, '08:18:12', '2021-06-16');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(200) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_no` varchar(100) NOT NULL,
  `message` varchar(100) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `date` varchar(10) NOT NULL,
  `time` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `phone_no`, `message`, `status`, `date`, `time`) VALUES
(1, 'faiza', 'faiza@gmail.com', '03067857786', 'i want room', 1, '2021-06-13', '22:35:11'),
(2, 'nida', 'tbisma24@gmail.com', '0308787050', 'i want 1 room\r\n', 1, '2021-06-14', '01:54:22'),
(3, 'sana', 'taniayousaf783@gmail.com', '03067857786', 'i want 2 bed\r\n', 1, '2021-06-14', '06:30:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `add_room`
--
ALTER TABLE `add_room`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `add_room`
--
ALTER TABLE `add_room`
  MODIFY `id` int(40) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(30) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
