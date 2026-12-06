<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// حذف خدمت
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    redirect('services.php?msg=deleted');
}

// ویرایش یا افزودن
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $icon = sanitize($_POST['icon']);
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE services SET title=?, description=?, icon=?, sort_order=?, is_active=? WHERE id=?");
        $stmt->execute([$title, $description, $icon, $sort_order, $is_active, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO services (title, description, icon, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $icon, $sort_order, $is_active]);
    }
    redirect('services.php?msg=saved');
}

$services = $pdo->query("SELECT * FROM services ORDER BY sort_order ASC")->fetchAll();
$edit_service = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_service = $stmt->fetch();
}

$page_title = 'مدیریت خدمات';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-cogs"></i> مدیریت خدمات</h1>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php 
        if ($_GET['msg'] == 'saved') echo 'عملیات با موفقیت انجام شد';
        elseif ($_GET['msg'] == 'deleted') echo 'خدمت مورد نظر حذف شد';
        ?>
    </div>
<?php endif; ?>

<div class="admin-grid">
    <div class="admin-card">
        <div class="card-header">
            <h3><?php echo $edit_service ? 'ویرایش خدمت' : 'افزودن خدمت جدید'; ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" action="">
                <?php if ($edit_service): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_service['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>عنوان</label>
                    <input type="text" name="title" value="<?php echo $edit_service['title'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>توضیحات</label>
                    <textarea name="description" rows="4"><?php echo $edit_service['description'] ?? ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label>آیکون (Font Awesome class)</label>
                    <input type="text" name="icon" value="<?php echo $edit_service['icon'] ?? 'fa-cogs'; ?>" placeholder="fa-cogs">
                    <small>مثال: fa-globe, fa-mobile, fa-cogs</small>
                </div>
                <div class="form-group">
                    <label>ترتیب نمایش</label>
                    <input type="number" name="sort_order" value="<?php echo $edit_service['sort_order'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo ($edit_service['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        فعال
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> ذخیره
                </button>
                <?php if ($edit_service): ?>
                    <a href="services.php" class="btn btn-outline">انصراف</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="card-header">
            <h3>لیست خدمات</h3>
        </div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>عنوان</th>
                        <th>آیکون</th>
                        <th>ترتیب</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?php echo $service['id']; ?></td>
                        <td><?php echo sanitize($service['title']); ?></td>
                        <td><i class="fas <?php echo $service['icon']; ?>"></i></td>
                        <td><?php echo $service['sort_order']; ?></td>
                        <td>
                            <?php if ($service['is_active']): ?>
                                <span class="badge badge-success">فعال</span>
                            <?php else: ?>
                                <span class="badge badge-danger">غیرفعال</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="services.php?edit=<?php echo $service['id']; ?>" class="btn btn-sm btn-primary" title="ویرایش"><i class="fas fa-edit"></i></a>
                            <a href="services.php?delete=<?php echo $service['id']; ?>" class="btn btn-sm btn-danger" title="حذف" onclick="return confirm('آیا مطمئن هستید؟')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
