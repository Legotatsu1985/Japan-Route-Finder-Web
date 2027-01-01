<?php
    require_once __DIR__ . '/auth/login_state.php';
    require_once __DIR__ . '/util/functions.php';
    $user = $_SESSION['user_id'];
    if (empty($user)) {
        echo '<p class="error_msg">ログインしてください。</p>';
        exit;
    }
    $_SESSION['token'] = generateToken();
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Japan-Route-Finder-Web</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <h1>Japan-Route-Finder-Web</h1>
            <p><a href="auth/logout.php">ログアウト</a></p>
        </header>
        <main>
            <form action="search.php" method="get">

            </form>
            <div id="result"></div>
        </main>
    </body>
    <footer>
        <small>&copy; Legotatsu1985</small>
    </footer>
</html>