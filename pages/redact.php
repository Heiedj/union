<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/img/svg/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="/style/style.css">
    <link rel="stylesheet" href="/style/pages.css">
    <link rel="stylesheet" href="/style/media.css">
    <title>Изменение товара</title>
</head>

<body>
    <!-- Шапка -->
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/modules/header.php';
    ?>
    <!-- ------------- -->
    <!-- Контент -->
    <main>
        <div class="margin-block" style="height: 70px;"></div>
        <div class="login-user container">
            <h3>Изменение товара</h3>
            <?php
            $id = $_GET['id'];
            // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
            // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
            $link = mysqli_connect('localhost', 'root', 'root', 'union');

            $sql = "
                SELECT p.*, GROUP_CONCAT(DISTINCT pc.id_color) AS colors, GROUP_CONCAT(DISTINCT pm.id_memory) AS memories
                FROM `product` p
                LEFT JOIN `product_color` pc ON p.id_product = pc.id_product
                LEFT JOIN `product_memory` pm ON p.id_product = pm.id_product
                WHERE p.id_product = $id
                GROUP BY p.id_product
            ";

            $result = mysqli_query($link, $sql);
            if (!$result) {
                die('Ошибка SQL: ' . mysqli_error($link));
            }

            $product = mysqli_fetch_array($result);
            if (!$product) {
                die('Товар не найден.');
            }

            $selectedColors = explode(',', $product['colors']);
            $selectedMemories = explode(',', $product['memories']);
            ?>
            <div class="form">
                <form action="/php/red.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_product" value="<?= $product['id_product'] ?>">
                    <div class="item-input">
                        <input type="text" name="nameProduct" id="valid1" value="<?= $product['name_product'] ?>" placeholder="Название">
                    </div>
                    <div class="item-input">
                        <textarea placeholder="Описание" name="description" rows="5" style="box-sizing: border-box; width: 100%;" id="valid2"><?= $product['description'] ?></textarea>
                    </div>
                    <div class="item-input">
                        <input type="text" name="price" value="<?= $product['price_product'] ?>" id="valid3" placeholder="Цена">
                    </div>
                    <?php
                    // Получаем все доступные цвета
                    $sqlColors = "SELECT id_color, name_color FROM color";
                    $resultColors = mysqli_query($link, $sqlColors);
                    ?>
                    <div class="select-card">
                        <div class="checkbox-block">
                            <?php while ($rowColor = mysqli_fetch_array($resultColors)): ?>
                                <div class="item-input checkbox-category">
                                    <label for="color-<?= $rowColor['id_color'] ?>"><?= $rowColor['name_color'] ?></label>
                                    <input type="checkbox" name="color[]" id="color-<?= $rowColor['id_color'] ?>" value="<?= $rowColor['id_color'] ?>"
                                        <?php if (in_array($rowColor['id_color'], $selectedColors)): ?>checked<?php endif; ?>>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <?php
                    // Получаем все доступные объемы памяти
                    $sqlMemories = "SELECT id_memory, name_memory FROM memory";
                    $resultMemories = mysqli_query($link, $sqlMemories);
                    ?>
                    <div class="select-card">
                        <div class="checkbox-block">
                            <?php while ($rowMemory = mysqli_fetch_array($resultMemories)): ?>
                                <div class="item-input checkbox-category">
                                    <label for="memory-<?= $rowMemory['id_memory'] ?>"><?= $rowMemory['name_memory'] ?></label>
                                    <input type="checkbox" name="memory[]" id="memory-<?= $rowMemory['id_memory'] ?>" value="<?= $rowMemory['id_memory'] ?>"
                                        <?php if (in_array($rowMemory['id_memory'], $selectedMemories)): ?>checked<?php endif; ?>>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <div class="item-input">
                        <input type="text" name="count" id="valid8" value="<?= $product['count_product'] ?>" placeholder="Количество">
                    </div>
                    <div class="product-images">
                        <ul>
                            <?php
                            // Получаем изображения товара
                            $sqlImages = "SELECT image_path FROM product_images WHERE product_id = $id";
                            $resultImages = mysqli_query($link, $sqlImages);
                            while ($image = mysqli_fetch_array($resultImages)): ?>
                                <li>
                                    <img src="/img/catalog/<?= $image['image_path'] ?>" alt="<?= $image['image_path'] ?>" width="100">
                                    <span class="delete-icon" onclick="deleteImage('<?= $image['image_path'] ?>')" title="Удалить">&times;</span>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    <div class="item-input img-input">
                        <label for="image">Выберите изображение:</label>
                        <input type="file" id="image" name="images[]" accept="image/*" multiple>
                    </div>
                    <button type="submit">Сохранить изменения</button>
                </form>
            </div>
        </div>
    </main>
    <!-- ------------- -->
    <!-- Подвал -->
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/modules/footer.php';
    ?>
    <!-- ------------- -->
    <script src="/js/login.js"></script>
    <script src="/js/script.js"></script>
    <script>
        function deleteImage(imageName) {
            if (confirm('Вы уверены, что хотите удалить это изображение?')) {
                fetch('/php/delete_image.php?name=' + encodeURIComponent(imageName), {
                        method: 'DELETE'
                    })
                    .then(response => {
                        if (response.ok) {
                            location.reload(); // Обновите страницу
                        } else {
                            alert('Ошибка при удалении изображения');
                        }
                    });
            }
        }
    </script>
</body>

</html>