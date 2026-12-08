-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 08, 2026 at 02:23 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250030`
--

-- --------------------------------------------------------

--
-- Table structure for table `Courses`
--

CREATE TABLE `Courses` (
  `CourseID` varchar(36) NOT NULL,
  `CourseName` varchar(255) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `Description` text DEFAULT NULL,
  `AltImage` varchar(255) DEFAULT NULL,
  `CourseLevel` varchar(50) DEFAULT NULL,
  `CourseLength` varchar(36) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Courses`
--

INSERT INTO `Courses` (`CourseID`, `CourseName`, `Image`, `Description`, `AltImage`, `CourseLevel`, `CourseLength`) VALUES
('C1', 'Full Stack Development', 'https://cdn.pixabay.com/photo/2018/05/18/15/30/web-design-3411373_640.jpg', 'This module familiarises you with various tools and methodologies for full-stack web development, encompassing both front-end and back-end software. Lecture content delves into technologies required to create and maintain secure, dynamic websites, incorporating server-side scripting languages and databases. Additionally, students will code the design and implementation of front-end interfaces. Workshop sessions provide hands-on practice, allowing students to apply lecture concepts by developing their websites.', 'Full Stack', 'Medium', '12 Weeks'),
('C2', 'Object-Oriented Design and Programming', 'https://cdn.pixabay.com/photo/2018/05/18/15/30/web-design-3411373_640.jpg', 'This module aims to familiarise students with object-oriented design and programming, along with industry-standard methods and techniques for development. It builds upon students\' prior knowledge of fundamental programming techniques. Students will delve into essential object-oriented concepts like class design, encapsulation, inheritance, composition, abstract classes, and interfaces, using Java programming language. Additionally, they\'ll learn about industry-standard approaches to development including version control, testing, test-driven development, and the creation of professional-grade software documentation like APIs. Security concerns in software design will also be introduced.', 'Object-Oriented Design and Programming', 'Medium', '12 Weeks'),
('C3', 'Concepts and Technologies of AI', 'https://cdn.pixabay.com/photo/2018/05/18/15/30/web-design-3411373_640.jpg', 'This module offers an introduction to different tools, techniques, and applications of artificial intelligence (AI). Through lectures and workshops, students will explore various AI technologies and have hands-on experience implementing practical AI solutions in software. Additionally, students will have the opportunity to research current innovations in AI and understand its status as a disruptive technology, contributing to their portfolio.', 'Concepts and Technologies of AI', 'Hard', '24 Weeks'),
('C4', 'Computational Mathematics', 'https://cdn.pixabay.com/photo/2018/05/18/15/30/web-design-3411373_640.jpg', 'In this module, you\'ll delve into essential concepts in computational mathematics and adopt a specific problem-solving mindset. Both mathematics and computer programming foster precise thinking, essential for tackling problems that demand accurate solutions. Moreover, the module aims to enhance your programming skills, emphasising the importance of mathematical reasoning. You\'ll gain hands-on experience in Python programming, a widely used language in commercial data processing. Covered topics include sets and relations, number systems, sequences, iterations, Boolean algebra, parity, invariance, finite strategy games, recursion, polynomials, probability, matrices, and basic graph theory.', 'Computational Mathematics', 'Easy', '12 Weeks');

-- --------------------------------------------------------

--
-- Table structure for table `CoursesInstructor`
--

CREATE TABLE `CoursesInstructor` (
  `CourseID` varchar(36) NOT NULL,
  `InstructorID` varchar(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CoursesInstructor`
--

INSERT INTO `CoursesInstructor` (`CourseID`, `InstructorID`) VALUES
('C1', 'I1'),
('C4', 'I1'),
('C1', 'I2'),
('C2', 'I3'),
('C2', 'I4'),
('C3', 'I5'),
('C4', 'I5'),
('C3', 'I6'),
('C3', 'I7');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_instructor`
-- (See below for the actual view)
--
CREATE TABLE `course_instructor` (
`CourseID` varchar(36)
,`CourseName` varchar(255)
,`CourseLevel` varchar(50)
,`CourseLength` varchar(36)
,`InstructorID` varchar(36)
,`InstructorName` varchar(255)
);

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhone`
--

CREATE TABLE `CustomerPhone` (
  `PhoneID` int(11) NOT NULL,
  `CustomerID` int(11) DEFAULT NULL,
  `PhoneNo` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhone`
--

INSERT INTO `CustomerPhone` (`PhoneID`, `CustomerID`, `PhoneNo`) VALUES
(1, 1, '9841000001'),
(2, 1, '9841000009'),
(3, 2, '9862000002');

-- --------------------------------------------------------

--
-- Table structure for table `Customers`
--

CREATE TABLE `Customers` (
  `CustomerID` int(11) NOT NULL,
  `CustomerName` varchar(255) NOT NULL,
  `Address` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customers`
--

INSERT INTO `Customers` (`CustomerID`, `CustomerName`, `Address`) VALUES
(1, 'Anisha Gurung', 'Kathmandu'),
(2, 'Sunita Rai', 'Kathmandu'),
(3, 'Rajan Thapa', 'Pokhara'),
(4, 'Ram Gurung', 'Chitwan');

-- --------------------------------------------------------

--
-- Stand-in structure for view `Customer_KTM_View`
-- (See below for the actual view)
--
CREATE TABLE `Customer_KTM_View` (
);

-- --------------------------------------------------------

--
-- Table structure for table `Instructor`
--

CREATE TABLE `Instructor` (
  `InstructorID` varchar(36) NOT NULL,
  `InstructorName` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Instructor`
--

INSERT INTO `Instructor` (`InstructorID`, `InstructorName`) VALUES
('I1', 'Aarav Thapa'),
('I2', 'Aria Gurung'),
('I3', 'Kian Rana'),
('I4', 'Navya Lama'),
('I5', 'Neel Shrestha'),
('I6', 'Diya Malla '),
('I7', 'Aarav Shrestha');

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(255) NOT NULL,
  `Price` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`) VALUES
(1, 'Wireless Mouse', 850),
(2, 'USB-C Cable', 350),
(3, 'Pendrive', 480);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Courses`
--
ALTER TABLE `Courses`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `CoursesInstructor`
--
ALTER TABLE `CoursesInstructor`
  ADD PRIMARY KEY (`CourseID`,`InstructorID`),
  ADD KEY `InstructorID` (`InstructorID`);

--
-- Indexes for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD PRIMARY KEY (`PhoneID`),
  ADD UNIQUE KEY `PhoneNo` (`PhoneNo`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Customers`
--
ALTER TABLE `Customers`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `Instructor`
--
ALTER TABLE `Instructor`
  ADD PRIMARY KEY (`InstructorID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  MODIFY `PhoneID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `Customers`
--
ALTER TABLE `Customers`
  MODIFY `CustomerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `course_instructor`
--
DROP TABLE IF EXISTS `course_instructor`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250030`@`localhost` SQL SECURITY DEFINER VIEW `course_instructor`  AS SELECT `c`.`CourseID` AS `CourseID`, `c`.`CourseName` AS `CourseName`, `c`.`CourseLevel` AS `CourseLevel`, `c`.`CourseLength` AS `CourseLength`, `i`.`InstructorID` AS `InstructorID`, `i`.`InstructorName` AS `InstructorName` FROM ((`Courses` `c` join `CoursesInstructor` `ci` on(`ci`.`CourseID` = `c`.`CourseID`)) join `Instructor` `i` on(`i`.`InstructorID` = `ci`.`InstructorID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `Customer_KTM_View`
--
DROP TABLE IF EXISTS `Customer_KTM_View`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250030`@`localhost` SQL SECURITY DEFINER VIEW `Customer_KTM_View`  AS SELECT `Customers`.`CustomerName` AS `CustomerName`, `Customers`.`Address` AS `Address`, `Orders`.`OrderID` AS `OrderID`, `Products`.`ProductName` AS `ProductName`, `Products`.`Price` AS `Price` FROM ((`Orders` join `Customers` on(`Customers`.`CustomerID` = `Orders`.`CustomerID`)) join `Products` on(`Products`.`ProductID` = `Orders`.`ProductID`)) WHERE `Customers`.`Address` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CoursesInstructor`
--
ALTER TABLE `CoursesInstructor`
  ADD CONSTRAINT `CoursesInstructor_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Courses` (`CourseID`) ON DELETE CASCADE,
  ADD CONSTRAINT `CoursesInstructor_ibfk_2` FOREIGN KEY (`InstructorID`) REFERENCES `Instructor` (`InstructorID`) ON DELETE CASCADE;

--
-- Constraints for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD CONSTRAINT `CustomerPhone_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customers` (`CustomerID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
