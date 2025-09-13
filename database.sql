CREATE DATABASE IF NOT EXISTS `isp_signup_db`;

USE `isp_signup_db`;

--
-- Table structure for table `signups`
--
CREATE TABLE IF NOT EXISTS `signups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` text NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) NOT NULL,
  `package` int(11) NOT NULL,
  `onu_model` int(11) DEFAULT NULL,
  `router_model` int(11) DEFAULT NULL,
  `total` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `signups`
--
INSERT INTO `signups` (`name`, `address`, `phone`, `email`, `package`, `onu_model`, `router_model`, `total`, `status`, `created_at`) VALUES
('John Doe', '123 Main St, Anytown', '555-1234', 'john.doe@email.com', 800, 1500, NULL, 2300, 'Pending', '2024-05-18 10:00:00'),
('Jane Smith', '456 Oak Ave, Sometown', '555-5678', 'jane.smith@email.com', 1200, 2500, 3500, 7200, 'Approved', '2024-05-17 14:30:00');

--
-- Table structure for table `users`
--
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
