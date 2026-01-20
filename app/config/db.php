<?php
class DB {
    public static function connect() {
        try {
            $pdo = new PDO(
                "mysql:host=localhost;dbname=lab10_sales;charset=utf8mb4",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
            return $pdo;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            die("Database connection error.");
        }
    }
}
