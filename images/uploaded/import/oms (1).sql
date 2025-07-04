-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: May 31, 2013 at 12:51 PM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `oms`
--

-- --------------------------------------------------------

--
-- Table structure for table `accountentry`
--

CREATE TABLE IF NOT EXISTS `accountentry` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(20) DEFAULT NULL,
  `date` text NOT NULL,
  `branch` varchar(20) NOT NULL,
  `doctorname` varchar(20) NOT NULL,
  `treatmentadvised` varchar(40) NOT NULL,
  `treatmentdone` varchar(40) NOT NULL,
  `paid` varchar(20) NOT NULL,
  `balance` varchar(20) NOT NULL,
  `type` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `accountentry`
--


-- --------------------------------------------------------

--
-- Table structure for table `activeusers`
--

CREATE TABLE IF NOT EXISTS `activeusers` (
  `admin_id` int(11) NOT NULL DEFAULT '0',
  `username` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT '2021-10-26 00:00:00',
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `activeusers`
--


-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE IF NOT EXISTS `admin_login` (
  `admin_id` int(20) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `code` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `role` varchar(50) NOT NULL,
  `mobileno` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`admin_id`, `username`, `password`, `code`, `clinicname`, `role`, `mobileno`, `email`, `createddate`, `modifieddate`, `status`) VALUES
(1, 'adyar', 'adyar', 'OMS0002', 'chennaidentalcentre', 'Owner', '7667557667', 'chennaidentalcare@gmail.com', '2013-05-03 12:35:57', '', 'Active'),
(2, 'chrompet', 'chrompet', 'OMS0002', 'chennaidentalcentre', 'Owner', '7667557667', 'chennaidentalcare@gmail.com', '2013-05-03 12:36:45', '', 'Active'),
(3, 'cdcecr', 'cdcecr', 'OMS0003', 'chennaidentalcentre', 'Owner', '7667557667', 'chennaidentalcare@gmail.com', '2013-05-03 12:37:43', '', 'Active'),
(4, 'cdcomr', 'cdcomr', 'OMS0004', 'chennaidentalcentre', 'Owner', '7667557667', 'chennaidentalcare@gmail.com', '2013-05-03 12:38:10', '', 'Active'),
(5, 'cdctrc', 'cdctrc', 'OMS0005', 'chennaidentalcentre', 'Owner', '7667557667', 'chennaidentalcare@gmail.com', '2013-05-03 12:39:19', '', 'Active'),
(6, 'mvdental', 'mvdental', 'OMS0006', 'mvdentalcentre', 'Owner', '9003719646', 'maniharun@mvdentalcentres.com', '2013-05-03 12:42:47', '', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `bannerinfo`
--

CREATE TABLE IF NOT EXISTS `bannerinfo` (
  `bannerid` int(20) NOT NULL AUTO_INCREMENT,
  `address` varchar(150) NOT NULL,
  `bannerimage` varchar(50) NOT NULL,
  `theme` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`bannerid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `bannerinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `clinicalfinding`
--

CREATE TABLE IF NOT EXISTS `clinicalfinding` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `pat_type` varchar(50) NOT NULL,
  `teeth` varchar(150) NOT NULL,
  `note` varchar(150) NOT NULL,
  `note_other` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `patientname` varchar(50) NOT NULL,
  `patientid` int(20) NOT NULL,
  `clinicname` varchar(50) NOT NULL,
  `auto_value` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `clinicalfinding`
--


-- --------------------------------------------------------

--
-- Table structure for table `clinicfind`
--

CREATE TABLE IF NOT EXISTS `clinicfind` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `clinicname` varchar(100) NOT NULL,
  `Stains` varchar(100) NOT NULL,
  `MobileTooth` varchar(100) NOT NULL,
  `Calculus` varchar(100) NOT NULL,
  `menu` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `clinicfind`
--


-- --------------------------------------------------------

--
-- Table structure for table `clinicfinddetails`
--

CREATE TABLE IF NOT EXISTS `clinicfinddetails` (
  `cfindid` int(20) NOT NULL AUTO_INCREMENT,
  `clinicfind` varchar(100) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`cfindid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `clinicfinddetails`
--


-- --------------------------------------------------------

--
-- Table structure for table `clinicinfo`
--

CREATE TABLE IF NOT EXISTS `clinicinfo` (
  `clinicid` int(20) NOT NULL AUTO_INCREMENT,
  `clinicdoctor` varchar(50) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `address1` varchar(150) NOT NULL,
  `address2` varchar(150) NOT NULL,
  `city` varchar(100) NOT NULL,
  `pincode` varchar(50) NOT NULL,
  `clinicno` varchar(50) NOT NULL,
  `mobileno` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`clinicid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `clinicinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `date`
--

CREATE TABLE IF NOT EXISTS `date` (
  `date` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `date`
--

INSERT INTO `date` (`date`) VALUES
(1),
(2),
(3),
(4),
(5),
(6),
(7),
(8),
(9),
(10),
(11),
(12),
(13),
(14),
(15),
(16),
(17),
(18),
(19),
(20),
(21),
(22),
(23),
(24),
(25),
(26),
(27),
(28),
(29),
(30),
(31);

-- --------------------------------------------------------

--
-- Table structure for table `doctorinfo`
--

CREATE TABLE IF NOT EXISTS `doctorinfo` (
  `doctorid` int(20) NOT NULL AUTO_INCREMENT,
  `registerno` varchar(50) NOT NULL,
  `doctorname` varchar(100) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `address` varchar(150) NOT NULL,
  `mobileno` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`doctorid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `doctorinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `image`
--

CREATE TABLE IF NOT EXISTS `image` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patientid` int(20) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `pat_name` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `treatmentname` varchar(50) NOT NULL,
  `photo` varchar(300) NOT NULL,
  `date` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `image`
--


-- --------------------------------------------------------

--
-- Table structure for table `import_data`
--

CREATE TABLE IF NOT EXISTS `import_data` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `file` varchar(300) NOT NULL,
  `date` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `import_data`
--


-- --------------------------------------------------------

--
-- Table structure for table `inactiveusers`
--

CREATE TABLE IF NOT EXISTS `inactiveusers` (
  `admin_id` int(11) NOT NULL DEFAULT '0',
  `username` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inactiveusers`
--


-- --------------------------------------------------------

--
-- Table structure for table `jqcalendar`
--

CREATE TABLE IF NOT EXISTS `jqcalendar` (
  `Id` int(11) NOT NULL AUTO_INCREMENT,
  `Subject` varchar(1000) CHARACTER SET utf8 DEFAULT NULL,
  `patientname` varchar(100) NOT NULL,
  `Location` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `Description` char(50) DEFAULT NULL,
  `StartTime` datetime NOT NULL,
  `EndTime` datetime NOT NULL,
  `IsAllDayEvent` smallint(6) NOT NULL,
  `Color` varchar(200) CHARACTER SET utf8 DEFAULT NULL,
  `RecurringRule` varchar(500) CHARACTER SET utf8 DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `jqcalendar`
--


-- --------------------------------------------------------

--
-- Table structure for table `labdetails`
--

CREATE TABLE IF NOT EXISTS `labdetails` (
  `labid` int(20) NOT NULL AUTO_INCREMENT,
  `labname` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `mobileno` bigint(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`labid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `labdetails`
--


-- --------------------------------------------------------

--
-- Table structure for table `list_type`
--

CREATE TABLE IF NOT EXISTS `list_type` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `type` varchar(40) NOT NULL,
  `type_name` varchar(40) NOT NULL,
  `clinicname` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `list_type`
--


-- --------------------------------------------------------

--
-- Table structure for table `logreport`
--

CREATE TABLE IF NOT EXISTS `logreport` (
  `logid` int(20) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  `ip` text NOT NULL,
  `logindate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `logoutdate` text NOT NULL,
  PRIMARY KEY (`logid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `logreport`
--

INSERT INTO `logreport` (`logid`, `username`, `clinicname`, `status`, `ip`, `logindate`, `logoutdate`) VALUES
(1, 'cdcecr', 'chennaidentalcentre', 'Active', '127.0.0.1', '2013-05-31 11:23:56', '');

-- --------------------------------------------------------

--
-- Table structure for table `masterlogreport`
--

CREATE TABLE IF NOT EXISTS `masterlogreport` (
  `logid` int(20) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `ip` text NOT NULL,
  `logindate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `logoutdate` text NOT NULL,
  PRIMARY KEY (`logid`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `masterlogreport`
--

INSERT INTO `masterlogreport` (`logid`, `username`, `status`, `ip`, `logindate`, `logoutdate`) VALUES
(1, 'master', 'Inactive', '127.0.0.1', '2013-04-20 16:35:46', '2013-04-20 16:36:05'),
(2, 'master', 'Inactive', '127.0.0.1', '2013-04-20 16:38:43', '2013-04-20 17:01:44'),
(3, 'master', 'Inactive', '127.0.0.1', '2013-04-26 16:05:10', '2013-04-26 16:05:25'),
(4, 'master', 'Inactive', '127.0.0.1', '2013-05-03 12:33:28', '2013-05-03 12:44:31'),
(5, 'master', 'Inactive', '127.0.0.1', '2013-05-03 12:46:23', '2013-05-03 12:50:19'),
(6, 'cdcmaster', 'Inactive', '127.0.0.1', '2013-05-03 12:57:53', '2013-05-03 12:59:41'),
(7, 'cdcmaster', 'Inactive', '127.0.0.1', '2013-05-03 13:09:53', '2013-05-03 13:17:56');

-- --------------------------------------------------------

--
-- Table structure for table `master_login`
--

CREATE TABLE IF NOT EXISTS `master_login` (
  `master_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `mobileno` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`master_id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `master_login`
--

INSERT INTO `master_login` (`master_id`, `username`, `password`, `mobileno`, `email`, `createddate`, `modifieddate`, `status`) VALUES
(1, 'cdcmaster', 'cdcmaster', '7667557667', 'chennaidentalcare@gmail.com', '2013-03-21 16:54:01', '', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `medicalallergic`
--

CREATE TABLE IF NOT EXISTS `medicalallergic` (
  `allergic` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `medicalallergic`
--


-- --------------------------------------------------------

--
-- Table structure for table `medicalhistory`
--

CREATE TABLE IF NOT EXISTS `medicalhistory` (
  `history` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `medicalhistory`
--

INSERT INTO `medicalhistory` (`history`, `clinicname`, `createddate`, `createdperson`, `modifieddate`, `status`) VALUES
('Hypertension', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Blood Pressure', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Diabetic', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Anaemic', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Epileptic', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Asthamatic', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Peptic Ulcer', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Gastritis', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Acidity', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Anticoagulant Therapy', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Hypotension', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Lactation', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Neuro Problems', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Pregnancy 1 Trimester', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Pregnancy 2 Trimester', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Pregnancy 3 Trimester', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('Hepatitis', 'testuser', '0000-00-00 00:00:00', '', '', ''),
('testuser', 'testuser', '2013-04-15 17:31:19', 'testuser', '', 'Active'),
('testuser11', 'testuser', '2013-04-20 15:43:34', 'testuser', '', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `medicalmedication`
--

CREATE TABLE IF NOT EXISTS `medicalmedication` (
  `medication` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `medicalmedication`
--


-- --------------------------------------------------------

--
-- Table structure for table `medicineinfo`
--

CREATE TABLE IF NOT EXISTS `medicineinfo` (
  `medicineid` int(20) NOT NULL AUTO_INCREMENT,
  `medicinename` varchar(50) NOT NULL,
  `medicinetype` varchar(50) NOT NULL,
  `clinicname` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`medicineid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `medicineinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `medicinetypeinfo`
--

CREATE TABLE IF NOT EXISTS `medicinetypeinfo` (
  `typeid` int(20) NOT NULL AUTO_INCREMENT,
  `medicinetype` varchar(50) NOT NULL,
  `clinicname` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`typeid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `medicinetypeinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `messagetypedetails`
--

CREATE TABLE IF NOT EXISTS `messagetypedetails` (
  `typeid` int(20) NOT NULL AUTO_INCREMENT,
  `messagetype` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`typeid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `messagetypedetails`
--


-- --------------------------------------------------------

--
-- Table structure for table `month`
--

CREATE TABLE IF NOT EXISTS `month` (
  `month` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `month`
--

INSERT INTO `month` (`month`) VALUES
('January'),
('February'),
('March'),
('April'),
('May '),
('June'),
('July'),
('August'),
('September'),
('October'),
('November'),
('December');

-- --------------------------------------------------------

--
-- Table structure for table `patientappointment`
--

CREATE TABLE IF NOT EXISTS `patientappointment` (
  `appid` int(20) NOT NULL AUTO_INCREMENT,
  `patientid` int(20) NOT NULL,
  `patientname` varchar(50) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `age` int(20) NOT NULL,
  `mobileno` varchar(50) NOT NULL,
  `appointmentdate` varchar(50) NOT NULL,
  `time` varchar(30) NOT NULL,
  `treatmentname` varchar(50) NOT NULL,
  `doctorname` varchar(50) NOT NULL,
  `customerspecification` varchar(200) NOT NULL,
  `chairno` varchar(20) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` varchar(50) NOT NULL,
  PRIMARY KEY (`appid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `patientappointment`
--


-- --------------------------------------------------------

--
-- Table structure for table `patient_home`
--

CREATE TABLE IF NOT EXISTS `patient_home` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `patientid` int(20) NOT NULL,
  `complaint` varchar(500) NOT NULL,
  `history` varchar(500) NOT NULL,
  `allergic` varchar(500) NOT NULL,
  `medication` varchar(500) NOT NULL,
  `notes` varchar(500) NOT NULL,
  `image` varchar(100) NOT NULL,
  `pat_name` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `patient_home`
--


-- --------------------------------------------------------

--
-- Table structure for table `patient_laborder`
--

CREATE TABLE IF NOT EXISTS `patient_laborder` (
  `order_id` int(20) NOT NULL AUTO_INCREMENT,
  `patientid` varchar(50) NOT NULL,
  `patientname` varchar(50) NOT NULL,
  `list` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `listothers` varchar(250) NOT NULL,
  `listothers1` varchar(50) NOT NULL,
  `listothers2` varchar(50) NOT NULL,
  `listothers3` varchar(50) NOT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `created_date` varchar(50) NOT NULL,
  `order_date` varchar(50) NOT NULL,
  `delivery_date` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL,
  `labname` varchar(50) NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `patient_laborder`
--


-- --------------------------------------------------------

--
-- Table structure for table `patient_profile`
--

CREATE TABLE IF NOT EXISTS `patient_profile` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `patientid` int(20) NOT NULL,
  `pat_name` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `date` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `patient_profile`
--


-- --------------------------------------------------------

--
-- Table structure for table `patient_registeration`
--

CREATE TABLE IF NOT EXISTS `patient_registeration` (
  `patientid` int(20) NOT NULL,
  `patientname` varchar(50) NOT NULL,
  `patienttype` varchar(50) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `date` varchar(50) NOT NULL,
  `month` varchar(50) NOT NULL,
  `year` varchar(50) NOT NULL,
  `age` int(20) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `address` varchar(150) NOT NULL,
  `mobileno` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `createddate` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `patient_registeration`
--


-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE IF NOT EXISTS `payments` (
  `paymentid` int(20) NOT NULL AUTO_INCREMENT,
  `patientname` varchar(100) NOT NULL,
  `mobileno` varchar(50) NOT NULL,
  `patientid` int(20) NOT NULL,
  `appointmentdate` varchar(50) NOT NULL,
  `time` varchar(50) NOT NULL,
  `treatmentname` varchar(200) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `doctorname` varchar(50) NOT NULL,
  `total` int(20) NOT NULL,
  `discount` int(20) NOT NULL,
  `need` int(20) NOT NULL,
  `paid` int(20) NOT NULL,
  `balance` int(20) NOT NULL,
  `paymentmode` varchar(20) NOT NULL,
  `paymentdate` varchar(50) NOT NULL,
  PRIMARY KEY (`paymentid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `payments`
--


-- --------------------------------------------------------

--
-- Table structure for table `prepost_upload`
--

CREATE TABLE IF NOT EXISTS `prepost_upload` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patientid` int(20) NOT NULL,
  `admin_name` varchar(100) NOT NULL,
  `pat_name` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `pre_photo` varchar(300) NOT NULL,
  `pretreatmentname` varchar(50) NOT NULL,
  `post_photo` varchar(300) NOT NULL,
  `posttreatmentname` varchar(50) NOT NULL,
  `date` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `prepost_upload`
--


-- --------------------------------------------------------

--
-- Table structure for table `prescription`
--

CREATE TABLE IF NOT EXISTS `prescription` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `patientid` int(11) NOT NULL,
  `patientname` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `medicine` varchar(100) NOT NULL,
  `total` varchar(100) NOT NULL,
  `morning` varchar(100) NOT NULL,
  `noon` varchar(100) NOT NULL,
  `night` varchar(100) NOT NULL,
  `days` int(100) NOT NULL,
  `food` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `prescription`
--


-- --------------------------------------------------------

--
-- Table structure for table `remainder`
--

CREATE TABLE IF NOT EXISTS `remainder` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `clinicname` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `reminderdate` varchar(50) NOT NULL,
  `date` int(20) NOT NULL,
  `month` varchar(50) NOT NULL,
  `year` int(20) NOT NULL,
  `time` varchar(50) NOT NULL,
  `message` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `remainder`
--


-- --------------------------------------------------------

--
-- Table structure for table `scalingpendingcases`
--

CREATE TABLE IF NOT EXISTS `scalingpendingcases` (
  `sid` int(20) NOT NULL AUTO_INCREMENT,
  `tid` int(20) NOT NULL,
  `patientname` varchar(100) NOT NULL,
  `treatmentname` varchar(200) NOT NULL,
  `notes` varchar(200) NOT NULL,
  PRIMARY KEY (`sid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `scalingpendingcases`
--


-- --------------------------------------------------------

--
-- Table structure for table `temptreatmentplan`
--

CREATE TABLE IF NOT EXISTS `temptreatmentplan` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `pat_type` varchar(100) NOT NULL,
  `teeth` varchar(50) NOT NULL,
  `note` varchar(50) NOT NULL,
  `note_other` varchar(50) NOT NULL,
  `auto_value` varchar(100) NOT NULL,
  `treatmentname` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `doctorname` varchar(100) NOT NULL,
  `treatmentdate` varchar(50) NOT NULL,
  `patientname` varchar(100) NOT NULL,
  `notes` varchar(200) NOT NULL,
  `patientid` int(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `temptreatmentplan`
--


-- --------------------------------------------------------

--
-- Table structure for table `time`
--

CREATE TABLE IF NOT EXISTS `time` (
  `time` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `time`
--

INSERT INTO `time` (`time`) VALUES
('8:00 AM'),
('8:30 AM'),
('9:00 AM'),
('9:30 AM'),
('10:00 AM'),
('10:30 AM'),
('11:00 AM'),
('11:30 AM'),
('12:00 PM'),
('12:30 PM'),
('1:00 PM'),
('1:30 PM'),
('2:00 PM'),
('2:30 PM'),
('3:00 PM'),
('3:30 PM'),
('4:00 PM'),
('4:30 PM'),
('5:00 PM'),
('5:30 PM'),
('6:00 PM'),
('6:30 PM'),
('7:00 PM'),
('7:30 PM'),
('8:00 PM'),
('8:30 PM'),
('9:00 PM'),
('9:30 PM'),
('10:00 PM'),
('10:30 PM'),
('11:00 PM'),
('11:30 PM'),
('12:00 AM'),
('12:30 AM'),
('1:00 AM'),
('1:30 AM'),
('2:00 AM'),
('2:30 AM'),
('3:00 AM'),
('3:30 AM'),
('4:00 AM'),
('4:30 AM'),
('5:00 AM'),
('5:30 AM'),
('6:00 AM'),
('6:30 AM'),
('7:00 AM'),
('7:30 AM');

-- --------------------------------------------------------

--
-- Table structure for table `totaladmin`
--

CREATE TABLE IF NOT EXISTS `totaladmin` (
  `admin_id` int(11) NOT NULL DEFAULT '0',
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `code` varchar(50) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `role` varchar(50) NOT NULL,
  `mobileno` varchar(30) NOT NULL,
  `email` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totaladmin`
--


-- --------------------------------------------------------

--
-- Table structure for table `totalappointments`
--

CREATE TABLE IF NOT EXISTS `totalappointments` (
  `appid` int(20) NOT NULL DEFAULT '0',
  `patientid` int(20) NOT NULL,
  `treatmentname` varchar(50) NOT NULL,
  `doctorname` varchar(50) NOT NULL,
  `appointmentdate` varchar(50) NOT NULL,
  `time` varchar(30) NOT NULL,
  `customerspecification` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totalappointments`
--


-- --------------------------------------------------------

--
-- Table structure for table `totalpatientclinical`
--

CREATE TABLE IF NOT EXISTS `totalpatientclinical` (
  `id` int(20) NOT NULL DEFAULT '0',
  `patientid` int(20) NOT NULL,
  `date` varchar(50) NOT NULL,
  `teeth` varchar(150) NOT NULL,
  `note` varchar(150) NOT NULL,
  `note_other` varchar(50) NOT NULL,
  `auto_value` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totalpatientclinical`
--


-- --------------------------------------------------------

--
-- Table structure for table `totalpatientlaborders`
--

CREATE TABLE IF NOT EXISTS `totalpatientlaborders` (
  `order_id` int(20) NOT NULL DEFAULT '0',
  `created_date` varchar(50) NOT NULL,
  `order_date` varchar(50) NOT NULL,
  `patientid` varchar(50) NOT NULL,
  `list` varchar(50) NOT NULL,
  `delivery_date` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL,
  `labname` varchar(50) NOT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `listothers` varchar(250) NOT NULL,
  `listothers1` varchar(50) NOT NULL,
  `listothers2` varchar(50) NOT NULL,
  `listothers3` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totalpatientlaborders`
--


-- --------------------------------------------------------

--
-- Table structure for table `totalpayments`
--

CREATE TABLE IF NOT EXISTS `totalpayments` (
  `paymentid` int(20) NOT NULL DEFAULT '0',
  `patientid` int(20) NOT NULL,
  `treatmentname` varchar(200) NOT NULL,
  `appointmentdate` varchar(50) NOT NULL,
  `doctorname` varchar(50) NOT NULL,
  `paid` int(20) NOT NULL,
  `balance` int(20) NOT NULL,
  `paymentmode` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totalpayments`
--


-- --------------------------------------------------------

--
-- Table structure for table `totalprescriptiondetails`
--

CREATE TABLE IF NOT EXISTS `totalprescriptiondetails` (
  `id` int(100) NOT NULL DEFAULT '0',
  `patientid` int(11) NOT NULL,
  `medicine` varchar(100) NOT NULL,
  `total` varchar(100) NOT NULL,
  `morning` varchar(100) NOT NULL,
  `noon` varchar(100) NOT NULL,
  `night` varchar(100) NOT NULL,
  `days` int(100) NOT NULL,
  `food` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totalprescriptiondetails`
--


-- --------------------------------------------------------

--
-- Table structure for table `totalremainder`
--

CREATE TABLE IF NOT EXISTS `totalremainder` (
  `id` int(20) NOT NULL DEFAULT '0',
  `clinicname` varchar(100) NOT NULL,
  `title` varchar(100) NOT NULL,
  `reminderdate` varchar(50) NOT NULL,
  `date` int(20) NOT NULL,
  `month` varchar(50) NOT NULL,
  `year` int(20) NOT NULL,
  `time` varchar(50) NOT NULL,
  `message` varchar(150) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00',
  `modifieddate` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totalremainder`
--


-- --------------------------------------------------------

--
-- Table structure for table `totaltreatmentdone`
--

CREATE TABLE IF NOT EXISTS `totaltreatmentdone` (
  `id` int(100) NOT NULL DEFAULT '0',
  `patname` varchar(100) NOT NULL,
  `patientid` varchar(100) NOT NULL,
  `treatment` varchar(200) NOT NULL,
  `teeth` varchar(50) NOT NULL,
  `note_other` varchar(50) NOT NULL,
  `auto_value` varchar(100) NOT NULL,
  `paymentdate` text NOT NULL,
  `doctorname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totaltreatmentdone`
--


-- --------------------------------------------------------

--
-- Table structure for table `totaltreatmentplan`
--

CREATE TABLE IF NOT EXISTS `totaltreatmentplan` (
  `id` int(10) NOT NULL DEFAULT '0',
  `patientid` int(20) NOT NULL,
  `patientname` varchar(100) NOT NULL,
  `treatmentname` varchar(100) NOT NULL,
  `auto_value` varchar(100) NOT NULL,
  `teeth` varchar(50) NOT NULL,
  `doctorname` varchar(100) NOT NULL,
  `treatmentdate` varchar(50) NOT NULL,
  `note_other` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `totaltreatmentplan`
--


-- --------------------------------------------------------

--
-- Table structure for table `treatmentadvisedinfo`
--

CREATE TABLE IF NOT EXISTS `treatmentadvisedinfo` (
  `tadvisedid` int(20) NOT NULL AUTO_INCREMENT,
  `treatment` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`tadvisedid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treatmentadvisedinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `treatmentappinfo`
--

CREATE TABLE IF NOT EXISTS `treatmentappinfo` (
  `tappid` int(20) NOT NULL AUTO_INCREMENT,
  `treatmentname` varchar(50) NOT NULL,
  `clinicname` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`tappid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treatmentappinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `treatmentdone`
--

CREATE TABLE IF NOT EXISTS `treatmentdone` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `pat_type` varchar(10) NOT NULL,
  `teeth` varchar(50) NOT NULL,
  `note_other` varchar(50) NOT NULL,
  `treatment` varchar(200) NOT NULL,
  `type` varchar(100) NOT NULL,
  `paymentdate` text NOT NULL,
  `paymentmode` varchar(50) NOT NULL,
  `patientid` varchar(100) NOT NULL,
  `patname` varchar(100) NOT NULL,
  `clinicname` varchar(50) NOT NULL,
  `doctorname` varchar(50) NOT NULL,
  `auto_value` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treatmentdone`
--


-- --------------------------------------------------------

--
-- Table structure for table `treatmentdoneinfo`
--

CREATE TABLE IF NOT EXISTS `treatmentdoneinfo` (
  `tdoneid` int(20) NOT NULL AUTO_INCREMENT,
  `treatment` varchar(50) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`tdoneid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treatmentdoneinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `treatmentinfo`
--

CREATE TABLE IF NOT EXISTS `treatmentinfo` (
  `treatmentid` int(20) NOT NULL AUTO_INCREMENT,
  `treatmentname` varchar(50) NOT NULL,
  `clinicname` varchar(100) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `createdperson` varchar(50) NOT NULL,
  `modifieddate` text NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`treatmentid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treatmentinfo`
--


-- --------------------------------------------------------

--
-- Table structure for table `treatmentplan`
--

CREATE TABLE IF NOT EXISTS `treatmentplan` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `pat_type` varchar(100) NOT NULL,
  `teeth` varchar(50) NOT NULL,
  `note` varchar(50) NOT NULL,
  `note_other` varchar(50) NOT NULL,
  `auto_value` varchar(100) NOT NULL,
  `treatmentname` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `doctorname` varchar(100) NOT NULL,
  `treatmentdate` varchar(50) NOT NULL,
  `patientname` varchar(100) NOT NULL,
  `patientid` int(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treatmentplan`
--


-- --------------------------------------------------------

--
-- Table structure for table `treat_note`
--

CREATE TABLE IF NOT EXISTS `treat_note` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `note` varchar(50) NOT NULL,
  `patientname` varchar(50) NOT NULL,
  `menu` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treat_note`
--


-- --------------------------------------------------------

--
-- Table structure for table `treat_plan_notes`
--

CREATE TABLE IF NOT EXISTS `treat_plan_notes` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `clinicname` varchar(150) NOT NULL,
  `filling` varchar(100) NOT NULL,
  `ortho` varchar(100) NOT NULL,
  `prosthesis` varchar(100) NOT NULL,
  `esthetic` varchar(100) NOT NULL,
  `RCT` varchar(200) NOT NULL,
  `createddate` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `modifieddate` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treat_plan_notes`
--


-- --------------------------------------------------------

--
-- Table structure for table `treat_teeth`
--

CREATE TABLE IF NOT EXISTS `treat_teeth` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `teeth` varchar(50) NOT NULL,
  `patientname` varchar(50) NOT NULL,
  `menu` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

--
-- Dumping data for table `treat_teeth`
--


-- --------------------------------------------------------

--
-- Table structure for table `uploadedfiles`
--

CREATE TABLE IF NOT EXISTS `uploadedfiles` (
  `admin_name` varchar(100) NOT NULL,
  `clinicname` varchar(150) NOT NULL,
  `file` varchar(300) NOT NULL,
  `date` varchar(100) NOT NULL,
  `status` varchar(50) NOT NULL,
  `id` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `uploadedfiles`
--


-- --------------------------------------------------------

--
-- Table structure for table `year`
--

CREATE TABLE IF NOT EXISTS `year` (
  `year` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `year`
--

INSERT INTO `year` (`year`) VALUES
('1910'),
('1911'),
('1912'),
('1913'),
('1914'),
('1915'),
('1916'),
('1917'),
('1918'),
('1919'),
('1920'),
('1921'),
('1922'),
('1923'),
('1924'),
('1925'),
('1926'),
('1927'),
('1928'),
('1929'),
('1930'),
('1931'),
('1932'),
('1933'),
('1934'),
('1935'),
('1936'),
('1937'),
('1938'),
('1939'),
('1940'),
('1941'),
('1942'),
('1943'),
('1944'),
('1945'),
('1946'),
('1947'),
('1948'),
('1949'),
('1950'),
('1951'),
('1952'),
('1953'),
('1954'),
('1955'),
('1956'),
('1957'),
('1958'),
('1959'),
('1960'),
('1961'),
('1962'),
('1963'),
('1964'),
('1965'),
('1966'),
('1967'),
('1968'),
('1969'),
('1970'),
('1971'),
('1972'),
('1973'),
('1974'),
('1975'),
('1976'),
('1977'),
('1978'),
('1979'),
('1980'),
('1981'),
('1982'),
('1983'),
('1984'),
('1985'),
('1986'),
('1987'),
('1988'),
('1989'),
('1990'),
('1991'),
('1992'),
('1993'),
('1994'),
('1995'),
('1996'),
('1997'),
('1998'),
('1999'),
('2000'),
('2001'),
('2002'),
('2003'),
('2004'),
('2005'),
('2006'),
('2007'),
('2008'),
('2009'),
('2010'),
('2011'),
('2012'),
('2013'),
('2014'),
('2015'),
('2016'),
('2017'),
('2018'),
('2019'),
('2020'),
('2021'),
('2022'),
('2023'),
('2024'),
('2025'),
('2026'),
('2027'),
('2028'),
('2029'),
('2030'),
('2031'),
('2032'),
('2033'),
('2034'),
('2035'),
('2036'),
('2037'),
('2038'),
('2039'),
('2040'),
('2041'),
('2042'),
('2043'),
('2044'),
('2045'),
('2046'),
('2047'),
('2048'),
('2049'),
('2050'),
('2051'),
('2052'),
('2053'),
('2054'),
('2055'),
('2056'),
('2057'),
('2058'),
('2059'),
('2060');
