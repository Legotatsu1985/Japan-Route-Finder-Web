<?php
    require_once __DIR__ . '/../util/functions.php';
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>管理者ログイン | Japan-Route-Finder-Web</title>
    </head>
    <body>
        <form action="login_admin.php" method="post">
            <p>
                <label for="id">ID: </label>
                <input type="text" name="id">
            </p>
            <p>
                <label for="password">パスワード: </label>
                <input type="password" name="password">
            </p>
            <input type="submit" value="ログイン">
        </form>
        <a href="../index.php">トップページへ戻る</a>
        <?php
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
            if ((empty($_POST['id'])) || (empty($_POST['password']))) {
                echo '<p class="error_msg">IDとパスワードを入力してください。</p>';
                exit;
            }
            if (!empty($_SESSION['login'])) {
                echo '<p class="error_msg">すでにログインしています。</p>';
                exit;
            }
            try {
                // データベースに接続する

            } catch (Exception $e) {
                echo '<p class="error_msg">データベースへの接続に失敗しました。</p>';
                exit;
            }
        ?>
        
    </body>
</html>