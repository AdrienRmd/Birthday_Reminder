<?php
class DatabaseConnection
{
    private string $host;
    private int $port;
    private string $dbname;
    private string $user;
    private int $password;
    private $pdo;

    public function __construct()
    {
        $this->host = $_ENV['DB_HOST'];
        $this->port = $_ENV['DB_PORT'];
        $this->dbname = $_ENV['DB_NAME'];
        $this->user = $_ENV['DB_USER'];
        $this->password = $_ENV['DB_PASSWORD'];
        $this->connect();
    }

    private function connect(): void
    {
        try {
            $dsn = "pgsql:host={$this->host};port={$this->port};dbname={$this->dbname}";
            $this->pdo = new PDO($dsn, $this->user, $this->password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            error_log("Erreur de connexion : " . $e->getMessage()); // Log caché pour l'admin
            die("Erreur de connexion à la base de données.");       // Message générique pour l'utilisateur

        }
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
?>