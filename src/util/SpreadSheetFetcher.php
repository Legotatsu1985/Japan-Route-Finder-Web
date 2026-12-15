<?php
    require_once __DIR__ . '/functions.php';
    class SpreadSheetFetcher {
        private string $serviceEndpointURL = 'https://sheets.googleapis.com';
        private string $sheetId;
        private string $apiKey;

        public function __construct() {
            $this->sheetId = getenv('SHEET_ID');
            $this->apiKey = getenv('GOOGLE_SHEETS_API_KEY');
            if (!$this->sheetId || !$this->apiKey) throw new RuntimeException('Missing required environment variables: SHEET_ID or GOOGLE_SHEETS_API_KEY');
        }

        public function getSheetInfo(): mixed {
            $url = $this->serviceEndpointURL . '/v4/spreadsheets/' . $this->sheetId . '?key=' . $this->apiKey;
            return fetchAPI($url);
        }

        public function getSheetData(string $sheetName, string $range): mixed {
            $url = $this->serviceEndpointURL . '/v4/spreadsheets/' . $this->sheetId . '/values/' . urlencode($sheetName . '!' . $range) . '?key=' . $this->apiKey;
            return fetchAPI($url);
        }
    }
?>