-- Database: booking_system
CREATE DATABASE IF NOT EXISTS booking_system;
USE booking_system;

-- ===========================
-- 1. USERS TABLE
-- ===========================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer'
);

-- Insert default admin (password: admin123)
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('staff1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer');

-- ===========================
-- 2. SERVICE CATEGORIES TABLE
-- ===========================
CREATE TABLE IF NOT EXISTS service_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample categories
INSERT INTO service_categories (name, description) VALUES 
('Spa Services', 'Relaxing spa treatments and massages'),
('Beauty Services', 'Hair, nail, and beauty treatments'),
('Wellness', 'Health and wellness services');

-- ===========================
-- 3. SERVICES TABLE
-- ===========================
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) DEFAULT 0,
    duration_minutes INT DEFAULT 60,
    description TEXT,
    FOREIGN KEY (category_id) REFERENCES service_categories(id) ON DELETE SET NULL
);

-- Sample services
INSERT INTO services (category_id, name, price, duration_minutes, description) VALUES
(1, 'Swedish Massage', 1200.00, 60, 'Relaxing full body massage'),
(1, 'Aromatherapy', 1500.00, 90, 'Essential oils massage therapy'),
(2, 'Hair Cut & Style', 800.00, 45, 'Professional haircut and styling'),
(2, 'Manicure & Pedicure', 600.00, 60, 'Nail care and polishing'),
(3, 'Yoga Session', 500.00, 60, 'One-on-one yoga training');

-- ===========================
-- 4. BOOKINGS TABLE
-- ===========================
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_id INT NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(20),
    customer_email VARCHAR(100),
    status ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    special_requests TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- Sample bookings
INSERT INTO bookings (user_id, service_id, customer_name, customer_phone, customer_email, status, booking_date, booking_time) VALUES
(2, 1, 'Juan Dela Cruz', '09171234567', 'juan@email.com', 'confirmed', '2024-01-15', '14:00:00'),
(NULL, 3, 'Maria Santos', '09179876543', 'maria@email.com', 'pending', '2024-01-16', '10:30:00');

-- ===========================
-- 5. PAYMENTS TABLE
-- ===========================
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cash','gcash','credit_card','bank_transfer') DEFAULT 'cash',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    payment_date TIMESTAMP NULL,
    transaction_id VARCHAR(100),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

-- Sample payments
INSERT INTO payments (booking_id, amount, payment_method, payment_status, payment_date) VALUES
(1, 1200.00, 'gcash', 'paid', NOW()),
(2, 800.00, 'cash', 'pending', NULL);