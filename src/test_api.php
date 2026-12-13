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
        require_once __DIR__ . '/util/SimbriefPlanFetcher.php';
        $sheetFetcher = new SpreadSheetFetcher();
        $sheetInfo = $sheetFetcher->getSheetInfo();
        $sheets = $sheetInfo['sheets'];
        $firstSheet = $sheets[0];
        $sheetProperties = $firstSheet['properties'];
        $firstSheetTitle = $sheetProperties['title'];
        echo "Sheet Title:" . $firstSheetTitle . "<br>"; // 最初のシートのタイトルを表示 "AIRAC 2XXX"

        $gridProperties = $sheetProperties['gridProperties'];
        $rowCount = $gridProperties['rowCount'];
        $frozenRowCount = $gridProperties['frozenRowCount'];
        echo "Row Count: " . $rowCount . "<br>";
        var_dump($rowCount);
        echo "<br>";
        echo "Frozen Row Count: " . $frozenRowCount . "<br>";
        var_dump($frozenRowCount);
        echo "<br>";

        $simbriefFetcher = new SimbriefPlanFetcher();
        $latestPlan = $simbriefFetcher->fetchLatestPlanById(633326);
        $destination = $latestPlan['destination']['icao_code'];
        $route = $latestPlan['atc']['route'];
        echo "Route: " . $route . "<br>";
        echo "Destination: " . $destination . "<br>";

        $rangeBegin = 'A' . ($frozenRowCount + 1);
        $rangeEnd = 'C' . $rowCount;
        $range = $rangeBegin . ':' . $rangeEnd;
        echo "Range: " . $range . "<br>";
        $sheetData = $sheetFetcher->getSheetData($firstSheetTitle, $range);
        // var_dump($sheetData);
        $rows = $sheetData['values'];
        foreach ($rows as $row) {
            // $rowの最初の要素の文字数が4であるかつ全て大文字である場合
            if (isset($row[0]) && strlen($row[0]) === 4 && strtoupper($row[0]) === $row[0]) {
                // echo $row[0] . "<br>";
            }
        }
    ?>
</body>
</html>