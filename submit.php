<?php
// submit.php
// Встановлюємо код відповіді HTTP 200 (OK)
http_response_code(200);

// Перевіряємо, чи були дані передані
$name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : 'Невідоме ім\'я';
$group = isset($_POST['group']) ? htmlspecialchars($_POST['group']) : 'Невідома група';

// Повертаємо простий текст як відповідь
echo "Успішно отримано дані для: " . $name . " з групи " . $group;
?>