# Практическая работа №8 — PHP MVC: модели каталога и источник данных

Продолжение ПР №7. Сохранены главная страница, маршруты, общий layout и логотип. Для сдачи используется отдельная ветка `practice-08` репозитория ПР №7; этот архив — полная рабочая копия для переноса в ветку без изменения main.

## Запуск
PHP 8.1+; из корня проекта:
```sh
php -S localhost:8000 -t public
```
Открыть http://localhost:8000. Composer и СУБД не нужны. Проверки: `php tests/check.php`.

## Архитектура
`public/index.php → Router → CatalogController → ProductRepository → JSON → Product/Category → CatalogController → View → HTML`.
Репозиторий получает пути к файлам, читает JSON и создаёт модели. Контроллер получает репозиторий в конструкторе, передаёт фильтр и сортировку, затем готовую коллекцию в View. View не читает JSON. Product содержит id, name, price, category и stock; форматирует цену. Пространства имён App\Controller, App\Model, App\Repository, App\Core; загрузка через spl_autoload_register. Исходные данные ПР 7 и 8 сохранены в dataset; рабочие копии в data.

## Маршруты
| URL | Контроллер | View |
|---|---|---|
| / | HomeController::index | home |
| /about | HomeController::about | about |
| /catalog | CatalogController::index | catalog |
| /product/1 | CatalogController::show | product |
| /product/999, /missing | ErrorController::notFound | 404 |

## Проверки
- /catalog: 24 товара, 4 категории, включая товары без остатка.
- /catalog?category=1&sort=price: 6 книг, цены по возрастанию.
- /catalog?category=99&sort=name: пустое состояние, без ошибок.
- /catalog?sort=price_desc: цены по убыванию.
- /product/1: Продукт 1, 570 ₽, Курсы, остаток 3.
- /product/999: HTTP 404.
- tests/check.php читает catalog_cases.csv и проверяет минимальные количества, пустой результат и дополнительные сценарии.

## Этапы
1. Добавление dataset и рабочих JSON/CSV.
2. Модели и репозиторий.
3. Autoload, пространства имён, Router и контроллеры.
4. Представления и CSS.
5. Проверки и документация.
