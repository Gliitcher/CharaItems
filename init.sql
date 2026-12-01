SET NAMES utf8mb4;

-- Таблица пользователей
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (id, username, email, password_hash, created_at, updated_at) VALUES
    (1, 'Dummy', 'admin@example.com', 
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
    CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- Предметы
CREATE TABLE items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    rarity ENUM('common','uncommon','rare','epic','legendary') NOT NULL DEFAULT 'common',
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Инвентарь
CREATE TABLE user_items (
    user_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1 CHECK (quantity > 0),
    PRIMARY KEY (user_id, item_id),
    CONSTRAINT fk_user_items_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_user_items_item FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Индексы
CREATE INDEX idx_user_items_item_id ON user_items(item_id);
CREATE INDEX idx_items_rarity ON items(rarity);
CREATE INDEX idx_items_name ON items(name);

-- Лутбоксики
CREATE TABLE lootboxes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (price >= 0),
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Взвешенный дроп
CREATE TABLE lootbox_drops (
    lootbox_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    weight INT NOT NULL DEFAULT 1 CHECK (weight > 0),
    PRIMARY KEY (lootbox_id, item_id),
    CONSTRAINT fk_lootbox_drops_box  FOREIGN KEY (lootbox_id) REFERENCES lootboxes(id) ON DELETE CASCADE,
    CONSTRAINT fk_lootbox_drops_item FOREIGN KEY (item_id)    REFERENCES items(id)     ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_lootbox_drops_item ON lootbox_drops(item_id);

-- История обмена
CREATE TABLE trades (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    from_user_id BIGINT UNSIGNED NOT NULL,
    to_user_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1 CHECK (quantity > 0),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_trades_from FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_trades_to FOREIGN KEY (to_user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_trades_item FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE INDEX idx_trades_from ON trades(from_user_id);
CREATE INDEX idx_trades_to ON trades(to_user_id);
CREATE INDEX idx_trades_item ON trades(item_id);

-- Предметы
INSERT INTO items (name, description, price, rarity) VALUES
    ('Покусанный карандаш', 'Классический спутник студента', 10.00, 'common'),
    ('Комок пыли', 'Ценная находка', 12.00, 'common'),
    ('Жвачка из-под парты', 'Арбузная', 15.00, 'common'),
    ('Парадигминки', 'Усиляющие расходники', 25.00, 'common'),
    ('Зайка','Он знает Английский на 5+', 150.00, 'uncommon'),
    ('Балл БРС','Осталось собрать ещё немножко!', 125.00, 'uncommon'),
    ('Крабик', 'Ваш верный друг в мире кокосового анализа', 400.00, 'rare'),
    ('Табличка "Будь сильным, попади в цель!"', 'В цель так никто и не попал', 650.00, 'rare'),
    ('Удостоверение о зайце', 'Вы как с Фермы сбежали?', 1200.00, 'epic'),
    ('Ключик', 'Интересно, какие места он открывает?', 1500.00, 'epic'),
    ('Сертификат о дружбе со мной', 'Вау-вау-вау-вау-вау-вау-вау!!!', 6767.00, 'legendary'),
    ('Кокос', 'Открой себе познание!', 9999.00, 'legendary');

-- Добавление лутбоксов
INSERT INTO lootboxes (name, description, price) VALUES
    ('Обычный сундук', 'Обычные и необычные предметы', 100.00),
    ('Редкий сундук', 'Шанс выпадения редких и эпических предметов', 500.00);

-- Дроп обычного сундука
INSERT INTO lootbox_drops (lootbox_id, item_id, weight) VALUES
    (1, 1, 50),
    (1, 2, 50),
    (1, 3, 50),
    (1, 4, 50),
    (1, 5, 35),
    (1, 6, 35),
    (1, 7, 5),
    (1, 8, 5);

-- Дроп Прокачанного сундука
INSERT INTO lootbox_drops (lootbox_id, item_id, weight) VALUES
    (2, 5, 50),
    (2, 6, 50),
    (2, 7, 35),
    (2, 8, 35),
    (2, 9, 15),
    (2, 10, 15),
    (2, 11, 5),
    (2, 12, 5);