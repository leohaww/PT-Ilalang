-- Database: ilalang_property
-- PT Ilalang Arsitek Property Management System

CREATE DATABASE IF NOT EXISTS ilalang_property;
USE ilalang_property;

-- Tabel Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    phone VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    last_login DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Categories (Tipe Properti)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Properties
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    category_id INT,
    price DECIMAL(15,2) NOT NULL,
    land_area INT NOT NULL COMMENT 'Luas tanah (m2)',
    building_area INT NOT NULL COMMENT 'Luas bangunan (m2)',
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    address TEXT,
    description TEXT,
    facilities TEXT COMMENT 'JSON format',
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    status ENUM('tersedia', 'booking', 'terjual') DEFAULT 'tersedia',
    featured BOOLEAN DEFAULT FALSE,
    views INT DEFAULT 0,
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Property Images
CREATE TABLE property_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    caption VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- Tabel Floor Plans
CREATE TABLE floor_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    title VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- Tabel Bookings / Inquiries
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    message TEXT,
    booking_type ENUM('survei', 'minat', 'informasi') DEFAULT 'minat',
    status ENUM('pending', 'process', 'done', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- Tabel Testimonials
CREATE TABLE testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    property_id INT,
    content TEXT NOT NULL,
    rating INT DEFAULT 5,
    image_path VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
);

-- Tabel Articles/Blog
CREATE TABLE articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    excerpt TEXT,
    image_path VARCHAR(255),
    author_id INT,
    status ENUM('draft', 'published') DEFAULT 'draft',
    views INT DEFAULT 0,
    published_at DATETIME,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tabel Site Settings
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type VARCHAR(50) DEFAULT 'text',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Activity Logs
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    activity VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert Default Admin
INSERT INTO users (name, email, password, role, phone) VALUES 
('Admin Ilalang', 'admin@ilalang.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '081131988000');
-- Password default: password

-- Insert Default Categories
INSERT INTO categories (name, slug, description) VALUES 
('Rumah Subsidi', 'rumah-subsidi', 'Rumah dengan program subsidi pemerintah'),
('Rumah Komersial', 'rumah-komersial', 'Rumah komersial tanpa subsidi'),
('Rumah Mewah', 'rumah-mewah', 'Rumah dengan desain eksklusif dan mewah'),
('Kavling', 'kavling', 'Kavling siap bangun');

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value, setting_type) VALUES 
('site_name', 'PT Ilalang Arsitek', 'text'),
('site_tagline', 'Better Design, Better Value', 'text'),
('site_description', 'Perusahaan Arsitektur, Interior, Branding, dan Konstruksi', 'textarea'),
('company_address', 'Jl. Sulfat Agung IV No.11, Purwantoro, Kec. Blimbing, Kota Malang, Jawa Timur 65126', 'textarea'),
('company_phone', '0811 319 8800', 'text'),
('company_email', 'ilalang.corp@gmail.com', 'text'),
('company_whatsapp', '6281131988000', 'text'),
('instagram_url', 'https://instagram.com/ilalang.architect', 'text'),
('facebook_url', '', 'text'),
('youtube_url', '', 'text');
