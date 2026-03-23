<header class="container" style="margin-top: 20px;">
    <nav class="navbar desktop">
        <a href="/" style="margin-left: 20px;"><img src="/img/svg/logo.svg" alt="Логотип"></a>
        <ul>
            <li><a href="/">Главная</a></li>
            <li><a href="/pages/catalog.php">Каталог</a></li>
            <li><a href="/pages/about.php">О нас</a></li>
            <li><a href="/pages/contact.php">Контакты</a></li>
            <li><a href="/pages/basket.php">Корзина</a></li>
        </ul>
        <?php if($_COOKIE['id'] == ''): ?>
        <a href="/pages/login.php" style="margin-right: 20px;">Вход</a>
        <?php else:?>
            <a href="/pages/account.php" style="margin-right: 20px;">Аккаунт</a>
            <?php endif; ?>
    </nav>
    <nav class="navbar mobile">
        <div class="needMargin" style="display: flex; justify-content: space-between; width: 100%">
            <a href="/" style="margin-left: 20px;"><img src="/img/svg/logo.svg" alt="Логотип"></a>
            <img style="margin-right: 20px;" class="menu-but" onclick="toMenu()" src="/img/svg/menu.svg" alt="">
        </div>
            <ul class="menu-burger" style="display: none;">
                <li><a href="/">Главная</a></li>
                <li><a href="/pages/catalog.php">Каталог</a></li>
                <li><a href="/pages/about.php">О нас</a></li>
                <li><a href="/pages/contact.php">Контакты</a></li>
                <li><a href="/pages/basket.php">Корзина</a></li>
                <?php if($_COOKIE['id'] == ''): ?>
                <li><a href="/pages/login.php" style="margin-right: 20px;">Вход</a></li>
                <?php else:?>
                    <li><a href="/pages/account.php" style="margin-right: 20px;">Аккаунт</a></li>
                    <?php endif; ?>
            </ul>
    </nav>
</header>