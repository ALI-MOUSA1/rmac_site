<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// حذف آمار
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM stats WHERE id = ?")->execute([$id]);
    redirect('stats.php?msg=deleted');
}

// ویرایش یا افزودن
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $title = sanitize($_POST['title']);
    $value = (int)$_POST['value'];
    $icon = sanitize($_POST['icon']);
    $sort_order = (int)$_POST['sort_order'];
    
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE stats SET title=?, value=?, icon=?, sort_order=? WHERE id=?");
        $stmt->execute([$title, $value, $icon, $sort_order, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO stats (title, value, icon, sort_order) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $value, $icon, $sort_order]);
    }
    redirect('stats.php?msg=saved');
}

$stats = $pdo->query("SELECT * FROM stats ORDER BY sort_order ASC")->fetchAll();
$edit_stat = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM stats WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_stat = $stmt->fetch();
}

$page_title = 'مدیریت آمار';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-chart-bar"></i> مدیریت آمار</h1>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php 
        if ($_GET['msg'] == 'saved') echo 'عملیات با موفقیت انجام شد';
        elseif ($_GET['msg'] == 'deleted') echo 'آمار حذف شد';
        ?>
    </div>
<?php endif; ?>

<div class="admin-grid">
    <div class="admin-card">
        <div class="card-header">
            <h3><?php echo $edit_stat ? 'ویرایش آمار' : 'افزودن آمار جدید'; ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($edit_stat): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_stat['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>عنوان</label>
                    <input type="text" name="title" value="<?php echo $edit_stat['title'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>مقدار (عدد)</label>
                    <input type="number" name="value" value="<?php echo $edit_stat['value'] ?? 0; ?>" required>
                </div>
                <div class="form-group">
                    <label>آیکون (Font Awesome class)</label>
                    <input type="text" name="icon" value="<?php echo $edit_stat['icon'] ?? 'fa-star'; ?>" placeholder="fa-users">
                    <small>مثال: fa-users, fa-folder, fa-clock, fa-briefcase</small>
                </div>
                <div class="form-group">
                    <label>ترتیب نمایش</label>
                    <input type="number" name="sort_order" value="<?php echo $edit_stat['sort_order'] ?? 0; ?>">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> ذخیره
                </button>
                <?php if ($edit_stat): ?>
                    <a href="stats.php" class="btn btn-outline">انصراف</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="card-header">
            <h3>لیست آمار</h3>
        </div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>عنوان</th>
                        <th>مقدار</th>
                        <th>آیکون</th>
                        <th>ترتیب</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stats as $stat): ?>
                    <tr>
                        <td><?php echo $stat['id']; ?></td>
                        <td><?php echo sanitize($stat['title']); ?></td>
                        <td><?php echo number_format($stat['value']); ?></td>
                        <td><i class="fas <?php echo $stat['icon']; ?>"></i></td>
                        <td><?php echo $stat['sort_order']; ?></td>
                        <td>
                            <a href="stats.php?edit=<?php echo $stat['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                            <a href="stats.php?delete=<?php echo $stat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
