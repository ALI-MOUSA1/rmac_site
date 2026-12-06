<?php
require_once '../config.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

// حذف عضو تیم
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT image FROM team WHERE id = ?");
    $stmt->execute([$id]);
    $member = $stmt->fetch();
    if ($member && $member['image'] && file_exists('../uploads/' . $member['image'])) {
        unlink('../uploads/' . $member['image']);
    }
    $pdo->prepare("DELETE FROM team WHERE id = ?")->execute([$id]);
    redirect('team.php?msg=deleted');
}

// ویرایش یا افزودن
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = sanitize($_POST['name']);
    $position = sanitize($_POST['position']);
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = 'team_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
    }
    
    if ($id > 0) {
        if ($image_name) {
            $stmt = $pdo->prepare("SELECT image FROM team WHERE id = ?");
            $stmt->execute([$id]);
            $old = $stmt->fetch();
            if ($old && $old['image'] && file_exists('../uploads/' . $old['image'])) {
                unlink('../uploads/' . $old['image']);
            }
            $stmt = $pdo->prepare("UPDATE team SET name=?, position=?, image=?, sort_order=?, is_active=? WHERE id=?");
            $stmt->execute([$name, $position, $image_name, $sort_order, $is_active, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE team SET name=?, position=?, sort_order=?, is_active=? WHERE id=?");
            $stmt->execute([$name, $position, $sort_order, $is_active, $id]);
        }
    } else {
        $stmt = $pdo->prepare("INSERT INTO team (name, position, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $position, $image_name, $sort_order, $is_active]);
    }
    redirect('team.php?msg=saved');
}

$team = $pdo->query("SELECT * FROM team ORDER BY sort_order ASC")->fetchAll();
$edit_member = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM team WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_member = $stmt->fetch();
}

$page_title = 'مدیریت تیم';
include 'includes/admin_header.php';
?>

<div class="page-header">
    <h1><i class="fas fa-users"></i> مدیریت تیم</h1>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php 
        if ($_GET['msg'] == 'saved') echo 'عملیات با موفقیت انجام شد';
        elseif ($_GET['msg'] == 'deleted') echo 'عضو تیم حذف شد';
        ?>
    </div>
<?php endif; ?>

<div class="admin-grid">
    <div class="admin-card">
        <div class="card-header">
            <h3><?php echo $edit_member ? 'ویرایش عضو تیم' : 'افزودن عضو جدید'; ?></h3>
        </div>
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data">
                <?php if ($edit_member): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_member['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>نام</label>
                    <input type="text" name="name" value="<?php echo $edit_member['name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>سمت</label>
                    <input type="text" name="position" value="<?php echo $edit_member['position'] ?? ''; ?>">
                </div>
                <div class="form-group">
                    <label>تصویر</label>
                    <input type="file" name="image" accept="image/*">
                    <?php if ($edit_member && $edit_member['image']): ?>
                        <div class="current-image">
                            <img src="../uploads/<?php echo $edit_member['image']; ?>" alt="" style="max-width:80px; margin-top:10px; border-radius:50%;">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label>ترتیب نمایش</label>
                    <input type="number" name="sort_order" value="<?php echo $edit_member['sort_order'] ?? 0; ?>">
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" <?php echo ($edit_member['is_active'] ?? 1) ? 'checked' : ''; ?>>
                        فعال
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> ذخیره
                </button>
                <?php if ($edit_member): ?>
                    <a href="team.php" class="btn btn-outline">انصراف</a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="admin-card">
        <div class="card-header">
            <h3>لیست اعضای تیم</h3>
        </div>
        <div class="card-body">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>تصویر</th>
                        <th>نام</th>
                        <th>سمت</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($team as $member): ?>
                    <tr>
                        <td><?php echo $member['id']; ?></td>
                        <td>
                            <?php if ($member['image']): ?>
                                <img src="../uploads/<?php echo $member['image']; ?>" alt="" style="width:40px; height:40px; object-fit:cover; border-radius:50%;">
                            <?php else: ?>
                                <i class="fas fa-user" style="color:#ccc;"></i>
                            <?php endif; ?>
                        </td>
                        <td><?php echo sanitize($member['name']); ?></td>
                        <td><?php echo sanitize($member['position']); ?></td>
                        <td>
                            <?php if ($member['is_active']): ?>
                                <span class="badge badge-success">فعال</span>
                            <?php else: ?>
                                <span class="badge badge-danger">غیرفعال</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="team.php?edit=<?php echo $member['id']; ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i></a>
                            <a href="team.php?delete=<?php echo $member['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('آیا مطمئن هستید؟')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
