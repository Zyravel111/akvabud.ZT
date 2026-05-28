<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Перевірка на бота (Honeypot)
    if (!empty($_POST['website'])) {
        die("Spam detected!"); 
    }

    // 2. Очищення даних від HTML-тегів та зайвих пробілів
    $name = trim(strip_tags($_POST['name']));
    $phone = trim(strip_tags($_POST['phone']));
    $message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';

    // 3. Валідація на порожні обов'язкові поля
    if (empty($name) || empty($phone)) {
        header("Location: index.php?error=empty_fields");
        exit();
    }

    // 4. Захист від SQL-ін'єкцій
    $name = mysqli_real_escape_string($conn, $name);
    $phone = mysqli_real_escape_string($conn, $phone);
    $message = mysqli_real_escape_string($conn, $message);

    // 5. Запис у базу даних
    $sql = "INSERT INTO requests (name, phone, message) VALUES ('$name', '$phone', '$message')";

    if (mysqli_query($conn, $sql)) {
        // Успішне завершення — повернення на головну
        header("Location: index.php?success=1");
        exit();
    } else {
        // Виведення помилки (тільки для етапу розробки)
        echo "Помилка бази даних: " . mysqli_error($conn);
    }
}
?>