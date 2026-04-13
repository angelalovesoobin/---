-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Апр 22 2022 г., 23:46
-- Версия сервера: 10.3.13-MariaDB-log
-- Версия PHP: 7.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `playbill`
--

-- --------------------------------------------------------

--
-- Структура таблицы `comment`
--

CREATE TABLE `comment` (
  `id` int(11) NOT NULL,
  `text` text NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_view` int(11) NOT NULL,
  `date_published` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `comment`
--

INSERT INTO `comment` (`id`, `text`, `id_user`, `id_view`, `date_published`) VALUES
(1, '123', 3, 1, '2022-04-09 19:28:45'),
(2, '321', 3, 1, '2022-04-09 19:28:50'),
(3, '1211221', 3, 1, '2022-04-09 19:31:06'),
(4, 'asdasd', 3, 1, '2022-04-09 19:53:35'),
(5, 'test', 3, 2, '2022-04-10 00:14:42'),
(6, 'Lorem ipsum dolor sit amet, consectetur adipisicing elit. Voluptatum iste voluptatem omnis ipsum minima possimus facilis quae eos quibusdam necessitatibus, in, natus ut quisquam sed, incidunt corrupti quod similique. Temporibus, obcaecati? Nobis, asperiores. Aspernatur corrupti vero dolore dignissimos expedita dolorem exercitationem, ut aut quod asperiores deleniti modi. Et magnam excepturi sit quas commodi officiis voluptatibus, adipisci, incidunt placeat nemo corrupti nulla quidem atque nesciunt? Fuga molestias recusandae ipsam reiciendis illo temporibus rerum voluptatem at, soluta non nemo earum iste tempora!', 3, 1, '2022-04-10 13:51:16'),
(7, '1 comment', 3, 3, '2022-04-10 19:07:21'),
(8, 'А вот ещё 1 комментарий', 3, 3, '2022-04-10 21:05:43'),
(9, 'Оставляем комментарий', 3, 1, '2022-04-22 15:47:25');

-- --------------------------------------------------------

--
-- Структура таблицы `dislike_comment`
--

CREATE TABLE `dislike_comment` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_comment` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `genre`
--

CREATE TABLE `genre` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Структура таблицы `hall`
--

CREATE TABLE `hall` (
  `id` int(11) NOT NULL,
  `id_theatre` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `max_people` int(11) NOT NULL,
  `description` text NOT NULL,
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `hall`
--

INSERT INTO `hall` (`id`, `id_theatre`, `name`, `max_people`, `description`, `photo`) VALUES
(1, 3, 'Зал Римского корсакого', 1234, 'флдовлоывфд', 'uploads/1650659826_photo.jpg'),
(2, 3, 'Зал Петра чайковского в мариинском театре', 3423, 'фоволфы', 'uploads/1650659811_photo.jpg'),
(3, 4, 'Новый зал', 123, 'фджвлдфжлвыждфывл', 'uploads/1650629403_photo.png'),
(4, 4, 'Тестирование фотографии', 1234, 'лыдваовыжа', 'uploads/1650220612_hall.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `like_comment`
--

CREATE TABLE `like_comment` (
  `id` int(11) NOT NULL,
  `id_comment` int(11) NOT NULL,
  `id_user` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `like_comment`
--

INSERT INTO `like_comment` (`id`, `id_comment`, `id_user`) VALUES
(63, 6, 3),
(71, 5, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `representation`
--

CREATE TABLE `representation` (
  `id` int(11) NOT NULL,
  `id_hall` int(11) NOT NULL,
  `id_view` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `price` varchar(255) NOT NULL,
  `current_amount_bilets` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `representation`
--

INSERT INTO `representation` (`id`, `id_hall`, `id_view`, `date`, `price`, `current_amount_bilets`) VALUES
(1, 1, 1, '2022-02-13 18:38:00', '2234', 1230),
(2, 1, 1, '2022-02-13 21:24:00', '4232', 1234),
(3, 3, 5, '2022-03-17 17:24:00', '1231231', 123),
(4, 2, 5, '2022-04-23 15:53:00', '2314', 0);

-- --------------------------------------------------------

--
-- Структура таблицы `theatre`
--

CREATE TABLE `theatre` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `adress` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `theatre`
--

INSERT INTO `theatre` (`id`, `name`, `photo`, `adress`, `description`) VALUES
(3, 'Мариинский театр2', 'uploads/1647436945_photo.png', 'ул.Пушкина д.123', 'Lorem ipsum dolor sit amet consectetur, adipisicing elit. Mollitia neque eos ipsa incidunt praesentium earum ullam ipsum voluptates magni ipsam ex distinctio velit animi aliquam quod, ratione esse error. Dolore vel nobis error excepturi.'),
(4, 'Новый театр 123', 'uploads/1647440383_photo.png', 'Луночарского 821', 'фывфывывывыв');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `mail` varchar(255) NOT NULL,
  `admin` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `username`, `password`, `mail`, `admin`) VALUES
(1, 'test', '202cb962ac59075b964b07152d234b70', 'asd@mail.cye', 0),
(2, 'test1', '202cb962ac59075b964b07152d234b70', 'asd1@mail.cye', 0),
(3, 'admin', '202cb962ac59075b964b07152d234b70', 'admin@admin.ru', 1),
(4, 'test321', '202cb962ac59075b964b07152d234b70', 'test@mail.com', 0);

-- --------------------------------------------------------

--
-- Структура таблицы `view`
--

CREATE TABLE `view` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `photo` varchar(255) NOT NULL,
  `genre` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `view`
--

INSERT INTO `view` (`id`, `name`, `description`, `photo`, `genre`) VALUES
(1, 'Лебединое озеро', 'лыовадва', 'uploads/1644749381_photo.jpg', 'Драма'),
(2, 'Щелкунчик', 'фджывлыдв', 'uploads/1644754789_photo.jpg', 'Комедия'),
(3, 'Танец с саблями', 'дыладвжла', 'uploads/1644765854_photo.jpg', 'Мелодрамма'),
(4, 'тестовое', 'дфжвлждывж', 'uploads/1644766392_photo.jpg', 'Тестовый'),
(5, 'новое представление', 'Идеёт только в новом зале', 'uploads/1647440650_photo.png', 'Жанр');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `comment`
--
ALTER TABLE `comment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `comment_ibfk_2` (`id_view`);

--
-- Индексы таблицы `dislike_comment`
--
ALTER TABLE `dislike_comment`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `hall`
--
ALTER TABLE `hall`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_theatre` (`id_theatre`);

--
-- Индексы таблицы `like_comment`
--
ALTER TABLE `like_comment`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `representation`
--
ALTER TABLE `representation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_hall` (`id_hall`),
  ADD KEY `id_view` (`id_view`);

--
-- Индексы таблицы `theatre`
--
ALTER TABLE `theatre`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `view`
--
ALTER TABLE `view`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `comment`
--
ALTER TABLE `comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT для таблицы `dislike_comment`
--
ALTER TABLE `dislike_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `genre`
--
ALTER TABLE `genre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `hall`
--
ALTER TABLE `hall`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `like_comment`
--
ALTER TABLE `like_comment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT для таблицы `representation`
--
ALTER TABLE `representation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `theatre`
--
ALTER TABLE `theatre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `view`
--
ALTER TABLE `view`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `comment`
--
ALTER TABLE `comment`
  ADD CONSTRAINT `comment_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `comment_ibfk_2` FOREIGN KEY (`id_view`) REFERENCES `view` (`id`);

--
-- Ограничения внешнего ключа таблицы `hall`
--
ALTER TABLE `hall`
  ADD CONSTRAINT `hall_ibfk_1` FOREIGN KEY (`id_theatre`) REFERENCES `theatre` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `representation`
--
ALTER TABLE `representation`
  ADD CONSTRAINT `representation_ibfk_1` FOREIGN KEY (`id_hall`) REFERENCES `hall` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `representation_ibfk_2` FOREIGN KEY (`id_view`) REFERENCES `view` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
