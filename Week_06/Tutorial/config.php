<?php
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307';
} else {
    $host = 'localhost';
}
$db = '<username>';
$user = '<username>';
$pass = 'your_password';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
