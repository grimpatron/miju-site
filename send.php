<?php
// Разрешаем только POST-запросы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

// Заголовки для ответа
header('Content-Type: text/plain; charset=UTF-8');

// Получаем и очищаем данные
$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';

// Проверка обязательных полей
if ($name === '' || $phone === '') {
    http_response_code(400);
    exit('Заполните имя и телефон');
}

// Защита от инъекций в заголовки (убираем переносы строк)
$name  = str_replace(["\r", "\n"], ' ', $name);
$phone = str_replace(["\r", "\n"], ' ', $phone);

// Настройки письма
$to      = 'hellhammer220bpm@gmail.com'; // ваш email для приёма заявок
$subject = 'Заявка с сайта MIJU Logistics';

// Тело письма
$body = "Новая заявка с сайта:\n\n";
$body .= "Имя: {$name}\n";
$body .= "Телефон: {$phone}\n";
$body .= "Комментарий: {$comment}\n";
$body .= "\n---\n";
$body .= "Отправлено: " . date('Y-m-d H:i:s') . "\n";
$body .= "IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'неизвестен') . "\n";

// Заголовки — обязательно From, иначе многие серверы отклонят письмо
$headers  = "From: MIJU Logistics <no-reply@mijulogistics.com>\r\n";
$headers .= "Reply-To: no-reply@mijulogistics.com\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Отправка
$mailSent = mail($to, $subject, $body, $headers);

if ($mailSent) {
    echo 'success';
} else {
    http_response_code(500);
    echo 'error';
}