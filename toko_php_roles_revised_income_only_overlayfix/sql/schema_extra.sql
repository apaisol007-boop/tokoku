-- Run this in phpMyAdmin (Database: paisol_store) to create products + orders tables.
-- Note: users table already exists in your DB (id, name, email, password_hash, role, created_at).

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  price INT NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) NULL,
  badge VARCHAR(50) NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  customer_name VARCHAR(120) NOT NULL,
  customer_phone VARCHAR(30) NOT NULL,
  total INT NOT NULL DEFAULT 0,
  status ENUM('WAITING_PAYMENT','PAID','PROCESSING','DONE','CANCELLED') NOT NULL DEFAULT 'WAITING_PAYMENT',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(user_id),
  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NULL,
  product_name VARCHAR(120) NOT NULL,
  price INT NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  qty INT NOT NULL DEFAULT 1,
  subtotal INT NOT NULL DEFAULT 0,
  INDEX(order_id),
  CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON DELETE CASCADE ON UPDATE CASCADE
);


-- Sample products (optional)
INSERT INTO products (name, price, image, badge, status) VALUES
('Coklat Topping', 5000, 'assets/img/p1.jpg', 'Best', 'active'),
('Keju Topping', 6000, 'assets/img/p2.jpg', 'New', 'active'),
('Oreo Crumbs', 7000, 'assets/img/p3.jpg', NULL, 'active'),
('Matcha Powder', 8000, 'assets/img/p4.jpg', NULL, 'active');
