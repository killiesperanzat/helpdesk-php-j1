<?php

namespace App\Database;

use PDO;
use PDOException;
use RuntimeException;

class Database
{
    private static ?PDO $connection = null;

    public static function getConnection(): PDO
    {
        if (self::$connection === null) {

            try {

                self::$connection = new PDO(
                    'mysql:host=localhost;dbname=helpdesk;charset=utf8mb4',
                    'root',
                    '',
                    [
                        PDO::ATTR_ERRMODE =>
                            PDO::ERRMODE_EXCEPTION,

                        PDO::ATTR_DEFAULT_FETCH_MODE =>
                            PDO::FETCH_ASSOC,

                        PDO::ATTR_EMULATE_PREPARES =>
                            false
                    ]
                );

            } catch (PDOException $exception) {

                error_log(
                    $exception->getMessage()
                );

                throw new RuntimeException(
                    'Connexion à la base impossible.'
                );
            }
        }

        return self::$connection;
    }
}