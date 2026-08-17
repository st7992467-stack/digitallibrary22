CREATE DATABASE IF NOT EXISTS digital_library_22 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE digital_library_22;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS audit_logs, reservations, loans, books, categories, settings, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(160) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('admin','librarian','student') NOT NULL DEFAULT 'student',
 student_id VARCHAR(50) NULL UNIQUE,
 phone VARCHAR(30) NULL,
 address VARCHAR(255) NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 description TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE books (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 category_id INT UNSIGNED NULL,
 isbn VARCHAR(30) NULL UNIQUE,
 title VARCHAR(200) NOT NULL,
 author VARCHAR(160) NOT NULL,
 publisher VARCHAR(160) NULL,
 publication_year YEAR NULL,
 description TEXT NULL,
 total_copies INT UNSIGNED NOT NULL DEFAULT 1,
 available_copies INT UNSIGNED NOT NULL DEFAULT 1,
 shelf_location VARCHAR(50) NULL,
 cover_url VARCHAR(500) NULL,
 status ENUM('active','inactive') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE loans (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 book_id INT UNSIGNED NOT NULL,
 student_id INT UNSIGNED NOT NULL,
 issued_by INT UNSIGNED NULL,
 issue_date DATE NOT NULL,
 due_date DATE NOT NULL,
 returned_at DATETIME NULL,
 fine DECIMAL(10,2) NOT NULL DEFAULT 0,
 status ENUM('borrowed','returned','overdue','lost') NOT NULL DEFAULT 'borrowed',
 notes VARCHAR(255) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (book_id) REFERENCES books(id),
 FOREIGN KEY (student_id) REFERENCES users(id),
 FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE reservations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 book_id INT UNSIGNED NOT NULL,
 student_id INT UNSIGNED NOT NULL,
 status ENUM('pending','approved','cancelled','fulfilled') NOT NULL DEFAULT 'pending',
 reserved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
 FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE settings (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 setting_key VARCHAR(100) UNIQUE NOT NULL,
 setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL,
 action VARCHAR(120) NOT NULL,
 details TEXT NULL,
 ip_address VARCHAR(45) NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (name,email,password,role,student_id,phone,address) VALUES
('System Administrator','admin@library.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaJ6jG2uLQfG8hR3uP9Y0g0nJ6i', 'admin',NULL,'9800000000','Library Office'),
('Main Librarian','librarian@library.local', '$2y$10$X7VfQ9u1WQ3r5mK9QwP9eOe7o1VwYx0bN1tYk2pL3qR4sT5uV6w7x', 'librarian',NULL,'9811111111','Library Office'),
('Demo Student','student@library.local', '$2y$10$8K1p/a0dL1mG4qC4y7Qp6e0Z1K7t6a8n4y3p2o1i0u9y8t7r6e5w4', 'student','STU-001','9822222222','Sunwal'),
('Sita Sharma','sita@library.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaJ6jG2uLQfG8hR3uP9Y0g0nJ6i', 'student','STU-002','9833333333','Butwal'),
('Ram Karki','ram@library.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEaJ6jG2uLQfG8hR3uP9Y0g0nJ6i', 'librarian',NULL,'9844444444','Library Office');

INSERT INTO categories(name,description) VALUES
('Computer Science','Programming, software engineering and computing'),
('Information Technology','IT, networking and information systems'),
('Education','Teaching, learning and educational technology'),
('Database','Database systems and data management'),
('General','General reference books');

INSERT INTO books(category_id,isbn,title,author,publisher,publication_year,description,total_copies,available_copies,shelf_location,cover_url) VALUES
(1,'9780132350884','Clean Code','Robert C. Martin','Prentice Hall',2008,'A handbook of agile software craftsmanship.',4,4,'CS-A1','https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=400'),
(1,'9780131103627','The C Programming Language','Brian Kernighan and Dennis Ritchie','Prentice Hall',1988,'Classic introduction to C programming.',3,3,'CS-A2','https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400'),
(2,'9781119454848','Computer Networking','James Kurose','Pearson',2017,'Networking principles and practice.',5,5,'IT-B1','https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400'),
(4,'9780078022159','Database System Concepts','Abraham Silberschatz','McGraw-Hill',2019,'Database design and implementation.',4,4,'DB-C1','https://images.unsplash.com/photo-1512820790803-83ca734da794?w=400'),
(3,'9780134746903','Educational Technology','R. E. West','Pearson',2020,'Technology in teaching and learning.',2,2,'ED-D1','https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=400'),
(1,'9781491950296','Python Crash Course','Eric Matthes','No Starch Press',2019,'Python programming for beginners.',5,5,'CS-A3','https://images.unsplash.com/photo-1495446815901-a7297e633e8d?w=400'),
(2,'9780133594140','Java: The Complete Reference','Herbert Schildt','McGraw-Hill',2018,'Java language reference.',2,2,'IT-B2','https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=400'),
(5,'9781292436898','Project Management','Kathy Schwalbe','Cengage',2021,'Project management fundamentals.',3,3,'GEN-E1','https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=400');

INSERT INTO settings(setting_key,setting_value) VALUES
('loan_days','14'),
('fine_per_day','5'),
('library_name','Digital Library 22'),
('contact_email','library@example.com');

-- Demo password note:
-- The application also includes a setup helper below for resetting demo passwords if needed.
