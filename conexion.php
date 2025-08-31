<?php
declare(strict_types=1);

final class Conexion
{
    private const DB_HOST = 'localhost';
    private const DB_PORT = '5432';
    private const DB_NAME = 'producto';
    private const DB_USER = 'postgres';
    private const DB_PASS = 'base123';

    private static ?PDO $pdo = null;

    private function __construct() {}

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s;', self::DB_HOST, self::DB_PORT, self::DB_NAME);
            self::$pdo = new PDO($dsn, self::DB_USER, self::DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}