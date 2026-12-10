<?php
require __DIR__ . '/../config.php';
unset($_SESSION['customer_id'], $_SESSION['customer_name']);
flash('You have been logged out.', 'info');
redirect('customer/login.php');