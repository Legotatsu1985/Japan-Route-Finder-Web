<?php
    require_once __DIR__ . '/ExcelReader.php';

    class RouteDataReader {
        private ExcelReader $excelReader;

        public function __construct(string $filePath) {
            $this->excelReader = new ExcelReader($filePath);
        }
    }
?>