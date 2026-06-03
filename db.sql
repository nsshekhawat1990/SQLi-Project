CREATE DATABASE sqli_project;
USE sqli_project;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    role VARCHAR(20)
);

-- Password = 1234 (hashed)
INSERT INTO users (username, password, role)
VALUES ('admin', '$2y$10$e0NRQ8nYqWgP5F5P6lXJXe6VjZKqzFqC5dR7QYgk9K1G1yFhZkZ6W', 'admin');