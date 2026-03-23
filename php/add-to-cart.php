<?php
session_start();
// Ссылка на обратную страницу
$back = $_SERVER['HTTP_REFERER'];

// Если корзины нет, она создается
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Если корзина получает запрос на добавление товара
if (isset($_POST['id'])) {
    $product_id = $_POST['id'];
    
    // Получаем информацию о товаре из базы данных
    // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
    // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
    $link = mysqli_connect('localhost', 'root', 'root', 'union');
    
    if (!$link) {
        die("Ошибка подключения: " . mysqli_connect_error());
    }
    
    // Запрос для получения информации о товаре и его первом изображении
    $sql = "
        SELECT p.*, pi.image_path 
        FROM product p
        LEFT JOIN product_images pi ON p.id_product = pi.product_id 
        WHERE p.id_product = $product_id
    ";
    
    $result = mysqli_query($link, $sql);
    
    if (!$result) {
        die("Ошибка выполнения запроса: " . mysqli_error($link));
    }

    $product = mysqli_fetch_array($result);

    // Проверяем, существует ли товар
    if ($product) {
        // Получаем название цвета и размера
        $color_id = isset($_POST['color']) ? $_POST['color'] : null;
        $memory_id = isset($_POST['memory']) ? $_POST['memory'] : null;
        // echo $memory_id;
        // Получаем название цвета
        $color_sql = "SELECT name_color FROM color WHERE id_color = $color_id";
        $color_result = mysqli_query($link, $color_sql);
        $color_name = mysqli_fetch_assoc($color_result)['name_color'];

        // Получаем название размера
        $size_sql = "SELECT name_memory FROM memory WHERE id_memory = $memory_id";
        $size_result = mysqli_query($link, $size_sql);
        $size_name = mysqli_fetch_assoc($size_result)['name_memory'];

        // Создаем уникальный ключ для товара с учетом цвета и размера
        $unique_key = $product_id . '-' . $color_id . '-' . $memory_id;
        // echo $size_name;
        // echo $color_name;
        // Если товар уже в корзине, увеличиваем количество
        if (isset($_SESSION['cart'][$unique_key])) {
            $_SESSION['cart'][$unique_key]['count']++;
        } else {
            
            // Если товара нет в корзине, добавляем его
            $_SESSION['cart'][$unique_key] = array(
                'id' => $product['id'],
                'name' => $product['name_product'],
                'price' => $product['price_product'],
                'image' => $product['image_path'], // Получаем путь к первому изображению
                'count' => 1,
                'color' => $color_name, // Сохраняем название цвета
                'memory' => $size_name // Сохраняем название размера
            );
        }
    } else {
        echo "Товар с ID $product_id не найден.";
    }
}

// Если пришел запрос на удаление товара из корзины
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];

    // Проверяем, существует ли товар в корзине
    if (isset($_SESSION['cart'][$product_id])) {
        // Удаляем товар из корзины
        unset($_SESSION['cart'][$product_id]);
        // Можно добавить сообщение об успешном удалении
        echo "Товар с ID $product_id был удален из корзины.";
    } else {
        // Сообщение о том, что товар не найден в корзине
        echo "Товар с ID $product_id не найден в корзине.";
    }
}

// Перенаправляем обратно
header("Location: $back");
exit();
