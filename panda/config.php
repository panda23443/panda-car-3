<?php
// Стандартні налаштування XAMPP: користувач root без пароля
function db(): PDO {
    return new PDO('mysql:host=localhost;dbname=panda_car;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);
}
