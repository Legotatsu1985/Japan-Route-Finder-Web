<?php
    /*
    $sheetId = getenv('SHEET_ID');
    $apiKey = getenv('GOOGLE_SHEETS_API_KEY');
    if (!$sheetId || !$apiKey) die('Missing required environment variables: SHEET_ID or GOOGLE_SHEETS_API_KEY');

    $serviceEndpointURL = 'https://sheets.googleapis.com';
    $sheetInfoGET = $serviceEndpointURL . '/v4/spreadsheets/' . $sheetId . '?key=' . $apiKey;
     */
    class SpreadSheetFetcher {
        private string $serviceEndpointURL = 'https://sheets.googleapis.com';
        private string $sheetId;
        private string $apiKey;

        public function __construct() {
            $this->sheetId = getenv('SHEET_ID');
            $this->apiKey = getenv('GOOGLE_SHEETS_API_KEY');
            if (!$this->sheetId || !$this->apiKey) throw new RuntimeException('Missing required environment variables: SHEET_ID or GOOGLE_SHEETS_API_KEY');
        }

        private function fetch(string $url): mixed {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 5,
                CURLOPT_HTTPHEADER => [
                    'Accept: application/json',
                ],
            ]);

            $response = curl_exec($ch);

            if ($response === false) {
                $error = curl_error($ch);
                curl_close($ch);
                throw new RuntimeException('cURL error: ' . $error);
            }

            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($status !== 200) return $status;

            return json_decode($response, true);
        }

        public function getSheetInfo(): mixed {
            $url = $this->serviceEndpointURL . '/v4/spreadsheets/' . $this->sheetId . '?key=' . $this->apiKey;
            return $this->fetch($url);
        }
    }
?>