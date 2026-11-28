<?php

require __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(url('admin/'));
}

csrf_check();
logout_admin();
redirect(url('admin/login.php'));
