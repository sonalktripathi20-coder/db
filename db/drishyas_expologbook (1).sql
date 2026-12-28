-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2026 at 11:56 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `drishyas_expologbook`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminmaster`
--

CREATE TABLE `adminmaster` (
  `id` int(11) NOT NULL,
  `admin_name` varchar(255) DEFAULT NULL,
  `admin_fullname` varchar(100) NOT NULL,
  `admin_password` text DEFAULT NULL,
  `admin_role` varchar(255) DEFAULT NULL,
  `admin_status` enum('0','1','2') DEFAULT '0',
  `status` int(11) NOT NULL DEFAULT 0,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `adminmaster`
--

INSERT INTO `adminmaster` (`id`, `admin_name`, `admin_fullname`, `admin_password`, `admin_role`, `admin_status`, `status`, `created_date`, `updated_date`) VALUES
(1, 'admin', 'Drishya Solutions', '7c4a8d09ca3762af61e59520943dc26494f8941b', '1,2,3,4,5,6,7,8,9,10', '0', 0, '2019-03-25 21:34:25', '2019-03-27 19:08:24');

-- --------------------------------------------------------

--
-- Table structure for table `businesscategory`
--

CREATE TABLE `businesscategory` (
  `bc_id` int(11) NOT NULL,
  `bc_name` text DEFAULT NULL,
  `bc_status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `businesscategory`
--

INSERT INTO `businesscategory` (`bc_id`, `bc_name`, `bc_status`) VALUES
(1, 'Chemical Industry', 1),
(2, 'Agrochemical Industry', 1),
(3, 'Petrochemical Refinery Industry', 1),
(4, 'Food Process Industry', 1),
(5, 'Pharma Industry', 1),
(6, 'Fertilizer Industry', 1),
(7, 'Power Industry', 1),
(8, 'Pulp and Paper Industry', 1),
(9, 'Textile Industry', 1),
(10, 'Oil and Gas Refinery Industry', 1),
(11, 'Steel and Metallurgy Industry', 1),
(12, 'Sugar Industry', 1),
(13, 'Offshore Industry', 1),
(14, 'Marine Industry', 1),
(15, ' Water and Waste Water Treatment Industry', 1);

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `c_id` int(11) NOT NULL,
  `c_name` text DEFAULT NULL,
  `c_link` longtext DEFAULT NULL,
  `c_status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `companies`
--

INSERT INTO `companies` (`c_id`, `c_name`, `c_link`, `c_status`) VALUES
(1, 'Le-con Mechanical Seals', 'https://www.lecon.in/', 1);

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE `country` (
  `country_id` int(11) NOT NULL,
  `country_name` varchar(100) NOT NULL,
  `country_code` text NOT NULL,
  `country_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`country_id`, `country_name`, `country_code`, `country_status`) VALUES
(1, 'Afghanistan', '93', 1),
(2, 'Albania', '355', 1),
(3, 'Algeria', '213', 1),
(4, 'American Samoa', '1-684', 1),
(5, 'Andorra', '376', 1),
(6, 'Angola', '244', 1),
(7, 'Anguilla', '1-264', 1),
(8, 'Antarctica', '672', 1),
(9, 'Antigua and Barbuda', '1-268', 1),
(10, 'Argentina', '54', 1),
(11, 'Armenia', '374', 1),
(12, 'Aruba', '297', 1),
(13, 'Australia', '61', 1),
(14, 'Austria', '43', 1),
(15, 'Azerbaijan', '994', 1),
(16, 'Bahamas', '1-242', 1),
(17, 'Bahrain', '973', 1),
(18, 'Bangladesh', '880', 1),
(19, 'Barbados', '1-246', 1),
(20, 'Belarus', '375', 1),
(21, 'Belgium', '32', 1),
(22, 'Belize', '501', 1),
(23, 'Benin', '229', 1),
(24, 'Bermuda', '1-441', 1),
(25, 'Bhutan', '975', 1),
(26, 'Bolivia', '591', 1),
(27, 'Bosnia and Herzegovina', '387', 1),
(28, 'Botswana', '267', 1),
(29, 'Brazil', '55', 1),
(30, 'British Indian Ocean Territory', '246', 1),
(31, 'British Virgin Islands', '1-284', 1),
(32, 'Brunei', '673', 1),
(33, 'Bulgaria', '359', 1),
(34, 'Burkina Faso', '226', 1),
(35, 'Burundi', '257', 1),
(36, 'Cambodia', '855', 1),
(37, 'Cameroon', '237', 1),
(38, 'Canada', '1', 1),
(39, 'Cape Verde', '238', 1),
(40, 'Cayman Islands', '1-345', 1),
(41, 'Central African Republic', '236', 1),
(42, 'Chad', '235', 1),
(43, 'Chile', '56', 1),
(44, 'China', '86', 1),
(45, 'Christmas Island', '61', 1),
(46, 'Cocos Islands', '61', 1),
(47, 'Colombia', '57', 1),
(48, 'Comoros', '269', 1),
(49, 'Cook Islands', '682', 1),
(50, 'Costa Rica', '506', 1),
(51, 'Croatia', '385', 1),
(52, 'Cuba', '53', 1),
(53, 'Curacao', '599', 1),
(54, 'Cyprus', '357', 1),
(55, 'Czech Republic', '420', 1),
(56, 'Democratic Republic of the Congo', '243', 1),
(57, 'Denmark', '45', 1),
(58, 'Djibouti', '253', 1),
(59, 'Dominica', '1-767', 1),
(60, 'Dominican Republic', '1-809, 1-829, 1-849', 1),
(61, 'East Timor', '670', 1),
(62, 'Ecuador', '593', 1),
(63, 'Egypt', '20', 1),
(64, 'El Salvador', '503', 1),
(65, 'Equatorial Guinea', '240', 1),
(66, 'Eritrea', '291', 1),
(67, 'Estonia', '372', 1),
(68, 'Ethiopia', '251', 1),
(69, 'Falkland Islands', '500', 1),
(70, 'Faroe Islands', '298', 1),
(71, 'Fiji', '679', 1),
(72, 'Finland', '358', 1),
(73, 'France', '33', 1),
(74, 'French Polynesia', '689', 1),
(75, 'Gabon', '241', 1),
(76, 'Gambia', '220', 1),
(77, 'Georgia', '995', 1),
(78, 'Germany', '49', 1),
(79, 'Ghana', '233', 1),
(80, 'Gibraltar', '350', 1),
(81, 'Greece', '30', 1),
(82, 'Greenland', '299', 1),
(83, 'Grenada', '1-473', 1),
(84, 'Guam', '1-671', 1),
(85, 'Guatemala', '502', 1),
(86, 'Guernsey', '44-1481', 1),
(87, 'Guinea', '224', 1),
(88, 'Guinea-Bissau', '245', 1),
(89, 'Guyana', '592', 1),
(90, 'Haiti', '509', 1),
(91, 'Honduras', '504', 1),
(92, 'Hong Kong', '852', 1),
(93, 'Hungary', '36', 1),
(94, 'Iceland', '354', 1),
(95, 'India', '91', 1),
(96, 'Indonesia', '62', 1),
(97, 'Iran', '98', 1),
(98, 'Iraq', '964', 1),
(99, 'Ireland', '353', 1),
(100, 'Isle of Man', '44-1624', 1),
(101, 'Israel', '972', 1),
(102, 'Italy', '39', 1),
(103, 'Ivory Coast', '225', 1),
(104, 'Jamaica', '1-876', 1),
(105, 'Japan', '81', 1),
(106, 'Jersey', '44-1534', 1),
(107, 'Jordan', '962', 1),
(108, 'Kazakhstan', '7', 1),
(109, 'Kenya', '254', 1),
(110, 'Kiribati', '686', 1),
(111, 'Kosovo', '383', 1),
(112, 'Kuwait', '965', 1),
(113, 'Kyrgyzstan', '996', 1),
(114, 'Laos', '856', 1),
(115, 'Latvia', '371', 1),
(116, 'Lebanon', '961', 1),
(117, 'Lesotho', '266', 1),
(118, 'Liberia', '231', 1),
(119, 'Libya', '218', 1),
(120, 'Liechtenstein', '423', 1),
(121, 'Lithuania', '370', 1),
(122, 'Luxembourg', '352', 1),
(123, 'Macau', '853', 1),
(124, 'Macedonia', '389', 1),
(125, 'Madagascar', '261', 1),
(126, 'Malawi', '265', 1),
(127, 'Malaysia', '60', 1),
(128, 'Maldives', '960', 1),
(129, 'Mali', '223', 1),
(130, 'Malta', '356', 1),
(131, 'Marshall Islands', '692', 1),
(132, 'Mauritania', '222', 1),
(133, 'Mauritius', '230', 1),
(134, 'Mayotte', '262', 1),
(135, 'Mexico', '52', 1),
(136, 'Micronesia', '691', 1),
(137, 'Moldova', '373', 1),
(138, 'Monaco', '377', 1),
(139, 'Mongolia', '976', 1),
(140, 'Montenegro', '382', 1),
(141, 'Montserrat', '1-664', 1),
(142, 'Morocco', '212', 1),
(143, 'Mozambique', '258', 1),
(144, 'Myanmar', '95', 1),
(145, 'Namibia', '264', 1),
(146, 'Nauru', '674', 1),
(147, 'Nepal', '977', 1),
(148, 'Netherlands', '31', 1),
(149, 'Netherlands Antilles', '599', 1),
(150, 'New Caledonia', '687', 1),
(151, 'New Zealand', '64', 1),
(152, 'Nicaragua', '505', 1),
(153, 'Niger', '227', 1),
(154, 'Nigeria', '234', 1),
(155, 'Niue', '683', 1),
(156, 'North Korea', '850', 1),
(157, 'Northern Mariana Islands', '1-670', 1),
(158, 'Norway', '47', 1),
(159, 'Oman', '968', 1),
(160, 'Pakistan', '92', 1),
(161, 'Palau', '680', 1),
(162, 'Palestine', '970', 1),
(163, 'Panama', '507', 1),
(164, 'Papua New Guinea', '675', 1),
(165, 'Paraguay', '595', 1),
(166, 'Peru', '51', 1),
(167, 'Philippines', '63', 1),
(168, 'Pitcairn', '64', 1),
(169, 'Poland', '48', 1),
(170, 'Portugal', '351', 1),
(171, 'Puerto Rico', '1-787, 1-939', 1),
(172, 'Qatar', '974', 1),
(173, 'Republic of the Congo', '242', 1),
(174, 'Reunion', '262', 1),
(175, 'Romania', '40', 1),
(176, 'Russia', '7', 1),
(177, 'Rwanda', '250', 1),
(178, 'Saint Barthelemy', '590', 1),
(179, 'Saint Helena', '290', 1),
(180, 'Saint Kitts and Nevis', '1-869', 1),
(181, 'Saint Lucia', '1-758', 1),
(182, 'Saint Martin', '590', 1),
(183, 'Saint Pierre and Miquelon', '508', 1),
(184, 'Saint Vincent and the Grenadines', '1-784', 1),
(185, 'Samoa', '685', 1),
(186, 'San Marino', '378', 1),
(187, 'Sao Tome and Principe', '239', 1),
(188, 'Saudi Arabia', '966', 1),
(189, 'Senegal', '221', 1),
(190, 'Serbia', '381', 1),
(191, 'Seychelles', '248', 1),
(192, 'Sierra Leone', '232', 1),
(193, 'Singapore', '65', 1),
(194, 'Sint Maarten', '1-721', 1),
(195, 'Slovakia', '421', 1),
(196, 'Slovenia', '386', 1),
(197, 'Solomon Islands', '677', 1),
(198, 'Somalia', '252', 1),
(199, 'South Africa', '27', 1),
(200, 'South Korea', '82', 1),
(201, 'South Sudan', '211', 1),
(202, 'Spain', '34', 1),
(203, 'Sri Lanka', '94', 1),
(204, 'Sudan', '249', 1),
(205, 'Suriname', '597', 1),
(206, 'Svalbard and Jan Mayen', '47', 1),
(207, 'Swaziland', '268', 1),
(208, 'Sweden', '46', 1),
(209, 'Switzerland', '41', 1),
(210, 'Syria', '963', 1),
(211, 'Taiwan', '886', 1),
(212, 'Tajikistan', '992', 1),
(213, 'Tanzania', '255', 1),
(214, 'Thailand', '66', 1),
(215, 'Togo', '228', 1),
(216, 'Tokelau', '690', 1),
(217, 'Tonga', '676', 1),
(218, 'Trinidad and Tobago', '1-868', 1),
(219, 'Tunisia', '216', 1),
(220, 'Turkey', '90', 1),
(221, 'Turkmenistan', '993', 1),
(222, 'Turks and Caicos Islands', '1-649', 1),
(223, 'Tuvalu', '688', 1),
(224, 'U.S. Virgin Islands', '1-340', 1),
(225, 'Uganda', '256', 1),
(226, 'Ukraine', '380', 1),
(227, 'United Arab Emirates', '971', 1),
(228, 'United Kingdom', '44', 1),
(229, 'United States', '1', 1),
(230, 'Uruguay', '598', 1),
(231, 'Uzbekistan', '998', 1),
(232, 'Vanuatu', '678', 1),
(233, 'Vatican', '379', 1),
(234, 'Venezuela', '58', 1),
(235, 'Vietnam', '84', 1),
(236, 'Wallis and Futuna', '681', 1),
(237, 'Western Sahara', '212', 1),
(238, 'Yemen', '967', 1),
(239, 'Zambia', '260', 1),
(240, 'Zimbabwe', '263', 1);

-- --------------------------------------------------------

--
-- Table structure for table `exhibition`
--

CREATE TABLE `exhibition` (
  `e_id` int(11) NOT NULL,
  `c_id` int(11) DEFAULT NULL,
  `e_name` text DEFAULT NULL,
  `e_sdate` date DEFAULT NULL,
  `e_edate` date DEFAULT NULL,
  `e_location` text DEFAULT NULL,
  `e_narration` text DEFAULT NULL,
  `e_msg1` text DEFAULT NULL,
  `e_msg2` text DEFAULT NULL,
  `e_msg3` text DEFAULT NULL,
  `e_msg4` text DEFAULT NULL,
  `e_status` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exhibition`
--

INSERT INTO `exhibition` (`e_id`, `c_id`, `e_name`, `e_sdate`, `e_edate`, `e_location`, `e_narration`, `e_msg1`, `e_msg2`, `e_msg3`, `e_msg4`, `e_status`) VALUES
(1, 1, 'BNI Tirupur Expo Next 26', '2026-12-19', '2026-12-21', 'Lakshmi Kalyana Mandapam, Palladam Main Rd, Veerapandi, Tirupur', 'BNI Tirupur Expo Next 26 is a three-day B2B and consumer business exhibition', 'A warm welcome to everyone I am meeting for the first time.', ' I look forward to meaningful interactions, sharing ideas, building strong relationships, and exploring opportunities for mutual growth.', 'Wishing everyone a successful and memorable Expo Next ’26!', 'I look forward to connecting with you for a 1-to-1 meeting and exploring opportunities to collaborate.', 1);

-- --------------------------------------------------------

--
-- Table structure for table `guestlogin`
--

CREATE TABLE `guestlogin` (
  `gl_id` int(11) NOT NULL,
  `gl_eid` text DEFAULT NULL,
  `gl_exname` text DEFAULT NULL,
  `gl_name` text DEFAULT NULL,
  `gl_isdcode` int(11) DEFAULT NULL,
  `gl_mobile` bigint(20) DEFAULT NULL,
  `gl_email` text DEFAULT NULL,
  `gl_password` text DEFAULT NULL,
  `gl_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `guestlogin`
--

INSERT INTO `guestlogin` (`gl_id`, `gl_eid`, `gl_exname`, `gl_name`, `gl_isdcode`, `gl_mobile`, `gl_email`, `gl_password`, `gl_status`) VALUES
(1, '1', 'BNI Tirupur Expo Next 26', 'MS DAILA', 91, 9819444606, 'msdaila', '7c4a8d09ca3762af61e59520943dc26494f8941b', 1);

-- --------------------------------------------------------

--
-- Table structure for table `inquiry`
--

CREATE TABLE `inquiry` (
  `i_id` int(11) NOT NULL,
  `ij_id` int(11) DEFAULT NULL,
  `is_id` int(11) DEFAULT NULL,
  `i_date` date DEFAULT NULL,
  `i_name` text DEFAULT NULL,
  `i_isdcode` int(11) DEFAULT NULL,
  `i_mobile` bigint(20) DEFAULT NULL,
  `i_email` text DEFAULT NULL,
  `i_address` text DEFAULT NULL,
  `i_pincode` int(11) DEFAULT NULL,
  `i_desc` text DEFAULT NULL,
  `i_services` text DEFAULT NULL,
  `i_reference` text DEFAULT NULL,
  `i_followupdate` date DEFAULT NULL,
  `i_status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiryjourney`
--

CREATE TABLE `inquiryjourney` (
  `ij_id` int(11) NOT NULL,
  `ij_name` varchar(100) NOT NULL,
  `ij_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiryjourney`
--

INSERT INTO `inquiryjourney` (`ij_id`, `ij_name`, `ij_status`) VALUES
(1, 'Inquiry Registered', 1),
(2, '1st Follow-up', 1),
(3, '2nd Follow-up', 1),
(4, 'Closed successfully', 1),
(5, 'Bounced', 1);

-- --------------------------------------------------------

--
-- Table structure for table `inquiryremarks`
--

CREATE TABLE `inquiryremarks` (
  `ir_id` int(11) NOT NULL,
  `i_id` int(11) DEFAULT NULL,
  `ij_id` int(11) DEFAULT NULL,
  `ir_date` date DEFAULT NULL,
  `ir_description` text DEFAULT NULL,
  `ir_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquirysource`
--

CREATE TABLE `inquirysource` (
  `is_id` int(11) NOT NULL,
  `is_name` varchar(100) DEFAULT NULL,
  `is_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquirysource`
--

INSERT INTO `inquirysource` (`is_id`, `is_name`, `is_status`) VALUES
(1, 'BNI', 1),
(2, 'Channel Partner', 1),
(3, 'Exhibition', 1),
(4, 'Facebook', 1),
(5, 'Instagram', 1),
(6, 'Linkedin', 1),
(7, 'Website', 1),
(8, 'WhatsApp', 1),
(9, 'YouTube ', 1);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `s_id` int(11) NOT NULL,
  `s_name` text DEFAULT NULL,
  `s_datasheet` longtext DEFAULT NULL,
  `s_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`s_id`, `s_name`, `s_datasheet`, `s_status`) VALUES
(1, 'Pump Seals - Component Seals - Single Spring Seal', 'https://www.lecon.in/PDF/SINGLE-SPRING-SEAL.pdf', 1),
(2, 'Pump Seals - Component Seals - Multi Spring Seal', 'https://www.lecon.in/PDF/MULTI-SPRING-SEAL.pdf', 1),
(3, 'Pump Seals - Component Seals - Reverse Balanced Seal', 'https://www.lecon.in/PDF/REVERSE-BALANCE.pdf', 1),
(4, 'Pump Seals - Component Seals - PTFE Bellow Seal', 'https://www.lecon.in/PDF/PTFE-BELLOW.pdf', 1),
(5, 'Pump Seals - Component Seals - Capsulated Spring Seal', 'https://www.lecon.in/PDF/CAPSULATED-SPRING.pdf', 1),
(6, 'Pump Seals - Component Seals - Metal Bellow Seal', 'https://www.lecon.in/PDF/METAL-BELLOW-SEAL.pdf', 1),
(7, 'Pump Seals - Component Seals - Conical Spring Seal', 'https://www.lecon.in/PDF/CONICAL-SPRING-SEAL.pdf', 1),
(8, 'Pump Seals - Component Seals - Elastomeric Bellow Seal', 'https://www.lecon.in/PDF/Elastomeric-Bellow-Seal.pdf', 1),
(9, 'Pump Seals - Component Seals - Elastomeric Bellow Seal', 'https://www.lecon.in/PDF/Elastomeric-Bellow-Seal-MG.pdf', 1),
(10, 'Pump Seals - Component Seals - Utility Seal', 'https://www.lecon.in/PDF/UTILITY-SEAL.pdf', 1),
(11, 'Pump Seals - Component Seals - Dairy Seal', 'https://www.lecon.in/PDF/DAIRY-SEAL.pdf', 1),
(12, 'Pump Seals - Component Seals - Textile Seal', 'https://www.lecon.in/PDF/TEXTILE-SEAL.pdf', 1),
(13, 'Pump Seals - Cartridge Seals - Single Cartridge Seal', 'https://www.lecon.in/PDF/Single-Cartridge-Seal.pdf', 1),
(14, 'Pump Seals - Cartridge Seals - Dual Cartridge Seal', 'https://www.lecon.in/PDF/Dual-Cartridge-Seal.pdf', 1),
(15, 'Pump Seals - Cartridge Seals - Heavy Duty Cartridge Seal', 'https://www.lecon.in/PDF/HEAVY-DUTY-CARTRIDGE-SEAL.pdf', 1),
(16, 'Pump Seals - Cartridge Seals - Metal Bellow Cartridge Seal', 'https://www.lecon.in/PDF/Metal-Bellow-Cartridge-Seal.pdf', 1),
(17, 'Agitator Seals - Wet Seal', 'https://www.lecon.in/PDF/AGITATOR-SEAL.pdf', 1),
(18, 'Agitator Seals - Dry Seal', 'https://www.lecon.in/PDF/DRY-SEAL.pdf', 1),
(19, 'Seal Support Systems - Thermosiphon', 'https://www.lecon.in/PDF/Thermosiphon-System.pdf', 1),
(20, 'Seal Support Systems - Cyclone Separator', 'https://www.lecon.in/PDF/Cyclon-Seperator.pdf', 1),
(21, 'Rotary Unions - General Purpose Union', 'https://www.lecon.in/PDF/Rotary-Union-LRU-150.pdf', 1),
(22, 'Rotary Unions - All Purpose Union', 'https://www.lecon.in/PDF/Rotary-Union-LRU-200.pdf', 1),
(23, 'Rotary Unions - Stainless Steel Union', 'https://www.lecon.in/PDF/Rotary-Union-LRU-250.pdf', 1),
(24, 'Rotary Unions - Rotating Union', 'https://www.lecon.in/PDF/Rotary-Union-LRU-300.pdf', 1);

-- --------------------------------------------------------

--
-- Table structure for table `visitor`
--

CREATE TABLE `visitor` (
  `v_id` int(11) NOT NULL,
  `bc_id` int(11) DEFAULT NULL,
  `e_id` int(11) DEFAULT NULL,
  `v_sid` text DEFAULT NULL,
  `v_name` varchar(100) DEFAULT NULL,
  `v_companyname` text DEFAULT NULL,
  `v_isdcode` int(11) DEFAULT NULL,
  `v_mobile` bigint(20) DEFAULT NULL,
  `v_email` text DEFAULT NULL,
  `v_services` text DEFAULT NULL,
  `v_requirement` text DEFAULT NULL,
  `v_chaptername` text DEFAULT NULL,
  `v_addedBy` varchar(100) DEFAULT NULL,
  `v_addedId` int(50) DEFAULT NULL,
  `v_addedDate` datetime DEFAULT NULL,
  `v_status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitor`
--

INSERT INTO `visitor` (`v_id`, `bc_id`, `e_id`, `v_sid`, `v_name`, `v_companyname`, `v_isdcode`, `v_mobile`, `v_email`, `v_services`, `v_requirement`, `v_chaptername`, `v_addedBy`, `v_addedId`, `v_addedDate`, `v_status`) VALUES
(1, 1, 1, '1,2', 'JAY DEEPAK SHAH', 'Drishya Solutions', 91, 8451811118, 'jayshah1408@gmail.com', 'Pump Seals - Component Seals - Single Spring Seal , Pump Seals - Component Seals - Multi Spring Seal', 'abcde', '', 'admin', 1, '2026-12-11 00:00:00', 1),
(2, 3, 1, '4', 'RAJ', 'Rajesh RPL', 91, 9808393393, 'jayshah1408@gmail.com', 'Pump Seals - Component Seals - PTFE Bellow Seal', 'abcde', 'Infinite', 'admin', 1, '2026-12-12 00:00:00', 0),
(3, 1, 1, '', 'Anand Mannan', 'Andevents', 91, 9821068528, 'eventsupport@andevents.in', '', '', '', 'admin', 1, '2026-12-12 00:00:00', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminmaster`
--
ALTER TABLE `adminmaster`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `businesscategory`
--
ALTER TABLE `businesscategory`
  ADD PRIMARY KEY (`bc_id`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`c_id`);

--
-- Indexes for table `country`
--
ALTER TABLE `country`
  ADD PRIMARY KEY (`country_id`);

--
-- Indexes for table `exhibition`
--
ALTER TABLE `exhibition`
  ADD PRIMARY KEY (`e_id`);

--
-- Indexes for table `guestlogin`
--
ALTER TABLE `guestlogin`
  ADD PRIMARY KEY (`gl_id`);

--
-- Indexes for table `inquiry`
--
ALTER TABLE `inquiry`
  ADD PRIMARY KEY (`i_id`);

--
-- Indexes for table `inquiryjourney`
--
ALTER TABLE `inquiryjourney`
  ADD PRIMARY KEY (`ij_id`);

--
-- Indexes for table `inquiryremarks`
--
ALTER TABLE `inquiryremarks`
  ADD PRIMARY KEY (`ir_id`);

--
-- Indexes for table `inquirysource`
--
ALTER TABLE `inquirysource`
  ADD PRIMARY KEY (`is_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `visitor`
--
ALTER TABLE `visitor`
  ADD PRIMARY KEY (`v_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminmaster`
--
ALTER TABLE `adminmaster`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `businesscategory`
--
ALTER TABLE `businesscategory`
  MODIFY `bc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `companies`
--
ALTER TABLE `companies`
  MODIFY `c_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `country`
--
ALTER TABLE `country`
  MODIFY `country_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=241;

--
-- AUTO_INCREMENT for table `exhibition`
--
ALTER TABLE `exhibition`
  MODIFY `e_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `guestlogin`
--
ALTER TABLE `guestlogin`
  MODIFY `gl_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inquiry`
--
ALTER TABLE `inquiry`
  MODIFY `i_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inquiryjourney`
--
ALTER TABLE `inquiryjourney`
  MODIFY `ij_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `inquiryremarks`
--
ALTER TABLE `inquiryremarks`
  MODIFY `ir_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inquirysource`
--
ALTER TABLE `inquirysource`
  MODIFY `is_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `s_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `visitor`
--
ALTER TABLE `visitor`
  MODIFY `v_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
