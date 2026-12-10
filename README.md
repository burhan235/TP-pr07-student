# Практическая работа №7 — PHP MVC интернет-магазин

Учебный магазин: PHP 8.1+, HTML, CSS, CSV, JSON. Без базы данных и фреймворка.

## Запуск
Из корня проекта: `php -S localhost:8000 -t public`.
Открыть http://localhost:8000. Остановка: Ctrl+C. Проверка: `php tests/check.php` в другом терминале.

## Данные и структура
- `dataset/` — неизменённые исходные файлы.
- `data/routes.csv` — таблица маршрутов, читается Router через fgetcsv.
- `data/pages.json` — название магазина, описание, преимущества; читает Page.
- `public/assets/shop-logo.svg` — исходный логотип.
- `public/index.php` — единая точка входа, подключение классов и передача зависимостей.
- `src/Core/Router.php` — выбор контроллера и метода, без HTML.
- `src/Core/View.php` — render, безопасный вывод e().
- `src/Model/Page.php` — чтение JSON.
- `src/Controller/` — подготовка данных и выбор шаблона.
- `views/` — HTML и общий layout, без чтения JSON и маршрутизации.
- `tests/check.php` — проверка маршрутов и модели.

## Маршруты
| Метод и путь | Контроллер | Представление | HTTP |
|---|---|---|---|
| GET / | HomeController::index | home.php | 200 |
| GET /catalog | CatalogController::index | catalog.php | 200 |
| GET /about | HomeController::about | about.php | 200 |
| GET /missing | ErrorController::notFound | 404.php | 404 |
| GET /unknown | ErrorController::notFound | 404.php | 404 |

## Архитектура
Запрос → index.php → Router → Controller → Model (при необходимости) → View → HTML.
Конструктор Router получает путь к таблице маршрутов, контроллеры получают View, HomeController дополнительно получает Page. Router возвращает пару контроллер/метод; HTTP 404 устанавливает ErrorController. View получает подготовленные данные и использует общий layout. Три товара — демонстрационный массив, как предусмотрено заданием; цены условные.

## Проверка
Открыть все адреса из таблицы, проверить ссылки и логотип. Для HTTP-статуса выполнить `curl -i http://localhost:8000/missing`. Проверить неизвестный адрес и отсутствие PHP warnings. Запустить `php tests/check.php` (7 тестов). GitHub Pages не выполняет PHP.

## Этапы Git
1. Исходные данные.
2. Точка входа и маршрутизатор (public/index.php и src/Core/Router.php).
3. Модель и контроллеры (src/Model, src/Controller).
4. View, шаблоны, CSS и логотип.
5. Документация и тесты.
