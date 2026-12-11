
CREATE TABLE suppliers (
    supplier_id INT AUTO_INCREMENT PRIMARY KEY,
    business_name VARCHAR(100) NOT NULL,
    supplier_description TEXT,
    logo VARCHAR(255),
    username VARCHAR(50) UNIQUE,
    password_hash VARCHAR(255)
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT,
    product_code VARCHAR(20),
    product_name VARCHAR(100),
    product_description TEXT,
    price DECIMAL(10, 2),
    stock INT,
    image VARCHAR(255),

    FOREIGN KEY (supplier_id)
        REFERENCES suppliers(supplier_id)
);

CREATE TABLE supplier_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT,
    username VARCHAR(50),
    password_hash VARCHAR(255),

    FOREIGN KEY(supplier_id)
        REFERENCES suppliers(supplier_id)
);


-- Creating tables for stall creation and management
CREATE TABLE IF NOT EXISTS stalls (
    stall_id INT AUTO_INCREMENT PRIMARY KEY,
    stall_reference VARCHAR(50),
    stall_size VARCHAR(20),
    dimensions VARCHAR(20),
    price DECIMAL(6, 2)
);

INSERT INTO stalls(stall_reference, stall_size, dimensions, price) 
VALUES
('S1', 'Large', '5m x 3m', 75),
('S2', 'Standard', '5m x 3m', 75),
('S3', 'Large', '5m x 3m', 75),
('S4', 'Compact', '5m x 3m', 75),
('S5', 'Standard', '5m x 3m', 75),
('S6', 'Large', '5m x 3m', 75),
('S7', 'Compact', '5m x 3m', 75),
('S8', 'Standard', '5m x 3m', 75),
('S9', 'Medium', '5m x 3m', 75),
('S10', 'Large', '5m x 3m', 75);

CREATE TABLE IF NOT EXISTS market_dates(
    market_id INT AUTO_INCREMENT PRIMARY KEY,
    market_date DATE
);

INSERT INTO market_dates(market_date)
VALUES
('2027-12-25'),
('2027-11-05'),
('2027-08-01');

CREATE TABLE IF NOT EXISTS stall_bookings(
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_id INT NOT NULL,
    stall_id INT NOT NULL,
    market_id INT NOT NULL,
    payment_status VARCHAR(20) DEFAULT 'Pending'
);

-- DROP TABLE IF EXISTS stall_bookings, stall, market_dates, suppliers, products, supplier_users;
