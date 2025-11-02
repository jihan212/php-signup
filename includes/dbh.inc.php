<?php

$host = 'localhost';
$dbname = 'firstphpdb';
$dbusername = 'root';
$dbpassword = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname";
    $pdo = new PDO($dsn, $dbusername, $dbpassword);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    die( 'Connection failed: ' . $e->getMessage());
}
