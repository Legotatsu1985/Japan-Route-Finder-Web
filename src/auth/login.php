<?php
    require_once __DIR__ . '/../util/functions.php';
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ログイン | Japan-Route-Finder-Web</title>
    </head>
    <body>
        <header>
            <h1>Japan-Route-Finder-Web</h1>
        </header>
        <form action="login.php" method="post">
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
        <?php
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') exit;
            if ((empty($_POST['id']) || empty($_POST['password']))) {
                echo '<p class="error_msg">IDとパスワードを入力してください。</p>';
                exit;
            }
            if (!empty($_SESSION['login'])) {
                echo '<p class="error_msg">すでにログインしています。</p>';
                exit;
            }
            // ここでログイン処理を行う
        ?>
    </body>
</html>