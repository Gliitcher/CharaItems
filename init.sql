SET NAMES utf8mb4;

-- Таблица пользователей
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Предметы
CREATE TABLE items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    rarity ENUM('common','uncommon','rare','epic','legendary') NOT NULL DEFAULT 'common',
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Предметы

INSERT INTO items (name, description, price, rarity) VALUES
    ('Покусанный карандаш', 'Классический спутник студента', 10.00, 'common'),
    ('Парадигминки', 'Усиляющие расходники', 25.00, 'common'),
    ('Зайка','Он знает Английский на 5+', 150.00, 'uncommon'),
    ('Крабик', 'Ваш верный друг в мире кокосового анализа', 400.00, 'epic'),
    ('Удостоверение о зайце', 'Вы как с Фермы сбежали?', 1200.00, 'rare'),
    ('Кокос', 'Открой себе познание!', 9999.00, 'legendary');
