<?php

function db()
{
    try {
        $config = require __DIR__ . '/db.local.php';

        $pdo = new PDO(
            "mysql:host=127.0.0.1;port=3306;dbname=kari;charset=utf8mb4",
            "root",
            $config['password']
        );

        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        return $pdo;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        exit("Database connection failed. Please try again later.");
    }
}

function redirect($url)
{
    header("Location: " . $url);
    exit;
}

function e($value)
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}