<?php
namespace includes\DataBase;
use PDO;
use PDOException;
class Database
{
    private static $instance = null;
    private $database;

    private function __construct($config)
    {
        try {
            $dsn = "mysql:host={$config['servername']};dbname={$config['dbname']}";
            $this->database = new PDO($dsn, $config['username'], $config['password']);
            $this->database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
        }
    }

    public static function getDatabase(): PDO
    {
        if (self::$instance === null) {
            $config = require __DIR__ . '/../Config/config.php';
            self::$instance = new Database($config);
        }
        return self::$instance->database;
    }

    public function __destruct()
    {
        $this->database = null;
    }
}