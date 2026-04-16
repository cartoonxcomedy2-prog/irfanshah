-- cPanel/phpMyAdmin import file for database: azlantra_youth_affair
-- In phpMyAdmin, first select database azlantra_youth_affair, then import this file.

USE azlantra_youth_affair;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    email VARCHAR(160) NOT NULL,
    appointment_date DATE NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS complaints (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    city VARCHAR(120) NOT NULL,
    complaint TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    rating TINYINT UNSIGNED NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS gallery (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(150) NOT NULL,
    event_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS hero_slides (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    image VARCHAR(255) NOT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    main_image VARCHAR(255) DEFAULT NULL,
    main_quote VARCHAR(255) NOT NULL,
    about_text TEXT NOT NULL,
    phone VARCHAR(40) NOT NULL DEFAULT '+92 300 0000000',
    fax VARCHAR(40) NOT NULL DEFAULT '+92 91 0000000',
    office_address TEXT NOT NULL,
    map_embed_url VARCHAR(500) NOT NULL DEFAULT 'https://www.google.com/maps?q=Pakistan&output=embed',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO users (username, password)
SELECT 'admin', '$2y$10$t9/3Czeowtb6r4eWxEjegeA1w7pZTAZKg.mjHNzBOUizBQVe1URfO'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO settings (id, main_image, main_quote, about_text, phone, fax, office_address, map_embed_url)
SELECT 1, NULL, 'Youth is the strength of our nation.',
       'Irfan Shah works on youth empowerment, civic participation, and citizen-focused governance.',
       '+92 300 0000000',
       '+92 91 0000000',
       'Office of Youth Affairs, Peshawar, Khyber Pakhtunkhwa, Pakistan',
       'https://www.google.com/maps?q=Pakistan&output=embed'
WHERE NOT EXISTS (SELECT 1 FROM settings WHERE id = 1);
