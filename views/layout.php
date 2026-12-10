<!doctype html>
<html lang="ru"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> — <?= e($store) ?></title><link rel="stylesheet" href="/styles.css"></head>
<body><header><div class="container bar"><a class="brand" href="/"><?= e($store) ?></a><nav aria-label="Основная навигация"><a href="/">Главная</a><a href="/catalog">Каталог</a><a href="/about">О магазине</a></nav></div></header>
<main class="container"><?= $content ?></main><footer class="container">ТРПО / Практическая работа №8 · PHP MVC</footer></body></html>
