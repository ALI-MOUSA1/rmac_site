<?php
require_once 'config.php';

// دریافت تنظیمات
$settings = getSettings($pdo);

// دریافت خدمات
$services = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

// دریافت نمونه کارها
$portfolio = $pdo->query("SELECT * FROM portfolio WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

// دریافت اعضای تیم
$team = $pdo->query("SELECT * FROM team WHERE is_active = 1 ORDER BY sort_order ASC")->fetchAll();

// دریافت آمار
$stats = $pdo->query("SELECT * FROM stats ORDER BY sort_order ASC")->fetchAll();

$page_title = 'صفحه اصلی';
include 'includes/header.php';
?>

<!-- بخش هیرو -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1><?php echo sanitize($settings['hero_title']); ?></h1>
        <p><?php echo sanitize($settings['hero_subtitle']); ?></p>
        <div class="hero-buttons">
            <a href="#services" class="btn btn-primary">خدمات ما</a>
            <a href="#contact" class="btn btn-outline">تماس با ما</a>
        </div>
        <div class="hero-platforms">
            <span><i class="fab fa-windows"></i> ویندوز</span>
            <span><i class="fab fa-android"></i> اندروید</span>
            <span><i class="fab fa-apple"></i> iOS</span>
        </div>
    </div>
</section>

<!-- بخش خدمات -->
<section id="services" class="section services-section">
    <div class="container">
        <div class="section-header">
            <h2>خدمات ما</h2>
            <p>ارائه بهترین خدمات نرم‌افزاری و سخت‌افزاری</p>
        </div>
        <div class="services-grid">
            <?php foreach ($services as $service): ?>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas <?php echo $service['icon']; ?>"></i>
                </div>
                <h3><?php echo sanitize($service['title']); ?></h3>
                <p><?php echo sanitize($service['description']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- بخش درباره ما -->
<section class="section about-section">
    <div class="container">
        <div class="section-header">
            <h2>درباره ما</h2>
            <p><?php echo sanitize($settings['about_text']); ?></p>
        </div>
        <div class="about-grid">
            <div class="about-item">
                <div class="about-icon"><i class="fas fa-tools"></i></div>
                <h3>ساخت</h3>
                <p>ساخت محصول نهایی که شامل مجموعه‌ای از نرم‌افزارهای مختلف روی سیستم عامل‌های گوناگون و ایجاد ارتباط کامل بین آنها</p>
            </div>
            <div class="about-item">
                <div class="about-icon"><i class="fas fa-chart-line"></i></div>
                <h3>تحلیل</h3>
                <p>تحلیل مهندسی و پیدا کردن پروسه‌های مورد نیاز و حذف موارد اضافی و ایجاد الگوهای مناسب با بالاترین بازدهی</p>
            </div>
            <div class="about-item">
                <div class="about-icon"><i class="fas fa-paint-brush"></i></div>
                <h3>طراحی</h3>
                <p>طراحی چشم‌نواز و آشنایی تکنسین‌های ما به اصول طراحی رابط‌های کاربری موجب ایجاد ارتباط عمیق بین نرم‌افزار و کاربران می‌گردد</p>
            </div>
        </div>
    </div>
</section>

<!-- بخش آمار -->
<section class="section stats-section">
    <div class="container">
        <div class="stats-grid">
            <?php foreach ($stats as $stat): ?>
            <div class="stat-item">
                <div class="stat-icon"><i class="fas <?php echo $stat['icon']; ?>"></i></div>
                <div class="stat-number" data-target="<?php echo $stat['value']; ?>">0</div>
                <div class="stat-title"><?php echo sanitize($stat['title']); ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- بخش نمونه کارها -->
<section id="portfolio" class="section portfolio-section">
    <div class="container">
        <div class="section-header">
            <h2>نمونه کارها</h2>
            <p>برخی از پروژه‌های انجام شده</p>
        </div>
        <div class="portfolio-filter">
            <button class="filter-btn active" data-filter="all">همه</button>
            <button class="filter-btn" data-filter="web">وب</button>
            <button class="filter-btn" data-filter="app">اپلیکیشن</button>
            <button class="filter-btn" data-filter="device">دستگاه</button>
        </div>
        <div class="portfolio-grid">
            <?php foreach ($portfolio as $item): ?>
            <div class="portfolio-item" data-category="<?php echo $item['category']; ?>">
                <div class="portfolio-image">
                    <?php if ($item['image']): ?>
                    <img src="uploads/<?php echo $item['image']; ?>" alt="<?php echo sanitize($item['title']); ?>">
                    <?php else: ?>
                    <div class="portfolio-placeholder"><i class="fas fa-image"></i></div>
                    <?php endif; ?>
                    <div class="portfolio-overlay">
                        <h4><?php echo sanitize($item['title']); ?></h4>
                        <p><?php echo sanitize($item['category'] === 'web' ? 'وب' : ($item['category'] === 'app' ? 'اپلیکیشن' : 'دستگاه')); ?></p>
                        <?php if ($item['link']): ?>
                        <a href="<?php echo $item['link']; ?>" target="_blank" class="btn btn-sm">مشاهده</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- بخش تیم -->
<section id="team" class="section team-section">
    <div class="container">
        <div class="section-header">
            <h2>تیم ما</h2>
            <p>افرادی که در کنار شما هستند</p>
        </div>
        <div class="team-grid">
            <?php foreach ($team as $member): ?>
            <div class="team-card">
                <div class="team-image">
                    <?php if ($member['image']): ?>
                    <img src="uploads/<?php echo $member['image']; ?>" alt="<?php echo sanitize($member['name']); ?>">
                    <?php else: ?>
                    <div class="team-placeholder"><i class="fas fa-user"></i></div>
                    <?php endif; ?>
                </div>
                <h3><?php echo sanitize($member['name']); ?></h3>
                <p><?php echo sanitize($member['position']); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- بخش تماس با ما -->
<section id="contact" class="section contact-section">
    <div class="container">
        <div class="section-header">
            <h2>تماس با ما</h2>
            <p>ما آماده پاسخگویی به سوالات شما هستیم</p>
        </div>
        <div class="contact-grid">
            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>آدرس</h4>
                        <p><?php echo sanitize($settings['address']); ?></p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>شماره تلفن</h4>
                        <p><a href="tel:<?php echo $settings['phone']; ?>"><?php echo sanitize($settings['phone']); ?></a></p>
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>ایمیل</h4>
                        <p><a href="mailto:<?php echo $settings['email']; ?>"><?php echo sanitize($settings['email']); ?></a></p>
                    </div>
                </div>
            </div>
            <div class="contact-form">
                <?php if (isset($_POST['send_message'])): ?>
                    <?php
                    $name = sanitize($_POST['name']);
                    $email = sanitize($_POST['email']);
                    $subject = sanitize($_POST['subject']);
                    $message = sanitize($_POST['message']);
                    
                    if ($name && $email && $message) {
                        $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$name, $email, $subject, $message]);
                        echo '<div class="alert alert-success">پیام شما با موفقیت ارسال شد. با تشکر!</div>';
                    } else {
                        echo '<div class="alert alert-error">لطفاً تمام فیلدهای ضروری را پر کنید.</div>';
                    }
                    ?>
                <?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="نام و نام خانوادگی" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="ایمیل" required>
                    </div>
                    <div class="form-group">
                        <input type="text" name="subject" placeholder="موضوع">
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="پیام شما" rows="5" required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn btn-primary">ارسال پیام</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
