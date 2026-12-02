CREATE DATABASE IF NOT EXISTS cyberpunk_red
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE cyberpunk_red;

CREATE TABLE IF NOT EXISTS personagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    como_viveu VARCHAR(30) NOT NULL,
    afiliacao VARCHAR(60) NOT NULL,
    personalidade TEXT NOT NULL,
    historia TEXT NOT NULL,
    cybernetica VARCHAR(40) NOT NULL,
    objetivo TEXT NOT NULL
);