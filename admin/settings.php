<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$settings = getSettings($pdo);
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site_name = sanitize($_POST['site_name']);
    $site_description = sanitize($_POST['site_description']);
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    $address = sanitize($_POST['address']);
    $about_title = sanitize($_POST['about_title']);
    $about_text = sanitize($_POST['about_text']);
    $hero_title = sanitize($_POST['hero_title']);
    $hero_subtitle = sanitize($_POST['hero_subtitle']);
    
    $stmt = $pdo->prepare("UPDATE settings SET site_name=?, site_description=?, phone=?, email=?, address=?, about_title=?, about_text=?, hero_title=?, hero_subtitle=? WHERE id=1");
    $stmt->execute([$site_name, $site_description, $phone, $email, $address, $about_title, $about_text, $hero_title, $hero_subtitle]);
    
    $success = 'تنظیمات با موفقیت ذخیره شد';
    $settings = getSettings($pdo);
}

// تغییر رمز عبور
if (isset($_POST['change_password'])) {
    $current_pass = $_POST['current_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $admin = $stmt->fetch();
    
    if (password_verify($current_pass, $admin['password'])) {
        if ($new_pass === $confirm_pass && strlen($new_pass) >= 6) {
            $hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([$hash, $_SESSION['admin_id']]);
            $success = 'رمز عبور با موفقیت تغییر کرد';
        } else {
            $error = 'رمز عبور جدید باید حداقل 6 کاراکتر و با تکرار آن مطابقت داشته باشد';
        }
    } else {
        $error = 'رمز عبور فعلی اشتباه است';
    }
}

$page_title = 'تنظیمات سایت';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-cog"></i> تنظیمات سایت</h1>
</div>

<?php if (isset($success)): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-card">
    <div class="card-header">
        <h3>تنظیمات عمومی سایت</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label>نام سایت</label>
                    <input type="text" name="site_name" value="<?php echo sanitize($settings['site_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>توضیحات سایت</label>
                    <textarea name="site_description" rows="2"><?php echo sanitize($settings['site_description']); ?></textarea>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>شماره تلفن</label>
                    <input type="text" name="phone" value="<?php echo sanitize($settings['phone']); ?>">
                </div>
                <div class="form-group">
                    <label>ایمیل</label>
                    <input type="email" name="email" value="<?php echo sanitize($settings['email']); ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label>آدرس</label>
                <input type="text" name="address" value="<?php echo sanitize($settings['address']); ?>">
            </div>
            
            <hr style="margin: 20px 0; border-color: #eee;">
            <h4 style="margin-bottom: 15px;">بخش هیرو (بالای صفحه)</h4>
            
            <div class="form-group">
                <label>عنوان اصلی</label>
                <input type="text" name="hero_title" value="<?php echo sanitize($settings['hero_title']); ?>">
            </div>
            <div class="form-group">
                <label>زیرعنوان</label>
                <textarea name="hero_subtitle" rows="2"><?php echo sanitize($settings['hero_subtitle']); ?></textarea>
            </div>
            
            <hr style="margin: 20px 0; border-color: #eee;">
            <h4 style="margin-bottom: 15px;">بخش درباره ما</h4>
            
            <div class="form-group">
                <label>عنوان درباره ما</label>
                <input type="text" name="about_title" value="<?php echo sanitize($settings['about_title']); ?>">
            </div>
            <div class="form-group">
                <label>متن درباره ما</label>
                <textarea name="about_text" rows="3"><?php echo sanitize($settings['about_text']); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> ذخیره تنظیمات
            </button>
        </form>
    </div>
</div>

<div class="admin-card" style="margin-top: 20px;">
    <div class="card-header">
        <h3>تغییر رمز عبور</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="form-group">
                <label>رمز عبور فعلی</label>
                <input type="password" name="current_password" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>رمز عبور جدید</label>
                    <input type="password" name="new_password" required minlength="6">
                </div>
                <div class="form-group">
                    <label>تکرار رمز عبور جدید</label>
                    <input type="password" name="confirm_password" required minlength="6">
                </div>
            </div>
            <button type="submit" name="change_password" class="btn btn-primary">
                <i class="fas fa-key"></i> تغییر رمز عبور
            </button>
        </form>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
