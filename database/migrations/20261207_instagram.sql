CREATE TABLE IF NOT EXISTS instagram_posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    instagram_url VARCHAR(255) NOT NULL,
    cover_image VARCHAR(255) NOT NULL,
    caption TEXT NOT NULL,
    status ENUM('published', 'draft') NOT NULL DEFAULT 'draft',
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_video TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX instagram_public_order (status, display_order, id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS instagram_settings (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    profile_url VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO instagram_settings (id, profile_url) VALUES (1, '');
