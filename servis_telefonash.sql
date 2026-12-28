-- Databaza e projektit Servis telefonash.
-- Importi: mysql -u root -p < servis_telefonash.sql
-- Kujdes: importi i fshin tabelat e vjetra dhe i krijon nga fillimi.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS servis_telefonash
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE servis_telefonash;

DROP TABLE IF EXISTS repair_requests;
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

-- Cdo perdorues i ri merr vete rolin user.
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    photo VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(500) NOT NULL,
    price DECIMAL(8, 2) NOT NULL,
    photo VARCHAR(100) NULL
);

-- Kur fshihet perdoruesi, fshihen edhe kerkesat e tij.
-- Kur fshihet sherbimi, kerkesa mbetet, vetem pa sherbim.
CREATE TABLE repair_requests (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NULL,
    brand VARCHAR(60) NOT NULL,
    model VARCHAR(80) NOT NULL,
    description VARCHAR(1000) NOT NULL,
    urgency ENUM('normal', 'urgent') NOT NULL DEFAULT 'normal',
    status ENUM('pending', 'in_progress', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    photo VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
);

-- Hyrjet e gabuara ruhen per pak kohe, qe fjalekalimi te mos provohet pa fund.
CREATE TABLE login_attempts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(254) NOT NULL,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (email, attempted_at)
);

-- Llogarite e proves e kane fjalekalimin Servis2026. Perdoren vetem ne server lokal.
INSERT INTO users (id, name, email, password_hash, role) VALUES
    (1, 'Administrator Prove', 'admin@example.test', '$2y$12$0k1ND/8cJNkKhW.hcectIOVSfoiEs.j0JisDghpjDkrfUYhguoxRi', 'admin'),
    (2, 'Klient Prove', 'klient@example.test', '$2y$12$0k1ND/8cJNkKhW.hcectIOVSfoiEs.j0JisDghpjDkrfUYhguoxRi', 'user');

INSERT INTO services (id, name, description, price) VALUES
    (1, 'Ndërrim ekrani', 'Zëvendësimi i ekranit të dëmtuar.', 30.00),
    (2, 'Ndërrim baterie', 'Zëvendësimi i baterisë së konsumuar.', 15.00),
    (3, 'Riparim i portës së karikimit', 'Kontrolli dhe riparimi i portës së karikimit.', 15.00),
    (4, 'Rregullim i softuerit', 'Kontrolli i problemeve me sistemin dhe aplikacionet.', 10.00);

INSERT INTO repair_requests (user_id, service_id, brand, model, description, urgency, status) VALUES
    (2, 1, 'Samsung', 'Galaxy A52', 'Ekrani u thye pas një rënie dhe nuk reagon në pjesën e poshtme.', 'urgent', 'in_progress'),
    (2, 2, 'Apple', 'iPhone 11', 'Bateria mbaron brenda pak orësh.', 'normal', 'pending'),
    (2, NULL, 'Xiaomi', 'Redmi Note 10', 'Telefoni nuk ndizet më.', 'normal', 'completed');
