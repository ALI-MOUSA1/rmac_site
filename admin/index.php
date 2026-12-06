<?php
require_once 'config.php';

if (isLoggedIn()) {
    redirect('admin/dashboard.php');
} else {
    redirect('admin/login.php');
}
?>
