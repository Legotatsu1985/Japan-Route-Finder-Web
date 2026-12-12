<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APIテスト</title>
</head>
<body>
    <?php
        require_once __DIR__ . '/util/SpreadSheetFetcher.php';
        $fetcher = new SpreadSheetFetcher();
        $sheetInfo = $fetcher->getSheetInfo();
        var_dump($sheetInfo);
    ?>
</body>
</html>