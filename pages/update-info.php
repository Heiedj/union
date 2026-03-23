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
            <h3>Изменение личных данных</h3>
            <div class="form">
                <?php
                $id = $_GET['id'];
                // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
                // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
                $link = mysqli_connect('localhost', 'root', 'root', 'union');
                $sql = "SELECT * FROM `users` WHERE `id` = $id";
                $result = mysqli_query($link, $sql);
                if (mysqli_num_rows($result) == 0) {
    echo 'Пользователь не найден.';
}

                ?>
                <form action="/php/update-user.php" method="POST"   class="validation-form">
                     <?php while ($row = mysqli_fetch_array($result)): ?>
                         <input name="id" value="<?= $row['id'] ?>" type="hidden">
                    <div class="item-input">
                        <label for="valid1">Фамилия</label>
                        <input type="text" name="surname" id="valid1" value="<?= $row['surname'] ?>">
                    </div>
                    <div class="item-input">
                        <label for="valid1">Имя</label>
                        <input type="text" name="name" id="valid1" value="<?= $row['name'] ?>">
                    </div>
                    <div class="item-input">
                        <label for="valid1">Отчество</label>
                        <input type="text" name="patronymic" id="valid1" value="<?= $row['patronymic'] ?>">
                    </div>
                    <div class="item-input">
                        <label for="valid2">Почта</label>
                        <input type="email" name="email" id="valid2" value="<?= $row['email'] ?>">
                    </div>
                    <div class="item-input">
                        <label for="valid3">Телефон</label>
                        <input type="tel" name="tel" id="phoneVal" value="<?= $row['tel'] ?>">
                    </div>
                    <div class="item-input">
                        <label for="valid3">Адрес</label>
                        <input type="text" name="address" id="valid3" value="<?= $row['address'] ?>">
                    </div>
                    <?php endwhile; ?>
                    <button type="submit">Сохранить</button>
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
    <script src="/js/script.js"></script>
    <script src="/js/login.js"></script>
</body>

</html>