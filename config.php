<?php
// config.php - Настройки базы данных и сессий
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Настройки подключения к БД
$db = new mysqli('localhost', 'root', '', 'brand_shop');

// Проверка соединения
if ($db->connect_error) {
    die("Connection failed: " . $db->connect_error);
}

$db->set_charset('utf8mb4');

// Запуск сессии
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


?>