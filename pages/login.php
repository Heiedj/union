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
            <h3>Вход</h3>
            <div class="form">
                <form action="/php/authorization.php" method="POST" id="auth" class="validation-form">
                    <div class="item-input">
                        <label for="valid1">Почта</label>
                        <input type="email" name="email" id="valid1">
                    </div>
                    <div class="item-input">
                        <label for="valid2">Пароль</label>
                        <input type="password" name="pass" id="valid2">
                    </div>
                    <button>Войти</button>
                    <span onclick="toReg()">Еще нет аккаунта</span>
                </form>
                <form action="/php/registration.php" method="POST" id="reg" class="none" class="validation-form">
                    <div class="item-input">
                        <label for="valid1">Имя</label>
                        <input type="text" name="name" id="valid1">
                    </div>
                    <div class="item-input">
                        <label for="valid2">Почта</label>
                        <input type="email" name="email" id="valid2">
                    </div>
                    <div class="item-input">
                        <label for="valid3">Пароль</label>
                        <input type="password" name="pass" id="valid3">
                    </div>
                    <button>Зарегистрироваться</button>
                    <span onclick="toReg()">Уже есть аккаунт</span>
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