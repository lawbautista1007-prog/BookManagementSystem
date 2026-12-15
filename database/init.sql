CREATE DATABASE IF NOT EXISTS book_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE book_management;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) NOT NULL,
    category_id INT NULL,
    year_published SMALLINT NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES
('Programming'), ('Fiction'), ('Science'), ('History');

INSERT INTO books (title, author, isbn, category_id, year_published, quantity) VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 1, 2008, 5),
('The Pragmatic Programmer', 'Andrew Hunt', '9780201616224', 1, 1999, 3),
('Noli Me Tangere', 'Jose Rizal', '9780140390049', 2, 1887, 7),
('A Brief History of Time', 'Stephen Hawking', '9780553380163', 3, 1988, 4),
('Guns, Germs, and Steel', 'Jared Diamond', '9780393317558', 4, 1997, 2);
