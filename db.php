<?php
// db.php
$host = '127.0.0.1';
$db   = 'city_events';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=$charset", $user, $pass, $options);
} catch (PDOException $e) {
    http_response_code(500);
    echo 'فشل الاتصال بقاعدة البيانات. تأكد من إعدادات db.php.';
    exit;
}
