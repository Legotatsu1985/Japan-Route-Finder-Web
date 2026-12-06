<?php
    function generateToken(): string {
        return bin2hex(random_bytes(32));
    }
    function string2html(string $str): string {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
?>