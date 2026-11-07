<?php

class Database
{
    public static function connect(): PDO
    {
        $configFile = __DIR__ . '/../config/database.php';

        if (!is_file($configFile)) {
            throw new RuntimeException('Mungon konfigurimi lokal i databazës.');
        }

        $config = require $configFile;
        $dsn = 'mysql:host=' . $config['host']
            . ';port=' . $config['port']
            . ';dbname=' . $config['name']
            . ';charset=utf8mb4';

        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}
