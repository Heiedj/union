<?php
include "db.php";

// Проверяем соединение с базой данных
if ($mysql->connect_error) {
    die("Ошибка подключения: " . $mysql->connect_error);
}

// Получаем данные из формы
$name = isset($_POST['nameProduct']) ? trim($_POST['nameProduct']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$price = isset($_POST['price']) ? (int)$_POST['price'] : 0;
$category = isset($_POST['category']) ? (int)$_POST['category'] : 0;
$color = isset($_POST['color']) ? array_map('intval', $_POST['color']) : [];
$memory = isset($_POST['memory']) ? array_map('intval', (array)$_POST['memory']) : [];
$count = isset($_POST['count']) ? (int)$_POST['count'] : 0;
$images = isset($_FILES['images']) ? $_FILES['images'] : [];
// Проверяем корректность входных данных
$errors = [];
if (empty($name)) {
    $errors[] = "Название товара не может быть пустым.";
}
if (empty($description)) {
    $errors[] = "Описание товара не может быть пустым.";
}
if ($price <= 0) {
    $errors[] = "Цена товара должна быть больше 0.";
}
if ($category <= 0) {
    $errors[] = "Категория товара должна быть указана.";
}
if (empty($color)) {
    $errors[] = "Необходимо выбрать как минимум один цвет.";
}
if (empty($memory)) {
    $errors[] = "Необходимо выбрать как минимум один объем памяти.";
}
if ($count <= 0) {
    $errors[] = "Количество товара должно быть больше 0.";
}

if (!empty($errors)) {
    $error_message = "Ошибка: некорректные входные данные:\n\n" . implode("\n", $errors);
    die($error_message);
}

// Проверяем корректность входных данных
if (empty($name) || empty($description) || $price <= 0 || $category <= 0 || empty($color) || empty($memory) || $count <= 0) {
    die("Ошибка: некорректные входные данные.");
}

// Сохраняем информацию о товаре в базе данных
$sql = "INSERT INTO `product` (`name_product`, `price_product`, `count_product`, `category_product`, `description`) VALUES (?, ?, ?, ?, ?)";
$stmt = $mysql->prepare($sql);
$stmt->bind_param("siiis", $name, $price, $count, $category, $description);

if ($stmt->execute()) {
    $product_id = $stmt->insert_id;

    // Вставка цветов
    if (!empty($color)) {
        $sql_color = "INSERT INTO `product_color` (`id_product`, `id_color`) VALUES (?, ?)";
        $stmt_color = $mysql->prepare($sql_color);
        foreach ($color as $color_id) {
            $stmt_color->bind_param("ii", $product_id, $color_id);
            $stmt_color->execute();
        }
        $stmt_color->close();
    }

    // Вставка памяти
    if (!empty($memory)) {
        $sql_memory = "INSERT INTO `product_memory` (`id_product`, `id_memory`) VALUES (?, ?)";
        $stmt_memory = $mysql->prepare($sql_memory);
        foreach ($memory as $memory_id) {
            $stmt_memory->bind_param("ii", $product_id, $memory_id);
            $stmt_memory->execute();
        }
        $stmt_memory->close();
    }

    // Обработка загрузки изображений
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_file_size = 2 * 1024 * 1024; // 2 MB

    if (!empty($images['name'][0]) && $images['error'][0] === UPLOAD_ERR_OK) {
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/img/catalog/";
        if (!is_dir($target_dir) || !is_writable($target_dir)) {
            die("Ошибка: папка /img/catalog/ не существует или нет доступа к ней.");
        }

        foreach ($images['name'] as $key => $image) {
            if ($images['error'][$key] === UPLOAD_ERR_OK) {
                $file_type = $images['type'][$key];
                if (!in_array($file_type, $allowed_types)) {
                    echo "Неподдерживаемый тип файла: $image. Разрешены только JPEG, PNG и GIF.";
                    continue;
                }

                if ($images['size'][$key] > $max_file_size) {
                    echo "Размер файла $image превышает допустимый лимит в 2 МБ.";
                    continue;
                }

                $target_file = $target_dir . basename($image);
                if (move_uploaded_file($images['tmp_name'][$key], $target_file)) {
                    $sql_image = "INSERT INTO `product_images` (`product_id`, `image_path`) VALUES (?, ?)";
                    $stmt_image = $mysql->prepare($sql_image);
                    $stmt_image->bind_param("is", $product_id, $image);
                    if (!$stmt_image->execute()) {
                        echo "Ошибка при сохранении информации о изображении в базе данных: " . $stmt_image->error;
                    }
                    $stmt_image->close();
                } else {
                    echo "Ошибка при перемещении загруженного файла: " . error_get_last()['message'];
                }
            }
        }
    } else {
        die("Ошибка: файлы не были загружены.");
    }

    $stmt->close();
    $mysql->close();
    header("Location: /pages/catalog.php");
} else {
    echo "Ошибка при добавлении товара: " . $stmt->error;
}
