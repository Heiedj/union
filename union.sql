-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost:8889
-- Время создания: Июл 08 2025 г., 09:58
-- Версия сервера: 8.0.35
-- Версия PHP: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `union`
--

-- --------------------------------------------------------

--
-- Структура таблицы `category`
--

CREATE TABLE `category` (
  `id_category` int NOT NULL,
  `name_category` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `name_category_en` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `category`
--

INSERT INTO `category` (`id_category`, `name_category`, `name_category_en`) VALUES
(1, 'Компьютеры', 'pc'),
(2, 'Смартфоны', 'phone'),
(3, 'Планшеты', 'pad'),
(4, 'Аксессуары ', 'accessories');

-- --------------------------------------------------------

--
-- Структура таблицы `color`
--

CREATE TABLE `color` (
  `id_color` int NOT NULL,
  `name_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `color`
--

INSERT INTO `color` (`id_color`, `name_color`) VALUES
(1, 'Белый'),
(2, 'Черный'),
(3, 'Синий'),
(4, 'Красный'),
(5, 'Желтый'),
(6, 'Зеленый');

-- --------------------------------------------------------

--
-- Структура таблицы `memory`
--

CREATE TABLE `memory` (
  `id_memory` int NOT NULL,
  `name_memory` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `memory`
--

INSERT INTO `memory` (`id_memory`, `name_memory`) VALUES
(1, '32 ГБ'),
(2, '64 ГБ'),
(3, '128 ГБ'),
(4, '256 ГБ'),
(5, '512 ГБ'),
(6, '1 ТБ');

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `order_id` int NOT NULL,
  `user_id` int NOT NULL,
  `user_tel` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `product_id` text COLLATE utf8mb4_general_ci NOT NULL,
  `order_products` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `order_count` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `order_price` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `order_color` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `order_memory` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`order_id`, `user_id`, `user_tel`, `address`, `product_id`, `order_products`, `order_count`, `order_price`, `order_color`, `order_memory`, `status`) VALUES
(16, 7, '+7 (323) 223-', 'e3e2', '1750317802', 'Apple MacBook Air 13.6\"', '2', '86980', 'Белый', '256 ГБ', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `product`
--

CREATE TABLE `product` (
  `id_product` int NOT NULL,
  `name_product` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `price_product` int NOT NULL,
  `count_product` int NOT NULL,
  `category_product` int NOT NULL,
  `description` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `product`
--

INSERT INTO `product` (`id_product`, `name_product`, `price_product`, `count_product`, `category_product`, `description`) VALUES
(19, 'Xiaomi Redmi A5', 5950, 601, 2, 'Двойная камера 32 МП с искусственным интеллектом обеспечивает детализированные и четкие снимки. Благодаря совершенно новому водяному знаку камеры вы получите еще больше уникальных фотографий. Redmi A5 оснащен увеличенным сенсором, который обеспечивает на 18% больший охват света и позволяет делать потрясающие фотографии при слабом освещении и даже ночью. Фронтальная 8 МП камера с улучшенной подсветкой гарантирует качественные селфи даже при недостаточном освещении.'),
(20, 'Samsung Galaxy A06', 9280, 34, 2, 'Расширьте возможности благодаря большому экрану Galaxy A06 диагональю 6,7 дюйма. Теперь просматривать контент стало еще удобнее благодаря плавной прокрутке с частотой 60 Гц и дисплею с U-вырезом и TFT-матрицей.Новый Galaxy A06 получил повышенный уровень комфорта благодаря уменьшенному с 8,8 мм до 8,0 мм корпусу. А классические цвета смартфонов подчеркнут вашу индивидуальность. Galaxy A06 доступен в черном, золотом, светло-зеленом и голубом цвете.Откройте для себя возможности камеры Galaxy A06 с разрешением 50 МП. Создавайте фотографии потрясающего качества с помощью камеры с датчиком глубины 2 МП — она придаст изображению дополнительный объем. А фронтальная камера 8 МП обеспечит безупречную четкость ваших снимков.'),
(21, 'Apple iPhone 13', 40980, 44, 2, 'Ночной режим автоматически регулирует параметры съёмки. Даже при слабом освещении получаются яркие, чёткие фотографии с невероятно насыщенными цветами.\r\nРежим «Портрет» художественно размывает фон, чтобы привлечь больше внимания к объекту съёмки. Шесть эффектов освещения откроют широкий простор для творчества.\r\nТеперь режим Smart HDR 4 распознаёт до четырёх людей в кадре и оптимизирует контрастность, освещение и даже тон кожи индиви­дуально. С ним каждый будет выглядеть наилучшим образом.Фотографи­ческие стили усиливают и приглушают цвета, сохраняя оттенок кожи естественным. Фотографические стили позволяют сделать ваши фото более вырази­тель­ными. Но, в отличие от фильтров, стили применяются индивидуально для каждой области фотографии, не изменяя тон кожи людей.'),
(22, 'Apple iPhone 16 Pro Max', 103480, 65, 2, 'iPhone 16 Pro Max — мощность, безопасность, простор. Еще больше возможностей в управлении камерой, разрешение 4K со скоростью 120 кадров в секунду с поддержкой Dolby Vision, 4 микрофона студийного качества, самые тонкие рамки, увеличенный до 6.9 дюймов дисплей, совершенно новый чип A18 Pro и еще больше автономной работы.Серия iPhone 16 Pro Max оснащена прочной и легкой рамой с элементами титана 5-го класса. Титан обладает одним из самых высоких показателей соотношения прочности к весу среди всех металлов, что делает эти модели невероятно прочными и впечатляюще легкими. Дисплей покрыт стеклом Ceramic Shield, которое в два раза прочнее, чем любое другое стекло для смартфонов. iPhone 16 Pro Max представлен в четырех потрясающих цветах, включая новый — Desert Titanium.'),
(23, 'Xiaomi Redmi Note 14S', 17250, 96, 2, 'Камера с разрешением 200 МП и двойной стабилизацией (OIS+EIS) делает каждый снимок четким, даже если ваши руки дрожат от восторга. Технология Super QPD мгновенно наводит резкость, а интеллектуальные алгоритмы доводят изображение до совершенства – теперь профессиональные кадры создаются в одно касание. Обработка, цветопередача, глубина детализации – процессор работает так, будто знает, какой кадр вы хотите получить. Просто наведите камеру и нажмите кнопку. Остальное он сделает за вас.'),
(24, 'Apple MacBook Air 13\" Late 2020', 59580, 24, 1, 'С появлением чипа Apple M1 МакБук Эйр самый тонкий и лёгкий ноутбук полностью преобразился. Центральный процессор теперь работает до 3,5 раза быстрее. Графический — до 5 раз. А благодаря передовой системе Neural Engine скорость машинного обучения возросла до 9 раз. Новый MacBook Air работает без подзарядки дольше, чем предыдущие модели. И совсем не шумит, потому что у него нет вентилятора. Мощность ещё никогда не была такой компактной.Встречайте. Apple M1 первый чип, разработанный специально для Mac. Поразительно, но система на чипе Apple M1 вмещает 16 миллиардов транзис­торов и объединяет центральный и графи­ческий процессоры, систему Neural Engine, контроллеры ввода-вывода и множество других компонентов. Чип Apple M1 позволяет использовать на Mac уникальные технологии и обеспечивает невероятную производи­тельность в сочетании с лучшей в отрасли энергоэффективностью. Это не просто ещё один шаг для Mac — это принципиально новый уровень возможностей.'),
(25, 'Apple MacBook Air 13.6\"', 76980, 87, 1, 'MacBook Air 2022 года можно назвать одним из крупнейших обновлений линейки за всю историю. Он полностью изменился внешне, получил более новый и мощный процессор M2, улучшенную веб-камеру, квадрофонические динамики объёмного звучания, разъём MagSafe 3 и более новую клавиатуру, при этом вес ноутбука составляет всего 1240 граммов, а корпус, как и прежде, сделан из приятного алюминия. Процессор M2 получил более мощную графику, даже в сравнении с M1. Прирост графической производительности увеличился на треть, а в сравнении с интегрированной графикой MacBook на Intel он кажется фантастическим. В сочетании с высокоскоростной объединённой памятью и быстрыми SSD, MacBook Air обеспечивает впечатляющую мощность во всех сценариях. Прирост вычислительной мощности составляет 18%, но во многих задачах более новый М2 опережает M1 в полтора раза, а при кодировании видео в формате ProRes разница составляет внушительные 300%.'),
(26, 'Apple MacBook Air 13.6\"', 86980, 46, 1, 'Mac Book Air отлично подходит и для работы, и для игр, а чип M3 расширяет возможности самого популярного в мире ноутбука. Благодаря аккумулятору, работающему до 18 часов, вы можете взять с собой сверхпортативный MacBook Air куда угодно и с легкостью справиться с любыми задачами.Сверхлегкий, толщиной менее полдюйма MacBook Air легко впишется в вашу жизнь. Создан с заботой о планете и на 50 процентов изготовлен из переработанных материалов.\r\n13-дюймовая модель — идеальный портативный ноутбук, а 15-дюймовая модель с большей диагональю экрана для многозадачности.\r\nЧетыре великолепных цвета и к каждому из них прилагается соответствующий по цвету зарядный кабель MagSafe.');

-- --------------------------------------------------------

--
-- Структура таблицы `product_color`
--

CREATE TABLE `product_color` (
  `id` int NOT NULL,
  `id_product` int NOT NULL,
  `id_color` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `product_color`
--

INSERT INTO `product_color` (`id`, `id_product`, `id_color`) VALUES
(58, 19, 4),
(55, 20, 1),
(56, 20, 2),
(57, 20, 3),
(59, 21, 1),
(60, 21, 2),
(61, 21, 3),
(62, 21, 4),
(63, 21, 6),
(64, 22, 1),
(65, 22, 2),
(66, 22, 5),
(67, 23, 2),
(68, 23, 3),
(69, 24, 1),
(70, 24, 2),
(71, 24, 5),
(72, 25, 1),
(73, 25, 2),
(74, 25, 3),
(75, 26, 1),
(76, 26, 2),
(77, 26, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `product_images`
--

CREATE TABLE `product_images` (
  `id_images` int NOT NULL,
  `product_id` int NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `product_images`
--

INSERT INTO `product_images` (`id_images`, `product_id`, `image_path`) VALUES
(26, 20, 'sfdg (1).png'),
(27, 19, 'cghvjk (1).png'),
(28, 21, 'rwa (1).png'),
(29, 22, 'iphone16promax (1).png'),
(30, 23, 'ewrwe (1).png'),
(31, 24, 'weq-Photoroom.png'),
(32, 25, 'ewr-Photoroom.png'),
(33, 26, '32432-Photoroom.png');

-- --------------------------------------------------------

--
-- Структура таблицы `product_memory`
--

CREATE TABLE `product_memory` (
  `id` int NOT NULL,
  `id_product` int NOT NULL,
  `id_memory` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `product_memory`
--

INSERT INTO `product_memory` (`id`, `id_product`, `id_memory`) VALUES
(42, 19, 2),
(43, 19, 3),
(44, 19, 4),
(40, 20, 2),
(41, 20, 3),
(45, 21, 3),
(46, 21, 4),
(47, 21, 5),
(48, 22, 4),
(49, 22, 5),
(50, 22, 6),
(51, 23, 3),
(52, 23, 4),
(53, 24, 4),
(54, 25, 4),
(55, 25, 5),
(56, 26, 4),
(57, 26, 5),
(58, 26, 6);

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id`, `name`) VALUES
(1, 'Администратор'),
(2, 'Пользователь');

-- --------------------------------------------------------

--
-- Структура таблицы `status_order`
--

CREATE TABLE `status_order` (
  `id` int NOT NULL,
  `name_status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `status_order`
--

INSERT INTO `status_order` (`id`, `name_status`) VALUES
(1, 'Новый'),
(2, 'В работе'),
(3, 'Доставка'),
(4, 'Выполнен'),
(5, 'Отменен');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `patronymic` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `tel` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `pass` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `name`, `surname`, `patronymic`, `tel`, `email`, `pass`, `address`, `role`) VALUES
(1, 'Админ', '', '', '', 'admin@admin.com', '21232f297a57a5a743894a0e4a801fc3', '', 1),
(5, 'Иван', '', '', '', 'ivan@ivan.com', 'cc57018e0cd61542cac0bc84ed44fa38', '', 2),
(6, 'Вася', 'Петров', 'Павлович', '+7 (331) 431-43-14', 'vasi@vasi.com', '477bbff5691d5543ad308c702cb658fc', 'Ди', 2),
(7, 'РООО', '', '33', '+7 (323) 223-', 'asd@asd', '7815696ecbf1c96e6894b779456d330e', '', 2),
(8, 'pupu', '', '', '', 'pupu1@pupu1', '70e94dd5f03a4dcc81ef57e2e1b8d074', '', 2);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id_category`);

--
-- Индексы таблицы `color`
--
ALTER TABLE `color`
  ADD PRIMARY KEY (`id_color`);

--
-- Индексы таблицы `memory`
--
ALTER TABLE `memory`
  ADD PRIMARY KEY (`id_memory`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`order_id`),
  ADD KEY `user_id` (`user_id`,`status`),
  ADD KEY `status` (`status`);

--
-- Индексы таблицы `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id_product`),
  ADD KEY `category_product` (`category_product`);

--
-- Индексы таблицы `product_color`
--
ALTER TABLE `product_color`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_product` (`id_product`,`id_color`),
  ADD KEY `id_color` (`id_color`);

--
-- Индексы таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id_images`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `product_memory`
--
ALTER TABLE `product_memory`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_product` (`id_product`,`id_memory`),
  ADD KEY `id_memory` (`id_memory`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `status_order`
--
ALTER TABLE `status_order`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role` (`role`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `category`
--
ALTER TABLE `category`
  MODIFY `id_category` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `color`
--
ALTER TABLE `color`
  MODIFY `id_color` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `memory`
--
ALTER TABLE `memory`
  MODIFY `id_memory` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `order_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT для таблицы `product`
--
ALTER TABLE `product`
  MODIFY `id_product` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `product_color`
--
ALTER TABLE `product_color`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT для таблицы `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id_images` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT для таблицы `product_memory`
--
ALTER TABLE `product_memory`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `status_order`
--
ALTER TABLE `status_order`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`status`) REFERENCES `status_order` (`id`);

--
-- Ограничения внешнего ключа таблицы `product`
--
ALTER TABLE `product`
  ADD CONSTRAINT `product_ibfk_1` FOREIGN KEY (`category_product`) REFERENCES `category` (`id_category`);

--
-- Ограничения внешнего ключа таблицы `product_color`
--
ALTER TABLE `product_color`
  ADD CONSTRAINT `product_color_ibfk_1` FOREIGN KEY (`id_color`) REFERENCES `color` (`id_color`),
  ADD CONSTRAINT `product_color_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `product` (`id_product`);

--
-- Ограничения внешнего ключа таблицы `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `product_images_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `product` (`id_product`);

--
-- Ограничения внешнего ключа таблицы `product_memory`
--
ALTER TABLE `product_memory`
  ADD CONSTRAINT `product_memory_ibfk_1` FOREIGN KEY (`id_memory`) REFERENCES `memory` (`id_memory`),
  ADD CONSTRAINT `product_memory_ibfk_2` FOREIGN KEY (`id_product`) REFERENCES `product` (`id_product`);

--
-- Ограничения внешнего ключа таблицы `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role`) REFERENCES `role` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
