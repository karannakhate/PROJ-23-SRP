-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2023 at 06:17 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `srp`
--

-- --------------------------------------------------------

--
-- Table structure for table `adminlogin`
--

CREATE TABLE `adminlogin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adminlogin`
--

INSERT INTO `adminlogin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `application`
--

CREATE TABLE `application` (
  `id` int(11) NOT NULL,
  `job_profile` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `resume` varchar(255) NOT NULL,
  `interview` varchar(255) NOT NULL,
  `selection` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `application`
--

INSERT INTO `application` (`id`, `job_profile`, `fname`, `lname`, `email`, `gender`, `contact`, `resume`, `interview`, `selection`) VALUES
(3, 'Computer Science Teacher', 'Shamu', 'Gulajkar', 'shamugulajkar@gmail.com', 'Male', '08080288016', 'Screenshot_20230123_103837.png', 'Done', 'Selected'),
(5, 'Computer Science Teacher', 'avi', 'raut', 'sham@gmail.com', 'Male', '4457662315', 'Screenshot_20230205_172217.png', 'Done', 'Selected'),
(6, 'Math Teacher', 'shubham', 'kadam', 'shubham@gmail.com', 'Male', '47866333', 'Screenshot_20230207_161529.png', 'Done', ''),
(7, 'English Teacher', 'shubham', 'kadam', 'shubham@gmail.com', 'Male', '47866333', 'Screenshot_20230207_161529.png', 'Done', ''),
(8, 'Chemistry Teacher', 'shubham', 'kadam', 'shubham@gmail.com', 'Male', '47866333', 'Screenshot_20230207_161529.png', 'Done', 'Selected'),
(9, 'English Teacher', 'kamlesh', 'modhe', 'sham@gmail.com', 'Male', '456556641222', 'ResumeBuild.pdf', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `job`
--

CREATE TABLE `job` (
  `id` int(11) NOT NULL,
  `job` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job`
--

INSERT INTO `job` (`id`, `job`, `location`, `description`, `year`) VALUES
(8, 'English Teacher', 'Mumbai', ' need english teacher', '2022-2023'),
(9, 'Math Teacher', 'Banglore', ' Need math teacher', '2021-2022'),
(10, 'Chemistry Teacher', 'hydrabad', 'need chemistry teacher', '2023-2024');

-- --------------------------------------------------------

--
-- Table structure for table `noticetb`
--

CREATE TABLE `noticetb` (
  `id` int(11) NOT NULL,
  `notice` varchar(255) NOT NULL,
  `link` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `noticetb`
--

INSERT INTO `noticetb` (`id`, `notice`, `link`) VALUES
(3, ' \r\n  \r\n		 			Vaccancy Available for Computer science Teacher\r\n  ', ''),
(4, ' >Need computer science teacher', '');

-- --------------------------------------------------------

--
-- Table structure for table `seeker`
--

CREATE TABLE `seeker` (
  `id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `middlename` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `file1` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `ssc` varchar(255) NOT NULL,
  `hsc` varchar(255) NOT NULL,
  `ugp` varchar(255) NOT NULL,
  `ug` varchar(255) NOT NULL,
  `pgp` varchar(255) NOT NULL,
  `pg` varchar(255) NOT NULL,
  `phd` varchar(255) NOT NULL,
  `ugun` varchar(255) NOT NULL,
  `pgun` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seeker`
--

INSERT INTO `seeker` (`id`, `firstname`, `middlename`, `lastname`, `email`, `contact`, `file1`, `gender`, `ssc`, `hsc`, `ugp`, `ug`, `pgp`, `pg`, `phd`, `ugun`, `pgun`) VALUES
(1, 'Shamu', 'Ashok', 'Gulajkar', 'shamugulajkar@gmail.com', '08080288016', 'img2.png', 'Male', '15', '15', '2', 'bcs', '80%', 'mcs', 'yes', '', ''),
(2, 'shubham', 'deepak', 'kadam', 'shubham@gmail.com', '124565353223', 'Screenshot_20230203_221240.png', 'Male', '75', '85', '65', 'BCS', 'BAMU', '80', 'MCS', 'BAMU', 'yes'),
(3, 'Shamu', 'Ashok', 'Gulajkar', 'shamugulajkar@gmail.com', '08080288016', 'Screenshot_20230123_103837.png', 'Male', '78', '76', '56', 'BCS', 'BAMU', '65', 'MCS', 'BAMU', 'yes'),
(4, 'kamlesh', 'ashok', 'modhe', 'kam@gmail.com', '7899456132', 'Screenshot_20230204_141539.png', 'Male', '75', '65', '56', 'BCS', 'BAMU', '80', 'MCS', 'BAMU', 'yes'),
(5, 'avi', 'suresh', 'raut', 'sham@gmail.com', '4457662315', 'Screenshot_20230205_172217.png', 'Male', '78', '76', '65', 'BCS', 'BAMU', '65', 'MCS', 'BAMU', 'yes'),
(6, 'shubham', 'deepak', 'kadam', 'shubham@gmail.com', '47866333', 'Screenshot_20230207_161529.png', 'Male', '78', '65', '65', 'bcs', 'BAMU', '80', 'mcs', 'BAMU', 'yes'),
(7, 'kamlesh', 'ashok', 'modhe', 'sham@gmail.com', '456556641222', 'ResumeBuild.pdf', 'Male', '75', '65', '56', 'BCS', 'BAMU', '65', 'mcs', 'BAMU', 'yes'),
(8, 'Shamu', 'Ashok', 'Gulajkar', 'sham@gmail.com', '08080288016', 'ResumeBuilder[1].pdf', 'Male', '75', '65', '56', 'BCS', 'BAMU', '65', 'mcs', 'BAMU', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `middlename` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phoneno` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `firstname`, `middlename`, `lastname`, `email`, `phoneno`, `password`, `gender`) VALUES
(1, 'Shamu', 'Gulajkar', 'Gulajkar', 'sham@gmail.com', '08080288016', '1234', 'Male'),
(2, 'shubham', 'kadam', 'kadam', 'shubham@gmail.com', '08080288016', '1234', 'Male'),
(3, 'shamu', 'Gulajkar', 'Gulajkar', 'shamugulajkar@gmail.com', '08080288016', '1234', 'Male'),
(4, 'Shamu', 'Gulajkar', 'Gulajkar', 'sham@gmail.com', '08080288016', 'asdfghjkl', 'Male'),
(5, 'Shamu', 'Gulajkar', 'Gulajkar', 'sham@gmail.com', '08080288016', '123', 'Male'),
(6, 'Shamu', 'Gulajkar', 'Gulajkar', 'sham@gmail.com', '08080288016', '123', 'Male');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adminlogin`
--
ALTER TABLE `adminlogin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `application`
--
ALTER TABLE `application`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `job`
--
ALTER TABLE `job`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `noticetb`
--
ALTER TABLE `noticetb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seeker`
--
ALTER TABLE `seeker`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adminlogin`
--
ALTER TABLE `adminlogin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `application`
--
ALTER TABLE `application`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `job`
--
ALTER TABLE `job`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `noticetb`
--
ALTER TABLE `noticetb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `seeker`
--
ALTER TABLE `seeker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
