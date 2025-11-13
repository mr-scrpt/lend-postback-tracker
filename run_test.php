<?php
// --- Конфигурация для теста ---

// Генерируем случайный subid для каждого теста
$subid_value = 'test_' . uniqid();
$fbclid_value = 'fbclid_test_12345';

// --- Конец конфигурации ---


// Читаем содержимое нашего шаблона
$template = file_get_contents('index.php');

// Заменяем плейсхолдеры на реальные значения
$template = str_replace('{subid}', $subid_value, $template);
$template = str_replace('{fbclid}', $fbclid_value, $template);

// Выводим готовый HTML в браузер
echo $template;
?>