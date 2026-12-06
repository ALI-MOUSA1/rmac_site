<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// حذف پیام
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM messages WHERE id = ?")->execute([$id]);
    redirect('messages.php?msg=deleted');
}

// مشاهده پیام
if (isset($_GET['view'])) {
    $id = (int)$_GET['view'];
    $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?")->execute([$id]);
}

$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();

// جزئیات یک پیام
$view_message = null;
if (isset($_GET['view'])) {
    $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
    $stmt->execute([(int)$_GET['view']]);
    $view_message = $stmt->fetch();
}

$page_title = 'پیام‌ها';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-envelope"></i> پیام‌های تماس</h1>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php 
        if ($_GET['msg'] == 'deleted') echo 'پیام حذف شد';
        ?>
    </div>
<?php endif; ?>

<?php if ($view_message): ?>
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-envelope-open"></i> جزئیات پیام</h3>
        <a href="messages.php" class="btn btn-sm btn-outline">بازگشت</a>
    </div>
    <div class="card-body">
        <div class="message-detail">
            <div class="message-info">
                <p><strong>نام:</strong> <?php echo sanitize($view_message['name']); ?></p>
                <p><strong>ایمیل:</strong> <a href="mailto:<?php echo $view_message['email']; ?>"><?php echo sanitize($view_message['email']); ?></a></p>
                <p><strong>موضوع:</strong> <?php echo sanitize($view_message['subject']); ?></p>
                <p><strong>تاریخ:</strong> <?php echo date('Y/m/d H:i', strtotime($view_message['created_at'])); ?></p>
            </div>
            <div class="message-body">
                <h4>متن پیام:</h4>
                <p><?php echo nl2br(sanitize($view_message['message'])); ?></p>
            </div>
            <a href="mailto:<?php echo $view_message['email']; ?>" class="btn btn-primary">
                <i class="fas fa-reply"></i> پاسخ از طریق ایمیل
            </a>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="admin-card">
    <div class="card-header">
        <h3>لیست پیام‌ها (<?php echo count($messages); ?>)</h3>
    </div>
    <div class="card-body">
        <?php if (empty($messages)): ?>
            <p class="no-data">پیامی وجود ندارد</p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نام</th>
                        <th>ایمیل</th>
                        <th>موضوع</th>
                        <th>تاریخ</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                    <tr class="<?php echo !$msg['is_read'] ? 'unread' : ''; ?>">
                        <td><?php echo $msg['id']; ?></td>
                        <td><?php echo sanitize($msg['name']); ?></td>
                        <td><?php echo sanitize($msg['email']); ?></td>
                        <td><?php echo sanitize($msg['subject']); ?></td>
                        <td><?php echo date('Y/m/d', strtotime($msg['created_at'])); ?></td>
                        <td>
                            <?php if ($msg['is_read']): ?>
                                <span class="badge badge-success">خوانده شده</span>
                            <?php else: ?>
                                <span class="badge badge-warning">جدید</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="messages.php?view=<?php echo $msg['id']; ?>" class="btn btn-sm btn-primary" title="مشاهده"><i class="fas fa-eye"></i></a>
                            <a href="messages.php?delete=<?php echo $msg['id']; ?>" class="btn btn-sm btn-danger" title="حذف" onclick="return confirm('آیا مطمئن هستید؟')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
