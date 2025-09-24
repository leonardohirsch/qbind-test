CREATE DATABASE IF NOT EXISTS vat
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vat;

DROP TABLE IF EXISTS vat_numbers;

CREATE TABLE vat_numbers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  input_value       VARCHAR(64) NOT NULL,
  final_value       VARCHAR(64) NULL,
  status            ENUM('valid','corrected','invalid') NOT NULL,
  corrections       JSON NULL,
  error_code        VARCHAR(64) NULL,
  source            ENUM('csv','manual') DEFAULT 'csv',
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

  PRIMARY KEY (id),
  KEY idx_status (status),
  KEY idx_error_code (error_code),
  KEY idx_source (source)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;