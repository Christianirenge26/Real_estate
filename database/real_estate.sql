-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 26, 2022 at 05:20 PM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `real_estate`
--
CREATE DATABASE IF NOT EXISTS `real_estate` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `real_estate`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `a_id` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `acontact` varchar(250) NOT NULL,
  `profile` varchar(300) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` int(11) NOT NULL,
  PRIMARY KEY (`a_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`a_id`, `name`, `email`, `acontact`, `profile`, `password`, `status`) VALUES
(1, 'CHRISTIAN', 'cristian@gmail.com', '0787293050', 'images/6262961e99a7e7.04223473.jpg', 'admin', 1),
(2, 'Asmerom Abraha', 'abraham@gmail.com', '0787293050', 'images/62629efd0cd634.76841215.png', 'admin', 1),
(3, 'Trynerah', 'trynerah@gmail.com', '07867462621', NULL, 'try', 2),
(4, 'Ariho', 'ariho@gmail.com', '07948676273', NULL, 'ariho', 3);

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE IF NOT EXISTS `images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image1` text NOT NULL,
  `image2` text NOT NULL,
  `image3` text NOT NULL,
  `image4` text NOT NULL,
  `property_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id`, `image1`, `image2`, `image3`, `image4`, `property_id`) VALUES
(1, 'Screenshot (216).png', 'Screenshot (217).png', 'Screenshot (215).png', 'Screenshot (209).png', 3),
(2, 'manager.jpg', 'images.jpeg', 'regi.png', 'regi.jpg', 4),
(3, 'OIP (3).jpg', 'R.jpg', 'apartmet.jpg', 'OIP (1).jpg', 6),
(4, 'R.jpg', 'R.jpg', 'R.jpg', 'R.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `property`
--

CREATE TABLE IF NOT EXISTS `property` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(20) NOT NULL,
  `bedroom` int(11) NOT NULL,
  `hall` int(11) NOT NULL,
  `kichan` int(11) NOT NULL,
  `bathroom` int(11) NOT NULL,
  `balcony` int(11) NOT NULL,
  `price` varchar(11) NOT NULL,
  `sqr_price` varchar(11) NOT NULL,
  `address` text NOT NULL,
  `video` text NOT NULL,
  `image` text NOT NULL,
  `description` varchar(300) NOT NULL,
  `location` text NOT NULL,
  `property_owner` varchar(20) NOT NULL,
  `property_type` varchar(50) NOT NULL,
  `lot_size` varchar(20) NOT NULL,
  `sold` varchar(12) NOT NULL,
  `land_area` varchar(20) NOT NULL,
  `date` datetime NOT NULL,
  `agent_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `property`
--

INSERT INTO `property` (`id`, `title`, `bedroom`, `hall`, `kichan`, `bathroom`, `balcony`, `price`, `sqr_price`, `address`, `video`, `image`, `description`, `location`, `property_owner`, `property_type`, `lot_size`, `sold`, `land_area`, `date`, `agent_id`) VALUES
(3, 'Kare Bro', 3, 1, 1, 3, 3, '150000', '1020', 'hoot', 'n.knb.cbnriobfovbgnoltg', 'Screenshot (204).png', 'klcn d alkf lk v.', '0.285215733334, 32.6097132133', 'Lucky', 'House', '34sqm', 'yes', 'bukoto', '2022-04-16 14:31:51', 1),
(4, 'Fay Bina', 4, 2, 1, 5, 3, '500000000', '250', 'Kinshasha', 'moneytal.com', 'luckitech.png', 'Real estate\r\nA real estate transaction is the process whereby rights in a unit of property is transferred between two or more parties, e.g. in case of conveyance one party being the seller(s) and the other being the buyer(s). It can often be quite complicated due to the complexity of the property ri', '0.285215733334, 32.6097132133', 'Lucky', 'Apartment', '34sqm', 'no', 'Congo - Kinshasa', '2022-04-21 13:03:04', 2),
(5, 'Fay Bina', 4, 2, 1, 5, 3, '500000000', '250', 'Kinshasha', 'moneytal.com', 'luckitech.png', 'Real estate\r\nA real estate transaction is the process whereby rights in a unit of property is transferred between two or more parties, e.g. in case of conveyance one party being the seller(s) and the other being the buyer(s). It can often be quite complicated due to the complexity of the property ri', 'location.com', 'Lucky', 'Apartment', '34sqm', 'No', 'Congo - Kinshasa', '2022-04-21 13:03:04', 1),
(6, 'Fay Bina', 5, 3, 1, 7, 3, '50000300', '2330000', 'Kinshasha', 'moneytal.com', 'OIP.jpg', 'ertgyhkjhgfgfhjk,sasfghjmggertghjre vdrhrth rdgshg5 erhstrsh', 'Nsyambya goodwill', 'Lucky', 'Apartment', '34', 'No', 'hgdddfv', '2022-04-22 15:29:17', 2),
(7, 'Fay Bina', 4, 1, 1, 3, 2, '500000', '23400', 'mubende', 'moneytal.com', 'apartmet.jpg', 'waesfdg aegsgnhg aegsrghg afbg aefgrtbnh ezfgbfg sgbrdgnh sergdnghf sfdgn', 'Nsyambya goodwill', 'badboy', 'Apartment', '10', 'No', 'bukoto', '2022-04-23 11:17:17', 2);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
