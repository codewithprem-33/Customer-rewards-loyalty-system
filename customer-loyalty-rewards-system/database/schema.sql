CREATE DATABASE IF NOT EXISTS loyalty_rewards CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loyalty_rewards;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 phone VARCHAR(30) NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','customer') NOT NULL DEFAULT 'customer',
 points_balance INT NOT NULL DEFAULT 0,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS product_codes (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 code VARCHAR(40) NOT NULL UNIQUE,
 points_value INT UNSIGNED NOT NULL,
 status ENUM('active','redeemed','disabled') NOT NULL DEFAULT 'active',
 redeemed_by INT UNSIGNED NULL,
 redeemed_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_code_user FOREIGN KEY (redeemed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rewards (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 description TEXT NULL,
 points_cost INT UNSIGNED NOT NULL,
 icon VARCHAR(12) NOT NULL DEFAULT '🎁',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS redemptions (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 reward_id INT UNSIGNED NOT NULL,
 points_spent INT UNSIGNED NOT NULL,
 status ENUM('approved','fulfilled','cancelled') NOT NULL DEFAULT 'approved',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_redemption_user FOREIGN KEY (user_id) REFERENCES users(id),
 CONSTRAINT fk_redemption_reward FOREIGN KEY (reward_id) REFERENCES rewards(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS activity_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL,
 activity_type VARCHAR(30) NOT NULL,
 description VARCHAR(255) NOT NULL,
 points INT NOT NULL DEFAULT 0,
 reference_code VARCHAR(40) NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
 INDEX idx_activity_user (user_id),
 INDEX idx_activity_created (created_at)
) ENGINE=InnoDB;

-- Create the demo administrator with setup_admin.php after importing this schema.

INSERT INTO rewards(name,description,points_cost,icon)
SELECT '₹50 Discount Voucher','Save ₹50 on your next eligible purchase.',100,'🎟️'
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE name='₹50 Discount Voucher');
INSERT INTO rewards(name,description,points_cost,icon)
SELECT '₹100 Discount Voucher','Save ₹100 on your next eligible purchase.',200,'🎁'
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE name='₹100 Discount Voucher');
INSERT INTO rewards(name,description,points_cost,icon)
SELECT 'Premium Gift Pack','A curated gift pack from our factory.',500,'🎀'
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE name='Premium Gift Pack');

INSERT INTO product_codes(code,points_value,status)
SELECT 'LH-DEMO50',50,'active'
WHERE NOT EXISTS (SELECT 1 FROM product_codes WHERE code='LH-DEMO50');
INSERT INTO product_codes(code,points_value,status)
SELECT 'LH-DEMO100',100,'active'
WHERE NOT EXISTS (SELECT 1 FROM product_codes WHERE code='LH-DEMO100');
