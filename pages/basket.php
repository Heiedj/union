<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/img/svg/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="/style/style.css">
    <link rel="stylesheet" href="/style/pages.css">
    <link rel="stylesheet" href="/style/media.css">
    <title>Корзина</title>
</head>

<body>
    <!-- Шапка -->
    <?php
    session_start();
    require_once $_SERVER['DOCUMENT_ROOT'] . '/modules/header.php';
    require_once $_SERVER['DOCUMENT_ROOT'] . '/php/db.php';
    ?>
    <!-- ------------- -->
    <!-- Контент -->
    <main>
        <div class="margin-block" style="height: 70px;"></div>

        <div class="login-user container basket">
            <h3>Корзина</h3>
            <?php if (empty($_SESSION['cart'])) : ?>
                <p class='none-card'>В корзине нет товаров</p>
            <?php else : ?>
                <div class="scroll">
                    <table class="all-product container">
                        <thead>
                            <tr>
                                <th>Название</th>
                                <th>Картинка</th>
                                <th>Цвет</th>
                                <th>Память</th>
                                <th>Цена</th>
                                <th>Количество</th>
                                <th>Общая сумма</th>
                                <th></th>
                            </tr>
                        </thead>
                        <?php
                        // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                        // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                        $link = mysqli_connect('localhost', 'root', 'root', 'union');
                        $sql = "SELECT * FROM product";
                        $result = mysqli_query($link, $sql);
                        ?>
                        <tbody>
                            <?php
                            $total_sum = 0; // Переменная для хранения общей суммы
                            foreach ($_SESSION['cart'] as $unique_key => $products) :
                                $product_price = $products['price'] * $products['count'];
                                $total_sum += $product_price; // Добавляем стоимость товара к общей сумме
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($products['name']) ?></td>
                                    <td>
                                        <img src="/img/catalog/<?= htmlspecialchars($products['image']) ?>" alt="img" style='height: 150px;'>
                                    </td>
                                    <td><?= htmlspecialchars($products['color']) ?></td>
                                    <td><?= htmlspecialchars($products['memory']) ?></td>
                                    <td><?= htmlspecialchars($products['price']) ?></td>
                                    <td>
                                        <div class="count-input">
                                            <a class="but-basket" href="/php/reduction_from_basket.php?key=<?= urlencode($unique_key) ?>">-</a>
                                            <?= htmlspecialchars($products['count']) ?>
                                            <a class="but-basket" href="/php/add_more_in_basket.php?key=<?= urlencode($unique_key) ?>">+</a>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($product_price) ?></td>
                                    <td>
                                         <button class="card-button more"><a href="/php/add-to-cart.php?remove=<?= urlencode($unique_key) ?>">Удалить</a></button>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="6">Общая сумма:</td>
                                <td><?= $total_sum ?></td>
                                <input type="hidden" name="price" id="valid1" type="hidden" value="<?= $total_sum ?>">
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <?php
                $id_users = $_COOKIE['id'];
                // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                $link = mysqli_connect('localhost', 'root', 'root', 'union');
                $sql = "SELECT * FROM users WHERE id = '$id_users'";
                $result = mysqli_query($link, $sql);
                ?>
                <form action="/php/order.php" method="POST" class="validation-form">
                    <?php while ($row = mysqli_fetch_array($result)): ?>
                        <div class="item-input">
                            <input type="text" name="address" id="valid1" placeholder="Адрес" value="<?= $row['address'] ?>" required>
                        </div>
                        <div class="item-input">
                            <input type="tel" name="tel" id="phoneVal" placeholder="Телефон" value="<?= $row['tel'] ?>" required>
                        </div>
                    <?php endwhile; ?>
                    <button type="submit">Оформить</button>
                </form>
            <?php endif; ?>
        </div>
    </main>
    <!-- ------------- -->
    <!-- Подвал -->
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/modules/footer.php';
    ?>
    <!-- ------------- -->
    <!-- <script src="/js/login.js"></script> -->
    <script src="/js/script.js"></script>

</body>

</html>