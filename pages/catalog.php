<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/img/svg/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="/style/style.css">
    <link rel="stylesheet" href="/style/pages.css">
    <link rel="stylesheet" href="/style/media.css">
    <title>Интернет-магазин Юнион</title>
    <!-- Теги для соцсетей -->
    <meta name="description" content="Интернет-магазин Юнион предлагает широкий ассортимент цифровой техники: смартфоны, ноутбуки, планшеты и аксессуары по выгодным ценам.">
    <meta name="keywords" content="Юнион, интернет-магазин, цифровая техника, смартфоны, ноутбуки, планшеты, электроника">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://co39873.tw1.ru/">
    <meta property="og:title" content="Юнион - Интернет-магазин цифровой техники">
    <meta property="og:description" content="Покупайте цифровую технику в интернет-магазине Юнион. Лучшие цены на смартфоны, ноутбуки и аксессуары!">
    <meta property="og:image" content="/img/svg/logo.svg">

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
        <div class="catalog container">
            <h3>Компьютеры</h3>
            <div class="catalog-card">
                <?php
                // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                $link = mysqli_connect('localhost', 'root', 'root', 'union');
                // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                if (!$link) {
                    die("Ошибка подключения: " . mysqli_connect_error());
                }

                $sql = "SELECT p.*, MIN(pi.image_path) AS image_path
                    FROM `product` p
                    LEFT JOIN `product_images` pi ON p.id_product = pi.product_id
                    WHERE p.category_product = 1
                    GROUP BY p.id_product
                    ORDER BY p.id_product DESC
                    LIMIT 4";
                $result = mysqli_query($link, $sql);
                if (!$result) {
                    die("Ошибка запроса: " . mysqli_error($link));
                }

                $count = 0;
                if (mysqli_num_rows($result) == 0) {
                    echo "Нет данных для отображения.";
                } else {
                    while ($row = mysqli_fetch_array($result)):
                        // Получаем один цвет
                        $id = $row['id_product']; // Получаем id текущего продукта
                        $sqlColor = "SELECT id_color FROM product_color WHERE product_color.id_product = $id LIMIT 1";
                        $resultColor = mysqli_query($link, $sqlColor);
                        $colorRow = mysqli_fetch_array($resultColor);
                        $colorId = $colorRow['id_color'] ?? ''; // Проверяем, есть ли цвет

                        // Получаем первую память
                        $sqlMemory = "SELECT id_memory FROM product_memory
                                WHERE product_memory.id_product = $id LIMIT 1";
                        $resultMemory = mysqli_query($link, $sqlMemory);
                        $memoryRow = mysqli_fetch_array($resultMemory);
                        $memoryId = $memoryRow['id_memory'] ?? ''; // Проверяем, есть ли память
                ?>
                        <div class="card">
                            <div class="img-card-container">
                                <img class="card-img" src="/img/catalog/<?= $row['image_path'] ?>" alt="<?= $row['name_product'] ?>">
                            </div>
                            <p class="name-card"><?= $row['name_product'] ?></p>
                            <p class="new-price"><?= $row['price_product'] ?> ₽</p>
                            <div class="block-button">
                                <button class="card-button more"><a href="/pages/card.php?id=<?= $row['id_product'] ?>">Подробнее</a></button>
                                <form action="/php/add-to-cart.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id_product'] ?>">
                                    <input type="hidden" name="name" value="<?= $row['name_product'] ?>">
                                    <input type="hidden" name="image" value="<?= $row['image_path'] ?>">
                                    <input type="hidden" name="price" value="<?= $row['price_product'] ?>">
                                    <input type="hidden" name="count" value="<?= $row['count_product'] ?>">
                                    <input type="hidden" name="color" value="<?= $colorId ?>">
                                    <input type="hidden" name="memory" value="<?= $memoryId ?>">
                                    <button class="card-button buy" type="submit">Купить</button>
                                </form>
                            </div>
                        </div>
                <?php
                    endwhile;
                }
                ?>

            </div>
            <button class="catalog-more"><a href="/pages/catalog-category.php?id=1">Смотреть еще</a></button>
        </div>
        <div class="catalog container">
            <h3>Смартфоны</h3>
            <div class="catalog-card">
                <?php
                // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                $link = mysqli_connect('localhost', 'root', 'root', 'union');
                if (!$link) {
                    die("Ошибка подключения: " . mysqli_connect_error());
                }

                $sql = "SELECT p.*, MIN(pi.image_path) AS image_path
                    FROM `product` p
                    LEFT JOIN `product_images` pi ON p.id_product = pi.product_id
                    WHERE p.category_product = 2
                    GROUP BY p.id_product
                    ORDER BY p.id_product DESC
                    LIMIT 4";
                $result = mysqli_query($link, $sql);
                if (!$result) {
                    die("Ошибка запроса: " . mysqli_error($link));
                }

                $count = 0;
                if (mysqli_num_rows($result) == 0) {
                    echo "Нет данных для отображения.";
                } else {
                    while ($row = mysqli_fetch_array($result)):
                        // Получаем один цвет
                        $id = $row['id_product']; // Получаем id текущего продукта
                        $sqlColor = "SELECT id_color FROM product_color WHERE product_color.id_product = $id LIMIT 1";
                        $resultColor = mysqli_query($link, $sqlColor);
                        $colorRow = mysqli_fetch_array($resultColor);
                        $colorId = $colorRow['id_color'] ?? ''; // Проверяем, есть ли цвет

                        // Получаем первую память
                        $sqlMemory = "SELECT id_memory FROM product_memory
                                WHERE product_memory.id_product = $id LIMIT 1";
                        $resultMemory = mysqli_query($link, $sqlMemory);
                        $memoryRow = mysqli_fetch_array($resultMemory);
                        $memoryId = $memoryRow['id_memory'] ?? ''; // Проверяем, есть ли память
                ?>
                        <div class="card">
                            <div class="img-card-container">
                                <img class="card-img" src="/img/catalog/<?= $row['image_path'] ?>" alt="<?= $row['name_product'] ?>">
                            </div>
                            <p class="name-card"><?= $row['name_product'] ?></p>
                            <p class="new-price"><?= $row['price_product'] ?> ₽</p>
                            <div class="block-button">
                                <button class="card-button more"><a href="/pages/card.php?id=<?= $row['id_product'] ?>">Подробнее</a></button>
                                <form action="/php/add-to-cart.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id_product'] ?>">
                                    <input type="hidden" name="name" value="<?= $row['name_product'] ?>">
                                    <input type="hidden" name="image" value="<?= $row['image_path'] ?>">
                                    <input type="hidden" name="price" value="<?= $row['price_product'] ?>">
                                    <input type="hidden" name="count" value="<?= $row['count_product'] ?>">
                                    <input type="hidden" name="color" value="<?= $colorId ?>">

                                    <input type="hidden" name="memory" value="<?= $memoryId ?>">
                                    <button class="card-button buy" type="submit">Купить</button>
                                </form>
                            </div>
                        </div>
                <?php
                    endwhile;
                }
                ?>

            </div>
            <button class="catalog-more"><a href="/pages/catalog-category.php?id=2">Смотреть еще</a></button>
        </div>
        <div class="catalog container">
            <h3>Планшеты</h3>
            <div class="catalog-card">
                <?php
                // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                $link = mysqli_connect('localhost', 'root', 'root', 'union');
                if (!$link) {
                    die("Ошибка подключения: " . mysqli_connect_error());
                }

                $sql = "SELECT p.*, MIN(pi.image_path) AS image_path
                    FROM `product` p
                    LEFT JOIN `product_images` pi ON p.id_product = pi.product_id
                    WHERE p.category_product = 3
                    GROUP BY p.id_product
                    ORDER BY p.id_product DESC
                    LIMIT 4";
                $result = mysqli_query($link, $sql);
                if (!$result) {
                    die("Ошибка запроса: " . mysqli_error($link));
                }

                $count = 0;
                if (mysqli_num_rows($result) == 0) {
                    echo "Нет данных для отображения.";
                } else {
                    while ($row = mysqli_fetch_array($result)):
                        // Получаем один цвет
                        $id = $row['id_product']; // Получаем id текущего продукта
                        $sqlColor = "SELECT id_color FROM product_color WHERE product_color.id_product = $id LIMIT 1";
                        $resultColor = mysqli_query($link, $sqlColor);
                        $colorRow = mysqli_fetch_array($resultColor);
                        $colorId = $colorRow['id_color'] ?? ''; // Проверяем, есть ли цвет

                        // Получаем первую память
                       $sqlMemory = "SELECT id_memory FROM product_memory
                                WHERE product_memory.id_product = $id LIMIT 1";
                        $resultMemory = mysqli_query($link, $sqlMemory);
                        $memoryRow = mysqli_fetch_array($resultMemory);
                        $memoryId = $memoryRow['id_memory'] ?? ''; // Проверяем, есть ли память
                ?>
                        <div class="card">
                            <div class="img-card-container">
                                <img class="card-img" src="/img/catalog/<?= $row['image_path'] ?>" alt="<?= $row['name_product'] ?>">
                            </div>
                            <p class="name-card"><?= $row['name_product'] ?></p>
                            <p class="new-price"><?= $row['price_product'] ?> ₽</p>
                            <div class="block-button">
                                <button class="card-button more"><a href="/pages/card.php?id=<?= $row['id_product'] ?>">Подробнее</a></button>
                                <form action="/php/add-to-cart.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id_product'] ?>">
                                    <input type="hidden" name="name" value="<?= $row['name_product'] ?>">
                                    <input type="hidden" name="image" value="<?= $row['image_path'] ?>">
                                    <input type="hidden" name="price" value="<?= $row['price_product'] ?>">
                                    <input type="hidden" name="count" value="<?= $row['count_product'] ?>">
                                    <input type="hidden" name="color" value="<?= $colorId ?>">

                                    <input type="hidden" name="memory" value="<?= $memoryId ?>">
                                    <button class="card-button buy" type="submit">Купить</button>
                                </form>
                            </div>
                        </div>
                <?php
                    endwhile;
                }
                ?>

            </div>
            <button class="catalog-more"><a href="/pages/catalog-category.php?id=3">Смотреть еще</a></button>
        </div>
        <div class="catalog container">
            <h3>Аксессуары</h3>
            <div class="catalog-card">
                <?php
                // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                $link = mysqli_connect('localhost', 'root', 'root', 'union');
                if (!$link) {
                    die("Ошибка подключения: " . mysqli_connect_error());
                }

                $sql = "SELECT p.*, MIN(pi.image_path) AS image_path
                    FROM `product` p
                    LEFT JOIN `product_images` pi ON p.id_product = pi.product_id
                    WHERE p.category_product = 4
                    GROUP BY p.id_product
                    ORDER BY p.id_product DESC
                    LIMIT 4";
                $result = mysqli_query($link, $sql);
                if (!$result) {
                    die("Ошибка запроса: " . mysqli_error($link));
                }

                $count = 0;
                if (mysqli_num_rows($result) == 0) {
                    echo "Нет данных для отображения.";
                } else {
                    while ($row = mysqli_fetch_array($result)):
                        // Получаем один цвет
                        $id = $row['id_product']; // Получаем id текущего продукта
                        $sqlColor = "SELECT id_color FROM product_color WHERE product_color.id_product = $id LIMIT 1";
                        $resultColor = mysqli_query($link, $sqlColor);
                        $colorRow = mysqli_fetch_array($resultColor);
                        $colorId = $colorRow['id_color'] ?? ''; // Проверяем, есть ли цвет

                        // Получаем первую память
                       $sqlMemory = "SELECT id_memory FROM product_memory
                                WHERE product_memory.id_product = $id LIMIT 1";
                        $resultMemory = mysqli_query($link, $sqlMemory);
                        $memoryRow = mysqli_fetch_array($resultMemory);
                        $memoryId = $memoryRow['id_memory'] ?? ''; 
                ?>
                        <div class="card">
                            <div class="img-card-container">
                                <img class="card-img" src="/img/catalog/<?= $row['image_path'] ?>" alt="<?= $row['name_product'] ?>">
                            </div>
                            <p class="name-card"><?= $row['name_product'] ?></p>
                            <p class="new-price"><?= $row['price_product'] ?> ₽</p>
                            <div class="block-button">
                                <button class="card-button more"><a href="/pages/card.php?id=<?= $row['id_product'] ?>">Подробнее</a></button>
                                <form action="/php/add-to-cart.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $row['id_product'] ?>">
                                    <input type="hidden" name="name" value="<?= $row['name_product'] ?>">
                                    <input type="hidden" name="image" value="<?= $row['image_path'] ?>">
                                    <input type="hidden" name="price" value="<?= $row['price_product'] ?>">
                                    <input type="hidden" name="count" value="<?= $row['count_product'] ?>">
                                    <input type="hidden" name="color" value="<?= $colorId ?>">

                                    <input type="hidden" name="memory" value="<?= $memoryId ?>">
                                    <button class="card-button buy" type="submit">Купить</button>
                                </form>
                            </div>
                        </div>
                <?php
                    endwhile;
                }
                ?>

            </div>
            <button class="catalog-more"><a href="/pages/catalog-category.php?id=4">Смотреть еще</a></button>
        </div>
       
    </main>
    <!-- ------------- -->
    <!-- Подвал -->
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/modules/footer.php';
    ?>
    <!-- ------------- -->
    <script src="/js/script.js"></script>
</body>

</html>