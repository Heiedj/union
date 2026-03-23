<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" href="/img/svg/favicon.svg" type="image/x-icon">
  <link rel="stylesheet" href="/style/style.css">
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
    <div class="creative">
      <div class="text">
        <h1>Новинки Apple</h1>
        <h3>Apple iPhone 16 Pro</h3>
        <button><a href="/pages/card.php?id=22">Подробнее</a></button>
      </div>
    </div>
    <div class="catalog-index container">
      <?php
      // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
      $link = mysqli_connect('localhost', 'root', 'root', 'union');
      // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
      $sql = "SELECT * FROM `category`";
      $result = mysqli_query($link, $sql);
      ?>
      <?php while ($row = mysqli_fetch_array($result)): ?>
        <a href="/pages/catalog-category.php?id=<?= $row['id_category'] ?>" class="card-click">
          <div class="card-index-catalog" id="<?= $row['name_category_en'] ?>">
            <div class="hover-card-index">
              <h4><?= $row['name_category'] ?></h4>
            </div>
          </div>
        </a>
      <?php endwhile; ?>
    </div>
    <div class="advantages container">
      <h3>Преимущества</h3>
      <div class="advantages-ul">
        <div class="block-advantages" id="pickup">
          <h5>Самовывоз</h5>
          <p>Бесплатный самовывоз. Товар всегда находится на нашем складе, а не у поставщика, что позволяет нам оперативно собирать заказы</p>
        </div>
        <div class="block-advantages" id="service">
          <h5>Сервис</h5>
          <p>Гарантийный ремонт осуществляется нашими специалистами без сторонней помощи</p>
        </div>
        <div class="block-advantages" id="delivery">
          <h5>Доставка</h5>
          <p>Мы обслуживаем Москву и область. У нас есть собственный штат курьеров, которые пунктуальны и хорошо разбираются в товаре</p>
        </div>
        <div class="block-advantages" id="price">
          <h5>Цена</h5>
          <p>Мы не предоставляем скидки, но благодаря анализу цен конкурентов можем предложить низкие цены</p>
        </div>
      </div>
    </div>
    <div class="catalog container">
      <h3>Новинки</h3>
      <div class="catalog-card">
        <?php
        // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
        $link = mysqli_connect('localhost', 'root', 'root', 'union');
        if (!$link) {
          die("Ошибка подключения: " . mysqli_connect_error());
        }

        $sql = "SELECT p.*, MIN(pi.image_path) AS image_path
        FROM `product` p
        LEFT JOIN `product_images` pi ON p.id_product = pi.product_id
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
    </div>
    <div class="faq container">
      <h3>Частые вопросы</h3>
      <div class="accordeon">
        <div class="accorddeon-wrapper">
          <div class="item">
            <div class="item-name">
              <p>Как вернуть товар?</p>
              <div class="item-arrow"><img src="/img/svg/arrow.svg" alt="Стрелка"></div>
            </div>
            <div class="item-wrapper">
              <p>Свяжитесь с нашей службой поддержки в течение 14 дней, чтобы получить инструкции по возврату.</p>
            </div>
          </div>
          <div class="item">
            <div class="item-name">
              <p>Если у меня что-то с товаром?</p>
              <div class="item-arrow"><img src="/img/svg/arrow.svg" alt="Стрелка"></div>
            </div>
            <div class="item-wrapper">
              <p>Опишите проблему нашей службе поддержки, и мы поможем вам с обменом или ремонтом.</p>
            </div>
          </div>
          <div class="item">
            <div class="item-name">
              <p>Можно ли оформить рассрочку?</p>
              <div class="item-arrow"><img src="/img/svg/arrow.svg" alt="Стрелка"></div>
            </div>
            <div class="item-wrapper">
              <p>Да, вы можете оформить рассрочку при оформлении заказа, выбрав соответствующий вариант оплаты.</p>
            </div>
          </div>
          <div class="item">
            <div class="item-name">
              <p>Вы работаете напрямую с производителями?</p>
              <div class="item-arrow"><img src="/img/svg/arrow.svg" alt="Стрелка"></div>
            </div>
            <div class="item-wrapper">
              <p>Да, мы сотрудничаем напрямую с производителями, что гарантирует качество и надежность товаров.</p>
            </div>
          </div>
        </div>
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
  <script src="/js/accordeon.js"></script>
</body>

</html>