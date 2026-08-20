CREATE DATABASE IF NOT EXISTS nexora_games CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE nexora_games;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL,
    genre VARCHAR(100),
    description TEXT,
    image VARCHAR(255),
    release_date DATE NULL,
    platform VARCHAR(255),
    status ENUM('development','released','coming_soon') DEFAULT 'development',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS devlogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    thumbnail VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaJwHj3w2L8e7Qk1Y9M6qQ5g2G')
ON DUPLICATE KEY UPDATE username=username;

INSERT INTO games (title, slug, genre, description, image, release_date, platform, status) VALUES
('Echoes of Void','echoes-of-void','Action RPG','Explore a mysterious forgotten world filled with ancient secrets.','https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80',NULL,'PC, Steam','development'),
('Neon Runner','neon-runner','Pixel Adventure','Run through a futuristic cyberpunk city.','https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=1200&q=80',NULL,'PC, Nintendo Switch','coming_soon'),
('Afterlight','afterlight','Survival Horror','Survive in a world without sunlight.','https://images.unsplash.com/photo-1511512578047-dfb367046420?auto=format&fit=crop&w=1200&q=80',NULL,'PC, Steam','development');
