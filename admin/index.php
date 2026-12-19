<?php
require_once __DIR__ . '/../config.php';

if (isLoggedIn()) {
    redirect('admin/dashboard.php');
} else {
    redirect('admin/login.php');
}
?>
