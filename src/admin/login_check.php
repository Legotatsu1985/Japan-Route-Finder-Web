<?php
    // セッションが開始されていない場合はセッションを開始する
    if (!isset($_SESSION)) session_start();

    // 'login' というセッション変数が空の場合はログインページへリダイレクトする
    if (empty($_SESSION['login'])) {
        header('Location: login_admin.php');
        exit;
    }
    echo "<!-- ログイン中 -->";
?>