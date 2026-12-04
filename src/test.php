<?php
    $host = getenv('DB_HOST');
    $db = getenv('DB_NAME');
    $user = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        echo 'MySQLへの接続に成功しました。';
        echo 'MySQLバージョン' . $pdo->query('SELECT VERSION()')->fetchColumn();
    } catch (PDOException $e) {
        echo 'MySQLへの接続に失敗しました。' . $e->getMessage();
    }

    phpinfo();
?>