<?php
    class DBConnector {
        private string $host;
        private int $port = 3306;
        private string $db;
        private string $user;
        private string $pass;
        private string $charset = 'utf8mb4';
        private string $url;
        private ?\PDO $pdo = null; // ? = Nullable type, \ = Global namespace

        public function __construct(string $host, string $db, string $user, string $pass = '', int $port = 3306) {
            $this->host = $host;
            $this->db = $db;
            $this->user = $user;
            $this->pass = $pass;
            $this->port = $port;
            $this->url = "mysql:host={$this->host};port={$this->port};dbname={$this->db};charset={$this->charset}";
        }

        public function connect(array $opt = []): \PDO {
            if ($this->pdo === null) {
                try {
                    $this->pdo = new \PDO($this->url, $this->user, $this->pass, $opt);
                } catch (\PDOException $e) {
                    throw $e;
                }
            }
            return $this->pdo;
        }
    }
?>