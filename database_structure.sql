DROP TABLE IF EXISTS tblOrder; DROP TABLE IF EXISTS tblCart; 
DROP TABLE IF EXISTS tblMessages; DROP TABLE IF EXISTS tblClothes; 
DROP TABLE IF EXISTS tblSellerRequests; DROP TABLE IF EXISTS tblAdmin; DROP TABLE IF EXISTS tblUser;

CREATE TABLE tblUser (
    user_id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL, status ENUM('pending','verified','rejected') DEFAULT 'pending',
    user_type ENUM('customer','admin') DEFAULT 'customer', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tblAdmin (
    admin_id INT PRIMARY KEY AUTO_INCREMENT, username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tblClothes (
    clothes_id INT PRIMARY KEY AUTO_INCREMENT, name VARCHAR(100) NOT NULL,
    description TEXT, brand VARCHAR(50), category VARCHAR(50), price DECIMAL(10,2) NOT NULL,
    condition_status ENUM('NEW','LIKE-NEW','GOOD') DEFAULT 'NEW', quantity INT DEFAULT 1,
    image_path VARCHAR(255), seller_id INT, added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP, is_active BOOLEAN DEFAULT TRUE
);

CREATE TABLE tblCart (
    cart_id INT PRIMARY KEY AUTO_INCREMENT, user_id INT NOT NULL, product_id INT NOT NULL,
    quantity INT DEFAULT 1, added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tblOrder (
    order_id INT PRIMARY KEY AUTO_INCREMENT, user_id INT, product_id INT, quantity INT,
    total_amount DECIMAL(10,2), order_status VARCHAR(50) DEFAULT 'PENDING',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tblMessages (
    message_id INT PRIMARY KEY AUTO_INCREMENT, sender_id INT, receiver_id INT,
    message TEXT, date_sent TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tblSellerRequests (
    request_id INT PRIMARY KEY AUTO_INCREMENT, user_id INT,
    item_name VARCHAR(100), brand VARCHAR(50), description TEXT,
    price DECIMAL(10,2), image_path VARCHAR(255),
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','approved','rejected') DEFAULT 'pending'
);

INSERT INTO tblAdmin (username, email, password_hash, full_name) VALUES ('admin', 'admin@clothingstore.com', MD5('admin123'), 'System Administrator');
INSERT INTO tblUser (username, email, password_hash, full_name, status, user_type) VALUES
('john_doe', 'john@email.com', MD5('password123'), 'John Doe', 'verified', 'customer'),
('jane_smith', 'jane@email.com', MD5('password123'), 'Jane Smith', 'pending', 'customer');
INSERT INTO tblClothes (name, description, brand, category, price, condition_status, quantity, image_path) VALUES
('Classic White T-Shirt', '100% cotton', 'Zara', 'T-Shirts', 180.00, 'NEW', 10, 'images/tshirt.jpg'),
('Vintage Leather Jacket', 'Classic black leather', 'Saint Laurent', 'Jackets', 1450.00, 'LIKE-NEW', 3, 'images/jacket.jpg');