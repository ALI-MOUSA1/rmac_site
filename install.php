<?php
/**
 * نصب‌کننده خودکار سایت
 * این فایل را پس از آپلود روی هاست اجرا کنید
 */

$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step == 2) {
    $db_host = trim($_POST['db_host']);
    $db_name = trim($_POST['db_name']);
    $db_user = trim($_POST['db_user']);
    $db_pass = $_POST['db_pass'];
    $admin_user = trim($_POST['admin_user']);
    $admin_pass = $_POST['admin_pass'];
    $admin_name = trim($_POST['admin_name']);
    $admin_email = trim($_POST['admin_email']);
    
    try {
        // اتصال به دیتابیس
        $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // ساخت دیتابیس
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci");
        $pdo->exec("USE `$db_name`");
        
        // ساخت جداول
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS admins (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                email VARCHAR(100),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("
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
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS services (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(200) NOT NULL,
                description TEXT,
                icon VARCHAR(50),
                sort_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("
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
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS team (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                position VARCHAR(200),
                image VARCHAR(255),
                sort_order INT DEFAULT 0,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL,
                subject VARCHAR(200),
                message TEXT NOT NULL,
                is_read TINYINT(1) DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        $pdo->exec("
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
            )
        ");
        
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS stats (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(100) NOT NULL,
                value INT NOT NULL DEFAULT 0,
                icon VARCHAR(50),
                sort_order INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
        
        // درج داده‌های پیش‌فرض
        $admin_hash = password_hash($admin_pass, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO admins (username, password, full_name, email) VALUES (?, ?, ?, ?)")
            ->execute([$admin_user, $admin_hash, $admin_name, $admin_email]);
        
        $pdo->exec("INSERT INTO settings (site_name, site_description, phone, email, address, about_title, about_text, hero_title, hero_subtitle) VALUES 
            ('شرکت آینده کاسپین', 'طراحی سیستم های هوشمند یکپارچه نرم افزاری مالی، اداری، حسابداری و مدیریتی', '+98 912 481 8264', 'rmfuturec@gmail.com', 'ایران تهران', 'درباره ما', 'ما در این مجموعه تلاش میکنیم تا با ترکیب پلتفرم های مختلف و استفاده از تکنولوژی روز مسیر را برای رفع نیاز های شما هموار کنیم', 'شرکت طراحی و مهندسی آینده کاسپین', 'طراحی سیستم های هوشمند یکپارچه نرم افزاری مالی، اداری، حسابداری و مدیریتی')");
        
        $pdo->exec("INSERT INTO services (title, description, icon, sort_order) VALUES 
            ('طراحی سایت', 'طراحی سایت با جدیدترین متد های روز دنیا با توجه به نیاز شما - فروشگاهی، خبری، شخصی', 'fa-globe', 1),
            ('طراحی اپ موبایل', 'طراحی اختصاصی اپ های کاربردی و آنلاین برای سیستم عامل های iOS و اندروید', 'fa-mobile', 2),
            ('طراحی صنعتی', 'ایجاد پلتفرم های مختلف با توجه به نیاز شما - طراحی و ساخت نرم افزار و سخت افزار', 'fa-cogs', 3)");
        
        $pdo->exec("INSERT INTO stats (title, value, icon, sort_order) VALUES 
            ('مشتری‌ها', 274, 'fa-users', 1),
            ('پروژه‌ها', 421, 'fa-folder', 2),
            ('ساعت پشتیبانی', 1364, 'fa-clock', 3),
            ('کار سخت', 18, 'fa-briefcase', 4)");
        
        // بروزرسانی فایل config.php
        $config_content = "<?php
// تنظیمات دیتابیس
define('DB_HOST', '$db_host');
define('DB_NAME', '$db_name');
define('DB_USER', '$db_user');
define('DB_PASS', '$db_pass');
define('DB_CHARSET', 'utf8mb4');

// تنظیمات سایت
define('SITE_URL', 'http://" . $_SERVER['HTTP_HOST'] . "');
define('UPLOAD_DIR', 'uploads/');

// اتصال به دیتابیس
try {
    \$pdo = new PDO(
        \"mysql:host=\" . DB_HOST . \";dbname=\" . DB_NAME . \";charset=\" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException \$e) {
    die(\"خطا در اتصال به دیتابیس: \" . \$e->getMessage());
}

// تابع کمکی برای دریافت تنظیمات
function getSettings(\$pdo) {
    \$stmt = \$pdo->query(\"SELECT * FROM settings LIMIT 1\");
    return \$stmt->fetch();
}

// تابع بررسی لاگین
function isLoggedIn() {
    return isset(\$_SESSION['admin_id']);
}

// تابع ریدایرکت
function redirect(\$url) {
    header(\"Location: \$url\");
    exit;
}

// تابع پاکسازی ورودی
function sanitize(\$input) {
    return htmlspecialchars(trim(\$input), ENT_QUOTES, 'UTF-8');
}

// شروع سشن
session_start();
?>";
        
        file_put_contents('config.php', $config_content);
        
        $message = 'نصب با موفقیت انجام شد!';
        $step = 3;
        
    } catch (PDOException $e) {
        $error = 'خطا: ' . $e->getMessage();
    } catch (Exception $e) {
        $error = 'خطا: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نصب سایت - آینده کاسپین</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap');
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Vazirmatn', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .install-box {
            background: #fff;
            border-radius: 16px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .install-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .install-header h1 {
            font-size: 1.5rem;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        .install-header p {
            color: #6c757d;
        }
        .steps {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }
        .step {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: #999;
        }
        .step.active {
            color: #1a73e8;
            font-weight: 700;
        }
        .step.done {
            color: #34a853;
        }
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eee;
            font-size: 0.8rem;
            font-weight: 700;
        }
        .step.active .step-number {
            background: #1a73e8;
            color: #fff;
        }
        .step.done .step-number {
            background: #34a853;
            color: #fff;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-family: 'Vazirmatn', sans-serif;
            font-size: 14px;
            transition: all 0.3s;
        }
        .form-group input:focus {
            border-color: #1a73e8;
            outline: none;
            box-shadow: 0 0 0 3px rgba(26,115,232,0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 500;
            font-size: 15px;
            border: none;
            cursor: pointer;
            font-family: 'Vazirmatn', sans-serif;
            transition: all 0.3s;
            width: 100%;
            text-align: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1a73e8, #1557b0);
            color: #fff;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(26,115,232,0.3);
        }
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .success-box {
            text-align: center;
            padding: 20px;
        }
        .success-box i {
            font-size: 60px;
            color: #34a853;
            margin-bottom: 20px;
        }
        .success-box h2 {
            color: #1a1a2e;
            margin-bottom: 10px;
        }
        .success-box p {
            color: #6c757d;
            margin-bottom: 20px;
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
            color: #555;
        }
        .section-title {
            font-size: 1rem;
            color: #1a1a2e;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #eee;
        }
        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="install-box">
        <div class="install-header">
            <h1>🚀 نصب سایت شرکت آینده کاسپین</h1>
            <p>نصب‌کننده خودکار سیستم مدیریت محتوا</p>
        </div>
        
        <div class="steps">
            <div class="step <?php echo $step >= 1 ? ($step > 1 ? 'done' : 'active') : ''; ?>">
                <div class="step-number"><?php echo $step > 1 ? '✓' : '1'; ?></div>
                <span>بررسی</span>
            </div>
            <div class="step <?php echo $step >= 2 ? ($step > 2 ? 'done' : 'active') : ''; ?>">
                <div class="step-number"><?php echo $step > 2 ? '✓' : '2'; ?></div>
                <span>تنظیمات</span>
            </div>
            <div class="step <?php echo $step >= 3 ? 'done' : ''; ?>">
                <div class="step-number"><?php echo $step >= 3 ? '✓' : '3'; ?></div>
                <span>پایان</span>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($step == 1): ?>
            <div class="info-box">
                <strong>✅ بررسی پیش‌نیازها:</strong><br>
                <?php
                $checks = [
                    'PHP' => version_compare(PHP_VERSION, '7.4.0', '>='),
                    'PDO MySQL' => extension_loaded('pdo_mysql'),
                    'JSON' => extension_loaded('json'),
                    'پوشه uploads قابل نوشتن' => is_writable('uploads/') || is_writable('.'),
                ];
                $all_ok = true;
                foreach ($checks as $name => $ok):
                    if (!$ok) $all_ok = false;
                ?>
                    <span style="color: <?php echo $ok ? '#34a853' : '#ea4335'; ?>">
                        <?php echo $ok ? '✅' : '❌'; ?> <?php echo $name; ?>
                        <?php if ($name == 'PHP') echo ' (نسخه ' . PHP_VERSION . ')'; ?>
                    </span><br>
                <?php endforeach; ?>
            </div>
            
            <?php if ($all_ok): ?>
                <a href="?step=2" class="btn btn-primary">ادامه نصب ←</a>
            <?php else: ?>
                <div class="alert alert-error">لطفاً پیش‌نیازها را برطرف کنید.</div>
            <?php endif; ?>
            
        <?php elseif ($step == 2): ?>
            <form method="POST" action="?step=2">
                <h3 class="section-title">📊 تنظیمات دیتابیس</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>هاست دیتابیس</label>
                        <input type="text" name="db_host" value="localhost" required>
                    </div>
                    <div class="form-group">
                        <label>نام دیتابیس</label>
                        <input type="text" name="db_name" value="rmac_site" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>نام کاربری دیتابیس</label>
                        <input type="text" name="db_user" value="root" required>
                    </div>
                    <div class="form-group">
                        <label>رمز عبور دیتابیس</label>
                        <input type="password" name="db_pass" value="">
                    </div>
                </div>
                
                <hr>
                <h3 class="section-title">👤 ساخت حساب مدیر</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label>نام کاربری مدیر</label>
                        <input type="text" name="admin_user" value="admin" required>
                    </div>
                    <div class="form-group">
                        <label>نام و نام خانوادگی</label>
                        <input type="text" name="admin_name" value="مدیر سایت" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>رمز عبور مدیر</label>
                        <input type="password" name="admin_pass" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label>ایمیل مدیر</label>
                        <input type="email" name="admin_email" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">نصب سایت 🚀</button>
            </form>
            
        <?php elseif ($step == 3): ?>
            <div class="success-box">
                <div style="font-size:60px; margin-bottom:20px;">🎉</div>
                <h2>نصب با موفقیت انجام شد!</h2>
                <p>سایت شما آماده استفاده است.</p>
                <div class="info-box" style="text-align:right;">
                    <strong>اطلاعات ورود به پنل مدیریت:</strong><br>
                    آدرس: <code>/admin/</code><br>
                    نام کاربری: <code><?php echo htmlspecialchars($_POST['admin_user'] ?? 'admin'); ?></code><br>
                    <br>
                    <strong style="color:#ea4335;">⚠️ مهم: فایل install.php را حذف کنید!</strong>
                </div>
                <a href="admin/login.php" class="btn btn-primary">ورود به پنل مدیریت</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
