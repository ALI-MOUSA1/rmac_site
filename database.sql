-- Database: rmac_site
CREATE DATABASE IF NOT EXISTS rmac_site CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci;
USE rmac_site;

-- جدول مدیران
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول تنظیمات سایت
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(100) NOT NULL,
    site_description TEXT,
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
    about_title VARCHAR(200),
    about_text TEXT,
    hero_title VARCHAR(200),
    hero_subtitle TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- جدول خدمات
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول نمونه کارها
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category ENUM('web', 'app', 'device', 'all') DEFAULT 'all',
    description TEXT,
    image VARCHAR(255),
    link VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول اعضای تیم
CREATE TABLE IF NOT EXISTS team (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(200),
    image VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول پیام‌های تماس
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول اسلایدرها
CREATE TABLE IF NOT EXISTS sliders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200),
    subtitle TEXT,
    image VARCHAR(255),
    button_text VARCHAR(100),
    button_link VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- جدول آمار
CREATE TABLE IF NOT EXISTS stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    value INT NOT NULL DEFAULT 0,
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- درج داده‌های پیش‌فرض
INSERT INTO admins (username, password, full_name, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2UheUPIWMHe', 'مدیر سایت', 'admin@example.com');
-- password: admin123

INSERT INTO settings (site_name, site_description, phone, email, address, about_title, about_text, hero_title, hero_subtitle) VALUES 
('شرکت آینده کاسپین', 'طراحی سیستم های هوشمند یکپارچه نرم افزاری مالی، اداری، حسابداری و مدیریتی', '+98 912 481 8264', 'rmfuturec@gmail.com', 'ایران تهران', 'درباره ما', 'ما در این مجموعه تلاش میکنیم تا با ترکیب پلتفرم های مختلف و استفاده از تکنولوژی روز مسیر را برای رفع نیاز های شما هموار کنیم', 'شرکت طراحی و مهندسی آینده کاسپین', 'طراحی سیستم های هوشمند یکپارچه نرم افزاری مالی، اداری، حسابداری و مدیریتی');

INSERT INTO services (title, description, icon, sort_order) VALUES 
('طراحی سایت', 'طراحی سایت با جدیدترین متد های روز دنیا با توجه به نیاز شما - فروشگاهی، خبری، شخصی', 'fa-globe', 1),
('طراحی اپ موبایل', 'طراحی اختصاصی اپ های کاربردی و آنلاین برای سیستم عامل های iOS و اندروید', 'fa-mobile', 2),
('طراحی صنعتی', 'ایجاد پلتفرم های مختلف با توجه به نیاز شما - طراحی و ساخت نرم افزار و سخت افزار', 'fa-cogs', 3);

INSERT INTO stats (title, value, icon, sort_order) VALUES 
('مشتری‌ها', 274, 'fa-users', 1),
('پروژه‌ها', 421, 'fa-folder', 2),
('ساعت پشتیبانی', 1364, 'fa-clock', 3),
('کار سخت', 18, 'fa-briefcase', 4);
