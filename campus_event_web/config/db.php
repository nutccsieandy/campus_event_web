<?php
// config/db.php
$host = '127.0.0.1';
$dbname = 'campus_event_web';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('資料庫連線失敗，請確認 config/db.php 設定與資料庫是否已建立。錯誤：' . htmlspecialchars($e->getMessage()));
}
