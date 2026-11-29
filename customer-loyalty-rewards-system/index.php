<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (is_logged_in()) redirect(is_admin() ? 'admin/dashboard.php' : 'customer/dashboard.php');
redirect('login.php');
