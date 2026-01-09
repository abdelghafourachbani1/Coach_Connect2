<?php
class Database {
    private static $instance = null;
    private $pdo;

    private function __construct($dsn, $username, $password)
    {
        try {
            $this->pdo = new PDO($dsn, $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // } catch (PDOException $e) {
        } catch (PDOException $e) {
            die("PDO ERROR: " . $e->getMessage());
        }            // throw new Exception("Database connection failed.");
        // }
    }

    public static function getInstance($dsn = null, $username = null, $password = null)
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=127.0.0.1;dbname=sport_ticket';
            $username = $username ?? 'l9irch';
            $password = $password ?? 'l9irch1234';
            self::$instance = new Database($dsn, $username, $password);
        }
        return self::$instance;
    }

    public function getConnection()
    {
        return $this->pdo;
    }
}
