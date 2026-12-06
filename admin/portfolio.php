<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// حذف نمونه کار
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // حذف تصویر
    $stmt = $pdo->prepare("SELECT image FROM portfolio WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if ($item && $item['image'] && file_exists('../uploads/' . $item['image'])) {
        unlink('../uploads/' . $item['image']);
    }
    $pdo->prepare("DELETE FROM portfolio WHERE id = ?")->execute([$id]);
    redirect('portfolio.php?msg=deleted');
}

// ویرایش یا افزودن
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $title = sanitize($_POST['title']);
    $category = sanitize($_POST['category']);
    $description = sanitize($_POST['description']);
    $link = sanitize($_POST['link']);
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = 'portfolio_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    }
    
    if ($id > 0) {
        if ($image_name) {
            // حذف تصویر قبلی
            $stmt = $pdo->prepare("SELECT image FROM portfolio WHERE id = ?");
            $stmt->execute([$id]);
            $old = $stmt->fetch();
            if ($old && $old['image'] && file_exists('../uploads/' . $old['image'])) {
                unlink('../uploads/' . $old['image']);
            }
            $stmt = $pdo->prepare("UPDATE portfolio SET title=?, category=?, description=?, image=?, link=?, sort_order=?, is_active=? WHERE id=?");
            $stmt->execute([$title, $category, $description, $image_name, $link, $sort_order, $is_active, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE portfolio SET title=?, category=?, description=?, link=?, sort_order=?, is_active=? WHERE id=?");
            $stmt->execute([$title, $category, $description, $link, $sort_order, $is_active, $id]);
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO portfolio (title, category, description, image, link, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category, $description, $image_name, $link, $sort_order, $is_active]);
    }
    redirect('portfolio.php?msg=saved');
}

$portfolio = $pdo->query("SELECT * FROM portfolio ORDER BY sort_order ASC")->fetchAll();
$edit_item = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM portfolio WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_item = $stmt->fetch();
}

$page_title = 'مدیریت نمونه کارها';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-briefcase"></i> مدیریت نمونه کارها</h1>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php 
        if ($_GET['msg'] == 'saved') echo 'عملیات با موفقیت انجام شد';
        elseif ($_GET['msg'] == 'deleted') echo 'نمونه کار حذف شد';
        ?>
    </div>
<?php endif; ?>

<div class="admin-grid">
    <div class="admin-card">
        <div class="card-header">
            <h3><?php echo $edit_item ? 'ویرایش نمونه کار' : 'افزودن نمونه کار جدید'; ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($edit_item): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>عنوان</label>
                    <input type="text" name="title" value="<?php echo $edit_item['title'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>دسته‌بندی</label>
                    <select name="category">
                        <option value="web" <?php echo ($edit_item['category'] ?? '') == 'web' ? 'selected' : ''; ?>>وب</option>
                        <option value="app" <?php echo ($edit_item['category'] ?? '') == 'app' ? 'selected' : ''; ?>>اپلیکیشن</option>
                        <option value="device" <?php echo ($edit_item['category'] ?? '') == 'device' ? 'selected' : ''; ?>>دستگاه</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>توضیحات</label>
                    <textarea name="description" rows="3"><?php echo $edit_item['description'] ?? ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label>لینک</label>
                    <input type="url" name="link" value="<?php echo $edit_item['link'] ?? ''; ?>" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label>تصویر</label>
                    <input type="file" name="image" accept="image/*">
                    <?php if ($edit_item && $edit_item['image']): ?>
                        <div class="current-image">
                            <img src="../uploads/<?php echo $edit_item['image']; ?>" alt="" style="max-width:100px; margin-top:10px; border-radius:8px;">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>ترتیب نمایش</label>
                    <input type="number" name="sort_order" value="<?php echo $edit_item['sort_order'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo ($edit_item['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        فعال
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> ذخیره
                </button>
                <?php if ($edit_item): ?>
                    <a href="portfolio.php" class="btn btn-outline">انصراف</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="card-header">
            <h3>لیست نمونه کارها</h3>
        </div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>تصویر</th>
                        <th>عنوان</th>
                        <th>دسته</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($portfolio as $item): ?>
                    <tr>
                        <td><?php echo $item['id']; ?></td>
                        <td>
                            <?php if ($item['image']): ?>
                                <img src="../uploads/<?php echo $item['image']; ?>" alt="" style="width:50px; height:50px; object-fit:cover; border-radius:5px;">
                            <?php else: ?>
                                <i class="fas fa-image" style="color:#ccc;"></i>
                            <?php endif; ?>
                        </td>
                        <td><?php echo sanitize($item['title']); ?></td>
                        <td>
                            <?php 
                            $cats = ['web' => 'وب', 'app' => 'اپلیکیشن', 'device' => 'دستگاه'];
                            echo $cats[$item['category']] ?? $item['category'];
                            ?>
                        </td>
                        <td>
                            <?php if ($item['is_active']): ?>
                                <span class="badge badge-success">فعال</span>
                            <?php else: ?>
                                <span class="badge badge-danger">غیرفعال</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="portfolio.php?edit=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                            <a href="portfolio.php?delete=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
