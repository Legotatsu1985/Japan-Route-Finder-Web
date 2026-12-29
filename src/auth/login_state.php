<?php
    if (!isset($_SESSION)) session_start();

    if (empty($_SESSION['login'])) {
        header('Location: /auth/login.php');
        exit;
    }
    echo "<!-- ログイン中 -->";
?>