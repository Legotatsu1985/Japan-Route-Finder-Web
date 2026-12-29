<?php
    function generateToken(): string {
        return bin2hex(random_bytes(32));
    }
    function string2html(string $str): string {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
    function fetchAPI(string $url): mixed {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
            ],
        ]);

        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            throw new RuntimeException('cURL error: ' . $error);
        }

        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($status !== 200) return $status;

        return json_decode($response, true);
    }
?>