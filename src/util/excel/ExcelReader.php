<?php
    require_once __DIR__ . '/../../../vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\IOFactory;
    use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

    class ExcelReader {
        private string $filePath;
        private Worksheet $sheet;

        public function __construct(string $filePath) {
            // ファイルが存在するか
            if (!file_exists($filePath)) throw new \RuntimeException("File does not exist: " . $filePath);
            
            // ファイルの拡張子がxlsxであるか（xlsはサポートしない）
            $extension = pathinfo($filePath, PATHINFO_EXTENSION);
            if (strtolower($extension) !== 'xlsx') throw new \RuntimeException("File is not an xlsx file: " . $filePath);

            // ファイルが読み取り可能であるか
            if (!is_readable($filePath)) throw new \RuntimeException("File is not readable: " . $filePath);
            
            $this->filePath = $filePath;
        }

        public function loadSheetByName(string $sheetName): void {
            $reader = IOFactory::createReaderForFile($this->filePath);
            $reader->setLoadSheetsOnly([$sheetName]);
            $spreadsheet = $reader->load($this->filePath);
            $sheet = $spreadsheet->getSheetByName($sheetName);
            if ($sheet === null) throw new \RuntimeException("Sheet does not exist: " . $sheetName);
            $this->sheet = $sheet;
        }

        public function loadSheetByIndex(int $sheetIndex): void {
            $reader = IOFactory::createReaderForFile($this->filePath);
            $reader->setLoadSheetsOnly([$sheetIndex]);
            $spreadsheet = $reader->load($this->filePath);
            $sheet = $spreadsheet->getSheet($sheetIndex);
            if ($sheet === null) throw new \RuntimeException("Sheet does not exist at index: " . $sheetIndex);
            $this->sheet = $sheet;
        }

        public function getSheet(): Worksheet {return $this->sheet;}
    }
?>