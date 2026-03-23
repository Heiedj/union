<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/img/svg/favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="/style/style.css">
    <link rel="stylesheet" href="/style/pages.css">
    <link rel="stylesheet" href="/style/media.css">
    <title>Все товары</title>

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

         <div class="scroll">
            <table class="all-product container">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <?php
                //  $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                //  $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                 $link = mysqli_connect('localhost', 'root', 'root', 'union');
                $sql = "SELECT * FROM product";
                $result = mysqli_query($link, $sql);
                ?>
                <tbody>
                    <?php while ($row = mysqli_fetch_array($result)): ?>
                        <tr>
                            <td>
                                <?= $row['name_product'] ?>
                            </td>
                            <td>
                                <?= $row['description'] ?>
                            </td>
                            <td>
                                <?= $row['price_product'] ?>
                            </td>
                            <td>
                                <?= $row['count_product'] ?>
                            </td>
                            <td>
                                <button class="card-button more"><a href="/pages/redact.php?id=<?= $row['id_product'] ?>">Изменить</a></button>
                            </td>
                            <td>
                                <button class="card-button more"><a href="/php/delete.php?id=<?= $row['id_product'] ?>">Удалить</a></button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        </div>
    </main>
    <!-- ------------- -->
    <!-- Подвал -->
    <?php
    include $_SERVER['DOCUMENT_ROOT'] . '/modules/footer.php';
    ?>
    <!-- ------------- -->
    <script src="/js/script.js"></script>
    <script src="/js/login.js"></script>
</body>

</html>