<?php
    require_once __DIR__ . '/functions.php';
    class SimbriefPlanFetcher {
        private string $serviceEndpointURL = 'https://www.simbrief.com/api/xml.fetcher.php';

        public function __construct() {}

        public function fetchLatestPlanById(int $userId): mixed {
            $url = $this->serviceEndpointURL . '?userid=' . $userId . '&json=1';
            return fetchAPI($url);
        }

        public function fetchLatestPlanByUsername(string $username): mixed {
            $url = $this->serviceEndpointURL . '?username=' . urlencode($username) . '&json=1';
            return fetchAPI($url);
        }
    }
?>