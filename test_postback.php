<?php
// Устанавливаем заголовок, чтобы браузер понимал, что это JSON
header('Content-Type: application/json');
// Разрешаем кросс-доменные запросы (полезно для тестов)
header('Access-Control-Allow-Origin: *');

// Получаем параметры из запроса
$subid = isset($_GET['subid']) ? $_GET['subid'] : 'not_provided';
$status = isset($_GET['status']) ? $_GET['status'] : 'not_provided';
$timestamp = date('Y-m-d H:i:s');

// Формируем строку для лога
$log_entry = "Timestamp: $timestamp | Status: $status | SubID: $subid\n";

// Записываем данные в лог-файл
// FILE_APPEND добавляет данные в конец файла, а не перезаписывает его
file_put_contents('postback_log.txt', $log_entry, FILE_APPEND);

// Отправляем успешный ответ в формате JSON
echo json_encode([
    'status' => 'success',
    'message' => 'Postback received for subid: ' . $subid
]);

// Завершаем выполнение скрипта
exit();
?>
