<?php

class Database {

    private static $host = 'localhost';
    private static $user = 'root';
    private static $password = '';
    private static $port = '3306';
    private static $dbname = 'aec';

    public static function connect() {

        try {
            $pdo = new PDO("mysql:host=" . self::$host . ";port=" . self::$port . ";dbname=" . self::$dbname . ";charset=utf8", self::$user, self::$password);

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            die("Conexion fallida: " . $e->getMessage());
        }
    }
}