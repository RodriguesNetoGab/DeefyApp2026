<?php

namespace iutnc\deefy\config;

use PDO;

class ConnectionFactory
{
    public static function getConnection(): PDO
    {
        $config = parse_ini_file(__DIR__ . '/config.ini');

        if ($config === false) {
            throw new \RuntimeException("Impossible de lire config.ini");
        }

        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['dbname'],
            $config['charset']
        );

        return new PDO(
            $dsn,
            $config['user'],
            $config['password'] ?? '',
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
    }
}