<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/config.php';

function reply(int $code, string $message): void {
    http_response_code($code);
    echo json_encode(['ok' => $code === 200, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
function field(string $key): string {
    $v = $_POST[$key] ?? '';
    return is_string($v) ? trim($v) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, 'Дозволено лише POST.');

$name  = field('name');
$phone = field('phone');
$car   = field('car');
$email = field('email');

if ($name === '' || $phone === '' || $car === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    reply(422, 'Заповніть усі поля та вкажіть коректний e-mail.');
}
if (mb_strlen($name) > 100 || mb_strlen($phone) > 30 || mb_strlen($car) > 100 || mb_strlen($email) > 150) {
    reply(422, 'Занадто довге значення в одному з полів.');
}

try {
    $stmt = db()->prepare('INSERT INTO test_drives (full_name, phone, car, email) VALUES (?, ?, ?, ?)');
    $stmt->execute([$name, $phone, $car, $email]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    reply(500, 'Помилка бази даних. Спробуйте пізніше.');
}
reply(200, 'Дякуємо! Ми зв’яжемося з вами для підтвердження тест-драйву.');
