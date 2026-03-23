<?php
include "db.php";

// Проверяем соединение с базой данных
if ($mysql->connect_error) {
    die("Ошибка подключения: " . $mysql->connect_error);
}

// Получаем ID товара для изменения
$id_product = isset($_POST['id_product']) ? $_POST['id_product'] : 0;

// Получаем данные из формы
$name = isset($_POST['nameProduct']) ? $_POST['nameProduct'] : '';
$description = isset($_POST['description']) ? $_POST['description'] : '';
$price = isset($_POST['price']) ? $_POST['price'] : 0;
$color = isset($_POST['color']) ? $_POST['color'] : [];
$memory = isset($_POST['memory']) ? $_POST['memory'] : [];
$count = isset($_POST['count']) ? $_POST['count'] : 0;
$images = isset($_FILES['images']) ? $_FILES['images'] : [];



// Обновляем информацию о товаре в базе данных
$sql = "UPDATE `product` SET `name_product` = ?, `price_product` = ?, `count_product` = ?, `description` = ? WHERE `id_product` = ?";
$stmt = $mysql->prepare($sql);
$stmt->bind_param("siisi", $name, $price, $count, $description, $id_product);

if ($stmt->execute()) {
   // Обновление цветов
$sql_color_delete = "DELETE FROM `product_color` WHERE `id_product` = ?";
$stmt_color_delete = $mysql->prepare($sql_color_delete);
$stmt_color_delete->bind_param("i", $id_product);
if (!$stmt_color_delete->execute()) {
    echo "Ошибка при удалении цветов: " . $stmt_color_delete->error;
}

if (!empty($color)) {
    foreach ($color as $color_id) {
        $sql_color = "INSERT INTO `product_color` (`id_product`, `id_color`) VALUES (?, ?)";
        $stmt_color = $mysql->prepare($sql_color);
        $stmt_color->bind_param("ii", $id_product, $color_id);
        if (!$stmt_color->execute()) {
            echo "Ошибка при добавлении цвета: " . $stmt_color->error;
        }
    }
}

// Обновление размеров
$sql_memory_delete = "DELETE FROM `product_memory` WHERE `id_product` = ?";
$stmt_memory_delete = $mysql->prepare($sql_memory_delete);
$stmt_memory_delete->bind_param("i", $id_product);
if (!$stmt_memory_delete->execute()) {
    echo "Ошибка при удалении памяти: " . $stmt_memory_delete->error;
}

if (!empty($memory)) {
    foreach ($memory as $memory_id) {
        $sql_memory = "INSERT INTO `product_memory` (`id_product`, `id_memory`) VALUES (?, ?)";
        $stmt_memory = $mysql->prepare($sql_memory);
        $stmt_memory->bind_param("ii", $id_product, $memory_id);
        if (!$stmt_memory->execute()) {
            echo "Ошибка при добавлении памяти: " . $stmt_memory->error;
        }
    }
}

    // Обработка загрузки изображений
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_file_size = 2 * 1024 * 1024; // 2 MB

    if (!empty($images['name'][0]) && $images['error'][0] === UPLOAD_ERR_OK) {
        $target_dir = $_SERVER['DOCUMENT_ROOT'] . "/img/catalog/";
        // Проверяем, существует ли папка uploads и есть ли к ней доступ
        if (!is_dir($target_dir) || !is_writable($target_dir)) {
            die("Ошибка: папка uploads не существует или нет доступа к ней.");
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
                    // Сохраняем информацию о изображении в базе данных
                    $sql_image = "INSERT INTO `product_images` (`product_id`, `image_path`) VALUES (?, ?)";
                    $stmt_image = $mysql->prepare($sql_image);
                    $stmt_image->bind_param("is", $id_product, $image);
                    $stmt_image->execute();
                } else {
                    echo "Ошибка при перемещении загруженного файла: " . error_get_last()['message'];
                }
            }
        }
    }

    header("Location: /pages/all-product.php");
} else {
    echo "Ошибка: " . $stmt->error;
}

$stmt->close();
$mysql->close();
