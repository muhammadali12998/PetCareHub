-- Create the health_records table if it doesn't exist
CREATE TABLE IF NOT EXISTS `health_records` (
  `record_id` int(11) NOT NULL AUTO_INCREMENT,
  `pet_id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `description` text NOT NULL,
  `medication` text DEFAULT NULL,
  `next_visit` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`record_id`),
  KEY `pet_id` (`pet_id`),
  CONSTRAINT `health_records_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
