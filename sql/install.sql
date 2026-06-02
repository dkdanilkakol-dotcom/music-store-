-- Создание базы данных (выполните вручную или раскомментируйте)
-- CREATE DATABASE IF NOT EXISTS music_store DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE music_store;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    color VARCHAR(7) NOT NULL,
    icon_class VARCHAR(100) NOT NULL,
    features TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS user_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subscription_id INT NOT NULL,
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subscription_id) REFERENCES subscriptions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Начальные данные
INSERT INTO subscriptions (name, description, price, color, icon_class, features) VALUES
('Spotify Premium', 'Миллионы треков, офлайн-режим, без рекламы', 169.00, '#1DB954', 'fa-brands fa-spotify', 'Офлайн-прослушивание\nВысокое качество\nБез рекламы\nПерсональные плейлисты'),
('YouTube Premium', 'YouTube без рекламы, фоновый режим, YouTube Music', 199.00, '#FF0000', 'fa-brands fa-youtube', 'Без рекламы\nФоновый режим\nYouTube Music в подарок\nЗагрузка видео'),
('Apple Music', 'Более 90 млн песен, пространственное аудио, тексты', 169.00, '#FC3C44', 'fa-brands fa-apple', 'Пространственное аудио\nLossless качество\nТексты песен\nСемейный доступ'),
('Яндекс Музыка', 'Музыка и подкасты в одном приложении, персональные рекомендации', 169.00, '#FFCC00', 'fa-brands fa-yandex', 'Умные рекомендации\nПодкасты\nОфлайн-режим\nКроссплатформенность');