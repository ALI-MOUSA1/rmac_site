<?php
// ===== تنظیمات دیتابیس =====
// این اطلاعات را از هاستینگ یا MySQL خود دریافت کنید

define('DB_HOST', 'localhost');
define('DB_NAME', 'rmac_site');
define('DB_USER', 'root');
define('DB_PASS', 'ali123'); // ⚠️ رمز عبور MySQL خود را اینجا وارد کنید
define('DB_CHARSET', 'utf8mb4');

// تنظیمات سایت
define('SITE_URL', 'http://localhost/rmac');
define('UPLOAD_DIR', 'uploads/');

// اتصال به دیتابیس
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("خطا در اتصال به دیتابیس: " . $e->getMessage());
}

// تابع کمکی برای دریافت تنظیمات
function getSettings($pdo) {
    $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
    return $stmt->fetch();
}

// تابع بررسی لاگین
function isLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// تابع ریدایرکت
function redirect($url) {
    header("Location: $url");
    exit;
}

// تابع پاکسازی ورودی
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// شروع سشن
session_start();
?>
