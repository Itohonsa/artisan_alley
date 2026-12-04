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