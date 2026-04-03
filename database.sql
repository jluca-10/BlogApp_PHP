-- Blog App Database
-- Run this file once to set up your database

CREATE DATABASE IF NOT EXISTS blog_app;
USE blog_app;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('draft', 'published') DEFAULT 'published',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Default admin (password: admin123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@blog.com', SHA1(CONCAT('blog_salt_2024', 'admin123')), 'admin');

INSERT INTO categories (name) VALUES
('Technology'), ('Travel'), ('Food'), ('Lifestyle'), ('Health');

INSERT INTO posts (user_id, category_id, title, content, status) VALUES
(1, 1, 'Welcome to Our Blog!', 'This is the very first post on our brand new blog. We are excited to share thoughts, stories, and ideas with you. Stay tuned for more amazing content coming your way very soon!', 'published'),
(1, 2, 'Top 5 Travel Destinations for 2024', 'Whether you are an adventure seeker or a beach lover, 2024 has incredible destinations waiting for you. From the mountains of Patagonia to the beaches of Southeast Asia, let us explore together.', 'published'),
(1, 1, 'The Future of Artificial Intelligence', 'Artificial intelligence is transforming every industry. From healthcare to education, AI is making things smarter, faster, and more efficient. Here is a look at what the future holds.', 'published');
