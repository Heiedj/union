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
      <div class="catalog-card card-pages">
        <?php
        $id = $_GET['id'];
        // $link = mysqli_connect('localhost', 'co39873_union', 'union', 'co39873_union');
        $link = mysqli_connect('localhost', 'root', 'root', 'union');
        // $link = mysqli_connect('localhost', 'is25tiqd_union', 'is25tiqd_', 'is25tiqd_union');
        if (!$link) {
          die("Ошибка подключения: " . mysqli_connect_error());
        }

        $sql = "SELECT p.*, MIN(pi.image_path) AS image_path
        FROM `product` p
        LEFT JOIN `product_images` pi ON p.id_product = pi.product_id WHERE p.id_product = $id
        GROUP BY p.id_product
        ORDER BY p.id_product
        ";
        $result = mysqli_query($link, $sql);
        if (!$result) {
          die("Ошибка запроса: " . mysqli_error($link));
        }

        $count = 0;
        if (mysqli_num_rows($result) == 0) {
          echo "Нет данных для отображения.";
        } else {
          while ($row = mysqli_fetch_array($result)):
        ?>
            <div class="card">
              <div class="img-card-container">
                <img class="card-img" src="/img/catalog/<?= $row['image_path'] ?>" alt="<?= $row['name_product'] ?>">
              </div>
              <div class="text-card">


                <p class="name-card"><?= $row['name_product'] ?></p>
                <p class="new-price"><?= $row['price_product'] ?> ₽</p>
                <form action="/php/add-to-cart.php" method="POST">
                  <input type="hidden" name="id" value="<?= $row['id_product'] ?>">
                  <input type="hidden" name="name" value="<?= $row['name_product'] ?>">
                  <input type="hidden" name="image" value="<?= $row['image_path'] ?>">
                  <input type="hidden" name="price" value="<?= $row['price_product'] ?>">
                  <input type="hidden" name="count" value="<?= $row['count_product'] ?>">
                  <?php
                  // Получаем цвета
                  $sql = "SELECT color.name_color, color.id_color, product_color.id_product, product_color.id_color
            FROM product_color
            JOIN color ON product_color.id_color = color.id_color
            WHERE product_color.id_product = $id";
                  $resultColor = mysqli_query($link, $sql);
                  ?>
                  <label for="color">Цвет</label>
                  <select name="color" id="color">
                    <?php while ($rowColor = mysqli_fetch_array($resultColor)): ?>
                      <option value="<?= $rowColor['id_color'] ?>"><?= $rowColor['name_color'] ?></option>
                    <?php endwhile; ?>
                  </select>
                  <?php
                  // Получаем цвета
                  $sql = "SELECT memory.name_memory, memory.id_memory, product_memory.id_product, product_memory.id_memory
            FROM product_memory
            JOIN memory ON product_memory.id_memory = memory.id_memory
            WHERE product_memory.id_product = $id";
                  $resultMemeory = mysqli_query($link, $sql);
                  ?>
                  <label for="memory">Память</label>
                  <select name="memory" id="memory">
                    <?php while ($rowMemory = mysqli_fetch_array($resultMemeory)): ?>
                      <option value="<?= $rowMemory['id_memory'] ?>"><?= $rowMemory['name_memory'] ?></option>
                    <?php endwhile; ?>
                  </select>
                  <div class="block-button">
                    <button class="card-button buy">Купить</button>
                </form>
              </div>
              <p class="description-card"><?= $row['description'] ?></p>
            </div>
      </div>
    </div>
<?php
          endwhile;
        }
?>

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