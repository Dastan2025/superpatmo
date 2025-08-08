-- PatmoGPS Tanzania Authentication System Database Schema
-- Developed by: erickwilfreddaniel@gmail.com

-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `company` VARCHAR(255) NULL,
    `role` ENUM('user', 'admin', 'super_admin') NOT NULL DEFAULT 'user',
    `status` ENUM('active', 'inactive', 'suspended') NOT NULL DEFAULT 'active',
    `email_verified` BOOLEAN NOT NULL DEFAULT FALSE,
    `email_verified_at` TIMESTAMP NULL,
    `last_login` TIMESTAMP NULL,
    `login_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`),
    INDEX `idx_role` (`role`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create user_tokens table for password resets, email verification, remember me, etc.
CREATE TABLE IF NOT EXISTS `user_tokens` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `type` ENUM('password_reset', 'email_verification', 'remember', 'api') NOT NULL,
    `used` BOOLEAN NOT NULL DEFAULT FALSE,
    `expires_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_token` (`token`),
    INDEX `idx_user_type` (`user_id`, `type`),
    INDEX `idx_expires` (`expires_at`),
    INDEX `idx_type_used` (`type`, `used`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create user_profiles table for additional user information
CREATE TABLE IF NOT EXISTS `user_profiles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `avatar` VARCHAR(500) NULL,
    `bio` TEXT NULL,
    `address` VARCHAR(500) NULL,
    `city` VARCHAR(100) NULL,
    `postal_code` VARCHAR(20) NULL,
    `country` VARCHAR(100) NOT NULL DEFAULT 'Tanzania',
    `timezone` VARCHAR(50) NOT NULL DEFAULT 'Africa/Dar_es_Salaam',
    `language` VARCHAR(5) NOT NULL DEFAULT 'en',
    `notification_email` BOOLEAN NOT NULL DEFAULT TRUE,
    `notification_sms` BOOLEAN NOT NULL DEFAULT FALSE,
    `two_factor_enabled` BOOLEAN NOT NULL DEFAULT FALSE,
    `two_factor_secret` VARCHAR(255) NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create user_sessions table for session management
CREATE TABLE IF NOT EXISTS `user_sessions` (
    `id` VARCHAR(128) NOT NULL,
    `user_id` INT UNSIGNED NOT NULL,
    `ip_address` VARCHAR(45) NOT NULL,
    `user_agent` VARCHAR(500) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create login_attempts table for security monitoring
CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `ip_address` VARCHAR(45) NOT NULL,
    `email` VARCHAR(255) NULL,
    `user_agent` VARCHAR(500) NOT NULL,
    `success` BOOLEAN NOT NULL DEFAULT FALSE,
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_ip_attempted` (`ip_address`, `attempted_at`),
    INDEX `idx_email_attempted` (`email`, `attempted_at`),
    INDEX `idx_success` (`success`),
    INDEX `idx_attempted_at` (`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create vehicles table for GPS tracking
CREATE TABLE IF NOT EXISTS `vehicles` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `vehicle_name` VARCHAR(255) NOT NULL,
    `plate_number` VARCHAR(50) NOT NULL,
    `vehicle_type` ENUM('car', 'truck', 'bus', 'motorcycle', 'other') NOT NULL DEFAULT 'car',
    `make` VARCHAR(100) NULL,
    `model` VARCHAR(100) NULL,
    `year` YEAR NULL,
    `color` VARCHAR(50) NULL,
    `vin` VARCHAR(17) NULL,
    `imei` VARCHAR(20) NOT NULL UNIQUE,
    `sim_card` VARCHAR(20) NULL,
    `status` ENUM('active', 'inactive', 'maintenance') NOT NULL DEFAULT 'active',
    `fuel_capacity` DECIMAL(8,2) NULL,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_vehicle` (`user_id`, `status`),
    INDEX `idx_plate` (`plate_number`),
    INDEX `idx_imei` (`imei`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create vehicle_positions table for GPS tracking data
CREATE TABLE IF NOT EXISTS `vehicle_positions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `vehicle_id` INT UNSIGNED NOT NULL,
    `latitude` DECIMAL(10, 8) NOT NULL,
    `longitude` DECIMAL(11, 8) NOT NULL,
    `altitude` DECIMAL(8, 2) NULL,
    `speed` DECIMAL(6, 2) NOT NULL DEFAULT 0,
    `heading` SMALLINT UNSIGNED NULL,
    `accuracy` DECIMAL(6, 2) NULL,
    `satellites` TINYINT UNSIGNED NULL,
    `odometer` DECIMAL(10, 2) NULL,
    `fuel_level` DECIMAL(5, 2) NULL,
    `engine_status` BOOLEAN NOT NULL DEFAULT FALSE,
    `ignition_status` BOOLEAN NOT NULL DEFAULT FALSE,
    `battery_voltage` DECIMAL(4, 2) NULL,
    `temperature` DECIMAL(5, 2) NULL,
    `recorded_at` TIMESTAMP NOT NULL,
    `received_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
    INDEX `idx_vehicle_time` (`vehicle_id`, `recorded_at` DESC),
    INDEX `idx_location` (`latitude`, `longitude`),
    INDEX `idx_recorded_at` (`recorded_at`),
    INDEX `idx_speed` (`speed`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
PARTITION BY RANGE (UNIX_TIMESTAMP(recorded_at)) (
    PARTITION p202501 VALUES LESS THAN (UNIX_TIMESTAMP('2025-02-01')),
    PARTITION p202502 VALUES LESS THAN (UNIX_TIMESTAMP('2025-03-01')),
    PARTITION p202503 VALUES LESS THAN (UNIX_TIMESTAMP('2025-04-01')),
    PARTITION p202504 VALUES LESS THAN (UNIX_TIMESTAMP('2025-05-01')),
    PARTITION p202505 VALUES LESS THAN (UNIX_TIMESTAMP('2025-06-01')),
    PARTITION p202506 VALUES LESS THAN (UNIX_TIMESTAMP('2025-07-01')),
    PARTITION p202507 VALUES LESS THAN (UNIX_TIMESTAMP('2025-08-01')),
    PARTITION p202508 VALUES LESS THAN (UNIX_TIMESTAMP('2025-09-01')),
    PARTITION p202509 VALUES LESS THAN (UNIX_TIMESTAMP('2025-10-01')),
    PARTITION p202510 VALUES LESS THAN (UNIX_TIMESTAMP('2025-11-01')),
    PARTITION p202511 VALUES LESS THAN (UNIX_TIMESTAMP('2025-12-01')),
    PARTITION p202512 VALUES LESS THAN (UNIX_TIMESTAMP('2026-01-01')),
    PARTITION pfuture VALUES LESS THAN MAXVALUE
);

-- Create geofences table
CREATE TABLE IF NOT EXISTS `geofences` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `type` ENUM('circle', 'polygon') NOT NULL DEFAULT 'circle',
    `center_lat` DECIMAL(10, 8) NULL,
    `center_lng` DECIMAL(11, 8) NULL,
    `radius` DECIMAL(8, 2) NULL,
    `coordinates` JSON NULL,
    `color` VARCHAR(7) NOT NULL DEFAULT '#007bff',
    `active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_geofence` (`user_id`, `active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create alerts table
CREATE TABLE IF NOT EXISTS `alerts` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` INT UNSIGNED NOT NULL,
    `vehicle_id` INT UNSIGNED NOT NULL,
    `type` ENUM('speeding', 'geofence_enter', 'geofence_exit', 'engine_on', 'engine_off', 'low_fuel', 'maintenance', 'panic', 'towing', 'accident') NOT NULL,
    `severity` ENUM('low', 'medium', 'high', 'critical') NOT NULL DEFAULT 'medium',
    `title` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `location_lat` DECIMAL(10, 8) NULL,
    `location_lng` DECIMAL(11, 8) NULL,
    `location_address` VARCHAR(500) NULL,
    `data` JSON NULL,
    `read_at` TIMESTAMP NULL,
    `resolved_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_unread` (`user_id`, `read_at`),
    INDEX `idx_vehicle_type` (`vehicle_id`, `type`),
    INDEX `idx_severity_time` (`severity`, `created_at` DESC),
    INDEX `idx_created_at` (`created_at` DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin user (password: Admin123!)
INSERT INTO `users` (`email`, `password_hash`, `full_name`, `role`, `status`, `email_verified`) VALUES 
('admin@patmogps.co.tz', '$argon2id$v=19$m=65536,t=4,p=3$YWJjZGVmZ2hpams$9K8f0X0c4SkR8gBmHzN7E8RlsYzXF3YK9wvZk4tR1hI', 'System Administrator', 'super_admin', 'active', TRUE);

-- Create default user profile for admin
INSERT INTO `user_profiles` (`user_id`, `country`, `timezone`, `language`) VALUES 
(1, 'Tanzania', 'Africa/Dar_es_Salaam', 'en');

-- Create indexes for better performance
ALTER TABLE `vehicle_positions` ADD INDEX `idx_engine_ignition` (`engine_status`, `ignition_status`);
ALTER TABLE `vehicle_positions` ADD INDEX `idx_fuel_level` (`fuel_level`);

-- Create triggers for automatic cleanup
DELIMITER $$

CREATE TRIGGER `cleanup_expired_tokens` 
AFTER INSERT ON `user_tokens`
FOR EACH ROW 
BEGIN
    DELETE FROM `user_tokens` WHERE `expires_at` < NOW();
END$$

CREATE TRIGGER `update_user_timestamp`
BEFORE UPDATE ON `users`
FOR EACH ROW
BEGIN
    SET NEW.updated_at = CURRENT_TIMESTAMP;
END$$

DELIMITER ;

-- Create stored procedure for cleaning old position data (keep last 6 months)
DELIMITER $$

CREATE PROCEDURE `CleanOldPositionData`()
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE partition_name VARCHAR(64);
    DECLARE cur CURSOR FOR 
        SELECT PARTITION_NAME 
        FROM INFORMATION_SCHEMA.PARTITIONS 
        WHERE TABLE_SCHEMA = DATABASE() 
        AND TABLE_NAME = 'vehicle_positions' 
        AND PARTITION_NAME IS NOT NULL
        AND PARTITION_NAME != 'pfuture'
        AND PARTITION_DESCRIPTION < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 6 MONTH));
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;

    OPEN cur;
    read_loop: LOOP
        FETCH cur INTO partition_name;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        SET @sql = CONCAT('ALTER TABLE vehicle_positions DROP PARTITION ', partition_name);
        PREPARE stmt FROM @sql;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
    END LOOP;
    CLOSE cur;
END$$

DELIMITER ;

-- Create event scheduler for automatic maintenance
SET GLOBAL event_scheduler = ON;

CREATE EVENT IF NOT EXISTS `daily_cleanup`
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO
BEGIN
    -- Clean expired tokens
    DELETE FROM `user_tokens` WHERE `expires_at` < NOW();
    
    -- Clean old login attempts (keep 30 days)
    DELETE FROM `login_attempts` WHERE `attempted_at` < DATE_SUB(NOW(), INTERVAL 30 DAY);
    
    -- Clean old position data
    CALL CleanOldPositionData();
    
    -- Update statistics
    OPTIMIZE TABLE `vehicle_positions`;
    OPTIMIZE TABLE `alerts`;
END;
