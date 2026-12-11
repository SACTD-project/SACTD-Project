CREATE TABLE IF NOT EXISTS site_seasonal_settings (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    active_season VARCHAR(16) NOT NULL DEFAULT 'off',
    animation_enabled TINYINT(1) NOT NULL DEFAULT 1,
    popup_enabled TINYINT(1) NOT NULL DEFAULT 0,
    popup_title VARCHAR(160) NOT NULL DEFAULT '',
    popup_message TEXT NOT NULL,
    popup_button_text VARCHAR(60) NOT NULL DEFAULT '',
    popup_button_url VARCHAR(500) NOT NULL DEFAULT '',
    popup_image VARCHAR(255) DEFAULT NULL,
    popup_delay SMALLINT UNSIGNED NOT NULL DEFAULT 1200,
    popup_frequency VARCHAR(16) NOT NULL DEFAULT 'session',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_seasonal_settings (id, active_season, animation_enabled, popup_enabled, popup_title, popup_message, popup_button_text, popup_button_url, popup_delay, popup_frequency)
VALUES (1, 'off', 1, 0, 'A message from NVTI Baddegama', '', 'Learn more', '/pages/index.php', 1200, 'session')
ON DUPLICATE KEY UPDATE id = VALUES(id);
