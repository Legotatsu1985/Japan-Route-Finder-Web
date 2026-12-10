<?php
    require_once __DIR__ . '/login_check.php';
    require_once __DIR__ . '/../util/functions.php';
    $adminId = $_SESSION['adminId'];
    if (empty($adminId)) {
        echo 'Unable to fetch the Admin ID';
        exit;
    }
    $_SESSION['token'] = generateToken();
?>