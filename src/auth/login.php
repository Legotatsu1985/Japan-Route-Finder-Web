<?php
    require_once __DIR__ . '/../util/DBConnector.php';
    session_start();

    // セッションIDの再生成やリダイレクトはヘッダー送信前に行う必要があるため、
    // ログイン処理はHTMLを出力する前に実行する
    $alertMessage = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (empty($_POST['id']) || empty($_POST['password'])) {
            $alertMessage = 'IDとパスワードを入力してください。';
        } elseif (!empty($_SESSION['login'])) {
            $alertMessage = 'すでにログインしています。';
        } else {
            $username = $_POST['id'];
            $password = $_POST['password'];
            try {
                $host = getenv('DB_HOST');
                $dbName = getenv('DB_NAME');
                $dbUsername = getenv('DB_USER');
                $dbPassword = getenv('DB_PASSWORD');
                $dbConnector = new DBConnector($host, $dbName, $dbUsername, $dbPassword);
                $opt = [
                    PDO::ATTR_AUTOCOMMIT => false,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO\Mysql::ATTR_MULTI_STATEMENTS => false
                ];
                $pdo = $dbConnector->connect($opt);
                $sql = "SELECT id, password FROM users WHERE username = :username";
                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(":username", $username, PDO::PARAM_STR);
                $stmt->execute();
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($result && password_verify($password, $result['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['login'] = true;
                    $_SESSION['user_id'] = $result['id'];
                    $alertMessage = 'ログインに成功しました。';
                    header("Location: /index.php");
                    exit;
                } else {
                    $alertMessage = 'IDまたはパスワードが間違っています。';
                }
            } catch (PDOException $e) {
                $alertMessage = 'データベース接続エラーが発生しました。';
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="ja">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ログイン | Japan-Route-Finder-Web</title>
        <link rel="stylesheet" href="../css/style.css">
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
        <?php if ($alertMessage !== null): ?>
            <script>alert("<?= $alertMessage ?>");</script>
        <?php endif; ?>
    </body>
</html>