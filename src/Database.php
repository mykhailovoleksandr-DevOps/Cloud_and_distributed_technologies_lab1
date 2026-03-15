<?php

class Database
{
    private static $db;

    public static function connect()
    {
        if (self::$db) {
            return self::$db;
        }

        $host = getenv('DB_HOST');
        $db = getenv('DB_NAME');
        $user = getenv('DB_USER');
        $pass = getenv('DB_PASS');

        self::$db = new PDO(
            "mysql:host=$host;dbname=$db",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        self::initTables();

        return self::$db;
    }

    private static function initTables()
    {
        $sql = "

        CREATE TABLE IF NOT EXISTS authors(
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255)
        );

        CREATE TABLE IF NOT EXISTS publishers(
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255)
        );

        CREATE TABLE IF NOT EXISTS books(
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255),
            author_id INT,
            publisher_id INT,
            FOREIGN KEY (author_id) REFERENCES authors(id),
            FOREIGN KEY (publisher_id) REFERENCES publishers(id)
        );

        ";

        self::$db->exec($sql);
    }
}