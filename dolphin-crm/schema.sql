CREATE DATABASE IF NOT EXISTS dolphin_crm;

USE dolphin_crm;

--USERS TABLE
CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    role ENUM('Admin', 'Member') NOT NULL DEFAULT 'Member',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

--CONTACTS TABLE
CREATE TABLE contacts(
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(10) NOT NULL,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARHCAR(150) NOT NULL,
    telephone VARCHAR(30) NOT NULL,
    company VARCHAR(150) NOT NULL,
    type ENUM('Sales Lead', 'SUpport') NOT NULL,
    assigned_to INT,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (assigned_to) REFERENCES users(id)
        on DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id)
        on DELETE RESTRICT       
);

--NOTES TABLE
CREATE TABLE notes(
    id INT AUTO_INCREMENT PRIMARY KEY,
    contact_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (contact_id) REFERENCES contacts(id)
        ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) 
        ON DELETE RESTRICT
);

INSERT INTO users (firstname, lastname, emial, passwaord, role)
VALUES (
    'Admin', 'User', 'admin@project2.com', 'PASTE_HASH_HERE', 'Admin'
);