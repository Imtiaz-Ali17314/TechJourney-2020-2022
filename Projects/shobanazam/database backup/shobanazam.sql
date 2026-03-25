-- phpMyAdmin SQL Dump
-- version 4.9.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 24, 2022 at 03:42 AM
-- Server version: 10.4.10-MariaDB
-- PHP Version: 7.3.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shobanazam`
--

-- --------------------------------------------------------

--
-- Table structure for table `benazmi`
--

DROP TABLE IF EXISTS `benazmi`;
CREATE TABLE IF NOT EXISTS `benazmi` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `sid` int(50) NOT NULL,
  `btid` int(50) NOT NULL,
  `detail` varchar(500) COLLATE utf8_unicode_ci DEFAULT NULL,
  `date` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=166 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `benazmi`
--

INSERT INTO `benazmi` (`id`, `sid`, `btid`, `detail`, `date`) VALUES
(114, 234, 60, 'غیر حاضر', '2022-03-24'),
(152, 233, 98, 'دفگد عدرتع یئ', '2022-03-28'),
(108, 243, 54, 'غیر حاضر ersd', '2022-03-14'),
(107, 243, 53, 'مطالعہ میں غیر حاضر', '2022-03-14'),
(106, 242, 52, 'نماز مغرب میں', '2022-03-12'),
(105, 241, 51, 'دوران مباحثہ گھومتے ہیں', '2022-03-11'),
(104, 240, 50, 'کاپی نہیں تھی', '2022-03-11'),
(103, 239, 49, 'درس ہفتم میں شور کرتا ہے۔ ', '2022-03-10'),
(90, 233, 36, 'نماز میں تاخیر', '2022-02-23'),
(100, 236, 46, 'ترانہ نہیں پڑھتے', '2022-03-04'),
(93, 232, 39, 'باری میں غیر حاضر dfgd', '2022-02-21'),
(101, 237, 47, '5 منٹ تاخیر', '2022-03-05'),
(86, 230, 32, 'لیٹ سوتا ہے  اور بس', '2022-02-23'),
(154, 233, 100, 'اس نے اس نے', '2022-03-11'),
(99, 235, 45, 'ورزش نہیں کرتا', '2022-03-02'),
(147, 230, 93, 'فگھ تف طبفگ', '2022-03-29'),
(148, 235, 94, 'بجگھ ترھ رت', '2022-03-22'),
(149, 233, 95, 'دفشگھ رفشگھرت', '2022-03-31'),
(150, 234, 96, 'اساس ', '2022-03-21'),
(136, 231, 82, 'غیر حاضر', '2022-03-24'),
(146, 231, 92, 'جککھ ئہ؛ اعور', '2022-03-29'),
(134, 245, 80, 'اس میں بے نظمی', '2022-03-17'),
(142, 243, 88, 'دفگ ےی', '2022-03-30'),
(165, 250, 111, 'iodsfyio[yfds[A', '2022-03-07'),
(144, 232, 90, 'گفھفت ت ', '2022-03-30'),
(164, 234, 110, 'ودسا سدرف  ئیکہئے ', '2022-04-01'),
(133, 244, 79, 'غیر حاضر', '2022-03-25'),
(135, 246, 81, 'فرےر فر', '2022-03-23'),
(158, 234, 104, 'تفےھعر تر ', '2022-03-21');

-- --------------------------------------------------------

--
-- Table structure for table `btype`
--

DROP TABLE IF EXISTS `btype`;
CREATE TABLE IF NOT EXISTS `btype` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=112 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `btype`
--

INSERT INTO `btype` (`id`, `name`) VALUES
(94, 'نماز'),
(54, 'ہاسٹل'),
(53, 'مطالعہ'),
(52, 'نماز'),
(51, 'مباحثہ'),
(50, 'درس استاد محترم'),
(49, 'کلاس'),
(39, 'طعام'),
(36, 'ہاسٹل'),
(96, 'ہاسٹل'),
(45, 'ورزش'),
(46, 'اسمبلی'),
(47, 'درس اول'),
(32, 'ہاسٹل'),
(95, 'فدگھ فگھ'),
(60, 'نماز'),
(90, 'کلاس'),
(110, 'نماز'),
(92, 'اسمبلی'),
(93, 'کلاس'),
(82, 'نماز'),
(111, 'ہاسٹل'),
(80, 'نماز'),
(88, 'کلاس'),
(79, 'کلاس'),
(81, 'ورزش'),
(98, 'نماز'),
(100, 'درس استاد محترم'),
(104, 'اسمبلی');

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

DROP TABLE IF EXISTS `student`;
CREATE TABLE IF NOT EXISTS `student` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `sname` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `fathername` varchar(200) COLLATE utf8_unicode_ci DEFAULT NULL,
  `code` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `class` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=251 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`id`, `sname`, `fathername`, `code`, `class`) VALUES
(250, 'باقر علی', 'غلام علی', '220', 'سال پنجم'),
(246, 'باقر علی', 'غلام علی', '22012', 'سال دوم'),
(245, 'احمد علی', 'عباداللہ', '22011', 'جماعت ہشتم'),
(244, 'حماد', 'غلام جعفر', '17750', 'جماعت دہم'),
(243, 'حسین عباس', 'علی حیدر', '22010', 'سال اول'),
(242, 'محمد', 'محسن علی', '22009', 'سال چہارم'),
(241, 'محمد عادل', 'محمد حفیظ', '22008', 'سال دوم'),
(240, 'کمیل عباس', 'راشد علی', '22007', 'سال اول'),
(239, 'سہیل عباس', 'غلام عباس', '22006', 'جماعت دہم'),
(249, 'ali', 'abbas', '123', 'سال چہارم'),
(237, 'جابر علی', 'محمد رزاق', '22004', 'جماعت ہشتم'),
(236, 'محمد حسنین', 'نثار علی', '22003', 'جماعت ہفتم'),
(235, 'حسن عباس', 'رمیز', '22002', 'تمہیدیہ'),
(234, 'باقر علی', 'محمد علی', '22001', 'جماعت نہم'),
(233, 'مبین احمد ', 'شکور علی', '16134', 'سال چہارم'),
(232, 'احمد علی', 'عباداللہ', '15156', 'سال پنجم'),
(231, 'وسیم عباس', 'محمد ابراھیم', '15151', 'سال سوم'),
(230, 'امتیاز علی', 'حسین علی', '17314', 'سال سوم');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
