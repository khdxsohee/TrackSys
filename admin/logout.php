<?php
require __DIR__ . '/../config.php';
unset($_SESSION['admin_id'], $_SESSION['admin_name']);
flash('Admin logged out.', 'info');
redirect('admin/login.php');