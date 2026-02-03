-- phpMyAdmin SQL Dump
-- version 4.0.4
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 16, 2014 at 08:11 AM
-- Server version: 5.6.12-log
-- PHP Version: 5.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `lostandfound`
--
CREATE DATABASE IF NOT EXISTS `lostandfound` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `lostandfound`;

-- --------------------------------------------------------

--
-- Table structure for table `adminmaster`
--

CREATE TABLE IF NOT EXISTS `adminmaster` (
  `AdminID` int(11) NOT NULL AUTO_INCREMENT,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(32) NOT NULL,
  `EmailID` varchar(60) NOT NULL,
  `MobileNumber` varchar(20) NOT NULL,
  PRIMARY KEY (`AdminID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `adminmaster`
--

INSERT INTO `adminmaster` (`AdminID`, `FirstName`, `LastName`, `UserName`, `Password`, `EmailID`, `MobileNumber`) VALUES
(1, 'Shaheb', 'Dangi', 'ShahebD', '123456', 'sjdytyoyo@gmail.com', '9841017048' ); 
-- --------------------------------------------------------

--
-- Table structure for table `categorymaster`
--

CREATE TABLE IF NOT EXISTS `categorymaster` (
  `CategoryID` int(11) NOT NULL AUTO_INCREMENT,
  `CategoryName` varchar(40) NOT NULL,
  PRIMARY KEY (`CategoryID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `categorymaster`
--

INSERT INTO `categorymaster` (`CategoryID`, `CategoryName`) VALUES
(2, 'Electronics'),
(3, 'Jewelries'),
(4, 'Others'),
(5, 'LivingBeing'),
(7, 'book');

-- --------------------------------------------------------

--
-- Table structure for table `foundmaster`
--

CREATE TABLE IF NOT EXISTS `foundmaster` (
  `FoundID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `FoundFrom` varchar(100) NOT NULL,
  `ContactNumber` varchar(20) NOT NULL,
  `EmailAdd` varchar(50) NOT NULL,
  `PersonName` varchar(50) NOT NULL,
  PRIMARY KEY (`FoundID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `foundmaster`
--

INSERT INTO `foundmaster` (`FoundID`, `ProductName`, `Category`, `Image`, `FoundFrom`, `ContactNumber`, `EmailAdd`, `PersonName`) VALUES
('0001', 'Laptop', 'Electronics', 'Laptop.jpg', 'Cafeteria', '9872635489', 'ramJung7@gmail.com', 'Ram'),
('0002', 'Iphone 17 Pro', 'Electronics', 'iphone_17_pro.jpg', 'Sr-01 class', '2354323424', 'sita23@gmail.com', 'Sita Karki');

-- --------------------------------------------------------

--
-- Table structure for table `lostmaster`
--

CREATE TABLE IF NOT EXISTS `lostmaster` (
  `LostID` int(11) NOT NULL AUTO_INCREMENT,
  `ProductName` varchar(100) NOT NULL,
  `Category` varchar(50) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `LostFrom` varchar(100) NOT NULL,
  `ContactNumber` varchar(20) NOT NULL,
  `EmailAdd` varchar(50) NOT NULL,
  `PersonName` varchar(50) NOT NULL,
  PRIMARY KEY (`LostID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=11 ;

--
-- Dumping data for table `lostmaster`
--

INSERT INTO `lostmaster` (`LostID`, `ProductName`, `Category`, `Image`, `LostFrom`, `ContactNumber`, `EmailAdd`, `PersonName`) VALUES
(8, 'Man', 'LivingBeing', 'man.jpg', 'room', '984186863', 'ramJung7@gmail.com', 'Ram Jung'),
(9, 'Bike Keys', 'Others', 'bikeKEy.jpg', 'Court', '2354323424', 'ramJung7@gmail.com', 'Ram Jung'),
(10, 'Iphone Charger', 'Electronics', 'charger.jpg', 'LT-01', '1234567898', 'ramJung7@gmail.com', 'Ram Jung');

-- --------------------------------------------------------

--
-- Table structure for table `querymaster`
--

CREATE TABLE IF NOT EXISTS `querymaster` (
  `QueryID` int(11) NOT NULL AUTO_INCREMENT,
  `PersonName` varchar(50) DEFAULT NULL,
  `EmailAddress` varchar(50) NOT NULL,
  `Query` varchar(400) NOT NULL,
  `Subject` varchar(25) NOT NULL,
  `Date` varchar(50) NOT NULL,
  `flag` tinyint(1) NOT NULL,
  PRIMARY KEY (`QueryID`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `querymaster`
--

INSERT INTO `querymaster` (`QueryID`, `PersonName`, `EmailAddress`, `Query`, `Subject`, `Date`, `flag`) VALUES
(2, 'Ram', 'ramjung7@gmail.com', 'hello', 'nothing', '2026-01-31', 1),
(3, 'Sita', 'sita23@gmail.com', 'hi there', 'hi', '2026-01-30', 1);

-- --------------------------------------------------------

--
-- Table structure for table `usermaster`
--

CREATE TABLE IF NOT EXISTS `usermaster` (
  `UserID` varchar(10) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `UserName` varchar(50) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `EmailID` varchar(50) NOT NULL,
  `MobileNumber` varchar(20) NOT NULL,
  `Gender` varchar(6) NOT NULL,
  `Address1` varchar(50) NOT NULL,
  PRIMARY KEY (`UserID`),
  UNIQUE KEY `UserID` (`UserID`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `usermaster`
--

INSERT INTO `usermaster` (`UserID`, `FirstName`, `LastName`, `UserName`, `Password`, `EmailID`, `MobileNumber`, `Gender`, `Address1`) VALUES
('001', 'Ram', 'Jung', 'RamJ', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'ramJung7@gmail.com', '9876352678', 'Male', 'Maharajgung'),
('002', 'Sita', 'Karki', 'Sitak', '7c4a8d09ca3762af61e59520943dc26494f8941b', 'sita23@gmail.com', '9876534218', 'Female', 'Naxal');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;