<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// دریافت آمار
$total_messages = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$unread_messages = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read = 0")->fetchColumn();
$total_portfolio = $pdo->query("SELECT COUNT(*) FROM portfolio")->fetchColumn();
$total_services = $pdo->query("SELECT COUNT(*) FROM services")->fetchColumn();
$total_team = $pdo->query("SELECT COUNT(*) FROM team")->fetchColumn();

// آخرین پیام‌ها
$recent_messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();

$page_title = 'داشبورد';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-tachometer-alt"></i> داشبورد</h1>
    <p>خوش آمدید، <?php echo $_SESSION['admin_name']; ?></p>
</div>

<div class="stats-cards">
    <div class="stat-card">
        <div class="stat-card-icon blue"><i class="fas fa-envelope"></i></div>
        <div class="stat-card-info">
            <h3><?php echo $total_messages; ?></h3>
            <p>کل پیام‌ها</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon red"><i class="fas fa-envelope-open"></i></div>
        <div class="stat-card-info">
            <h3><?php echo $unread_messages; ?></h3>
            <p>پیام‌های خوانده نشده</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon green"><i class="fas fa-briefcase"></i></div>
        <div class="stat-card-info">
            <h3><?php echo $total_portfolio; ?></h3>
            <p>نمونه کارها</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon orange"><i class="fas fa-cogs"></i></div>
        <div class="stat-card-info">
            <h3><?php echo $total_services; ?></h3>
            <p>خدمات</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-icon purple"><i class="fas fa-users"></i></div>
        <div class="stat-card-info">
            <h3><?php echo $total_team; ?></h3>
            <p>اعضای تیم</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="dashboard-card">
        <div class="card-header">
            <h3><i class="fas fa-envelope"></i> آخرین پیام‌ها</h3>
            <a href="messages.php" class="btn btn-sm btn-primary">مشاهده همه</a>
        </div>
        <div class="card-body">
            <?php if (empty($recent_messages)): ?>
                <p class="no-data">پیامی وجود ندارد</p>
            <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>نام</th>
                            <th>موضوع</th>
                            <th>تاریخ</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_messages as $msg): ?>
                        <tr>
                            <td><?php echo sanitize($msg['name']); ?></td>
                            <td><?php echo sanitize($msg['subject']); ?></td>
                            <td><?php echo date('Y/m/d', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <?php if ($msg['is_read']): ?>
                                    <span class="badge badge-success">خوانده شده</span>
                                <?php else: ?>
                                    <span class="badge badge-warning">جدید</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="dashboard-card">
        <div class="card-header">
            <h3><i class="fas fa-link"></i> دسترسی سریع</h3>
        </div>
        <div class="card-body">
            <div class="quick-links">
                <a href="services.php" class="quick-link"><i class="fas fa-cogs"></i> مدیریت خدمات</a>
                <a href="portfolio.php" class="quick-link"><i class="fas fa-briefcase"></i> مدیریت نمونه کارها</a>
                <a href="team.php" class="quick-link"><i class="fas fa-users"></i> مدیریت تیم</a>
                <a href="messages.php" class="quick-link"><i class="fas fa-envelope"></i> پیام‌ها</a>
                <a href="stats.php" class="quick-link"><i class="fas fa-chart-bar"></i> مدیریت آمار</a>
                <a href="settings.php" class="quick-link"><i class="fas fa-cog"></i> تنظیمات سایت</a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
