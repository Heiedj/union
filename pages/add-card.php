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
            <h3>Добавление нового товара</h3>
            <div class="form">
                <form action="/php/upload.php" method="POST" enctype="multipart/form-data">
                    <div class="item-input">
                        <input type="text" name="nameProduct" id="valid1" placeholder="Название товара">
                    </div>
                    <div class="item-input">
                        <textarea name="description" placeholder="Описание" rows="5" style="box-sizing: border-box; width: 100%;" id="valid2"></textarea>
                    </div>
                    <div class="item-input">
                        <input type="text" name="price" id="valid3" placeholder="Цена">
                    </div>
                     <div class="item-input select-card">
                        <label for="valid6">Категория</label>
                        <select name="category" id="valid6">
                            <option value="1">Компьютеры</option>
                            <option value="2">Смартфоны</option>
                            <option value="3">Планшеты</option>
                            <option value="4">Аксессуары</option>
                        </select>
                    </div>
                    <div class="checkbox-block">
                        <div class="item-input checkbox-category">
                            <label for="white">Белый</label>
                            <input type="checkbox" name="color[]" id="white" value="1">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="black">Черный</label>
                            <input type="checkbox" name="color[]" id="black" value="2">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="blue">Синий</label>
                            <input type="checkbox" name="color[]" id="blue" value="3">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="red">Красный</label>
                            <input type="checkbox" name="color[]" id="red" value="4">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="yellow">Желтый</label>
                            <input type="checkbox" name="color[]" id="yellow" value="5">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="green">Зеленый</label>
                            <input type="checkbox" name="color[]" id="green" value="6">
                        </div>
                    </div>
                    <div class="checkbox-block">
                        <div class="item-input checkbox-category">
                            <label for="32">32 ГБ</label>
                            <input type="checkbox" name="memory[]" id="32" value="1">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="64">64 ГБ</label>
                            <input type="checkbox" name="memory[]" id="64" value="2">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="128">128 ГБ</label>
                            <input type="checkbox" name="memory[]" id="128" value="3">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="256">256 ГБ</label>
                            <input type="checkbox" name="memory[]" id="256" value="4">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="512">512 ГБ</label>
                            <input type="checkbox" name="memory[]" id="512" value="5">
                        </div>
                        <div class="item-input checkbox-category">
                            <label for="1">1 ТБ</label>
                            <input type="checkbox" name="memory[]" id="1" value="6">
                        </div>
                    </div>
                    <div class="item-input">
                        <input type="text" name="count" id="valid8" placeholder="Количество">
                    </div>
                    <div class="item-input img-input">
                        <label for="image">Выберите изображение:</label>
                        <input type="file" id="image" name="images[]" accept="image/*" required multiple>
                    </div>
                    <button type="submit">Добавить</button>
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