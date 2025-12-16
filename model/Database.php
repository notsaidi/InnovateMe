<?php
class Database
{
    private static $host = 'localhost';
    private static $dbName = 'innovateme';
    private static $user = 'root';
    private static $password = '';
    private static $pdo = null;

    private function __construct()
    {
    }

    public static function getPdo()
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    "mysql:host=" . self::$host . ";dbname=" . self::$dbName . ";charset=utf8",
                    self::$user,
                    self::$password,
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Pour voir les erreurs SQL
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_CLASS // Récupérer les données comme objets
                    ]
                );
            } catch (PDOException $e) {
                die('Erreur de connexion à la base de données : ' . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}