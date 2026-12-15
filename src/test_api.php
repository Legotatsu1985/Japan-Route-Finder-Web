<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>APIテスト</title>
</head>
<body>
    <form method="post" action="test_api.php">
        <label for="simbrief_id">Simbrief Pilot ID:</label>
        <input type="text" id="simbrief_id" name="simbrief_id">
        <button type="submit">Submit</button>
    </form>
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
        // var_dump($rowCount);
        // echo "<br>";
        echo "Frozen Row Count: " . $frozenRowCount . "<br>";
        // var_dump($frozenRowCount);
        // echo "<br>";

        $destination = '';
        $routeStrItem = [];
        if (isset($_POST['simbrief_id']) && !empty($_POST['simbrief_id'])) {
            $simbriefId = $_POST['simbrief_id'];
            $simbriefFetcher = new SimbriefPlanFetcher();
            $latestPlan = $simbriefFetcher->fetchLatestPlanById($simbriefId);
            $destination = $latestPlan['destination']['icao_code'];
            $route = $latestPlan['atc']['route'];
            if ($route) {
                /*
                * [正規表現]
                * N000F000
                * 文字列を$routeから削除する
                */
                $route = preg_replace('/\AN\d{4}F\d{3} /', '', $route);
            }
            echo "Route: " . $route . "<br>";
            echo "Destination: " . $destination . "<br>";

            // $routeを半角スペースで分割して、$routeStrItemに格納する
            $routeStrItem = explode(' ', $route);
        }

        $rangeBegin = 'A' . ($frozenRowCount + 1);
        $rangeEnd = 'C' . $rowCount;
        $range = $rangeBegin . ':' . $rangeEnd;
        echo "Range: " . $range . "<br>";
        $sheetData = $sheetFetcher->getSheetData($firstSheetTitle, $range);
        // var_dump($sheetData);

        if (isset($_POST['simbrief_id']) && !empty($_POST['simbrief_id'])) {
            // 目的地ICAOが含まれる行の範囲を特定し、検索開始インデックスと終了インデックスを決定する
            $rows = $sheetData['values'];
            $destinationRowStartIndex = -1;
            $destinationRowEndIndex = $rowCount;
            foreach ($rows as $row) {
                // $rowの最初の要素の文字数が4であるかつ全て大文字である場合
                if (isset($row[0]) && strlen($row[0]) === 4 && strtoupper($row[0]) === $row[0]) {
                    // echo $row[0] . "<br>";
                    $icao = trim($row[0]);
                    if ($icao === $destination) {
                        echo "Destination ICAO found in sheet: " . $icao . "<br>";
                        // Destination ICAOが見つかった行のインデックスを記録する
                        $destinationRowStartIndex = array_search($row, $rows);
                        break;
                    }
                }
            }

            // 検索終了インデックスを決定する
            if ($destinationRowStartIndex >= 0) {
                for ($i = $destinationRowStartIndex; $i < $destinationRowEndIndex; $i++) {
                    $currentRow = $rows[$i];
                    if (isset($currentRow[0]) && strlen($currentRow[0]) === 4 && strtoupper($currentRow[0]) === $currentRow[0]) {
                        $icao = trim($currentRow[0]);
                        if ($icao !== $destination) {
                            // 目的地ICAOとは異なるICAOが見つかった場合、検索終了インデックスを更新する
                            $destinationRowEndIndex = $i - 1;
                            break;
                        }
                    }
                }
            }
            echo "Destination Row Start Index: " . $destinationRowStartIndex . "<br>";
            echo "Destination Row End Index: " . $destinationRowEndIndex . "<br>";

            $foundRouteIndex = -1;
            for ($i = $destinationRowStartIndex; $i <= $destinationRowEndIndex; $i++) {
                $currentRow = $rows[$i];
                // var_dump($currentRow);
                // echo "<br>";
                foreach ($currentRow as $cell) {
                    // もしセル内の文字列が'...'で始まる場合
                    if (isset($cell) && preg_match('/\A…/', $cell)) {
                        $foundRoutePattern = preg_replace('/\A…/', '', $cell); // 先頭の'…'を取り除く
                        // var_dump($foundRoutePattern);
                        // echo "<br>";
                        $foundRouteStrItem = explode(' ', $foundRoutePattern); // スペースで分割して配列にする
                        // var_dump($foundRouteStrItem);
                        // echo "<br>";
                        $matchCount = 0;
                        for ($j = 0; $j < count($routeStrItem); $j++) {
                            for ($k = 0; $k < count($foundRouteStrItem); $k++) {
                                if ($routeStrItem[$j] === $foundRouteStrItem[$k]) {
                                    $matchCount++;
                                    if ($matchCount === count($foundRouteStrItem)) {
                                        // $foundRouteIndexに現在の行インデックスを記録する
                                        $foundRouteIndex = $i;
                                        break 4;
                                    }
                                    break;
                                }
                            }
                        }
                        // $foundRouteIndexが-1のままの場合、次のセルをチェックする
                        if ($foundRouteIndex !== -1) {
                            break 2;
                        }
                    }
                }
            }
            echo "Found Route Index: " . $foundRouteIndex . "<br>";
            $restrictedRowIndex = -1;
            if ($foundRouteIndex >= 0) {
                $restrictedRowIndex = $foundRouteIndex + 1;
            }
            echo "Restricted Waypoint: " . $rows[$restrictedRowIndex][1] . "<br>";
            echo "Restriction: " . $rows[$restrictedRowIndex][2] . "<br>";
        }
    ?>
</body>
</html>