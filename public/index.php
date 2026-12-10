<?php
declare(strict_types=1);
$root = dirname(__DIR__);
foreach (['Model/Page','Core/Router','Core/View','Controller/HomeController','Controller/CatalogController','Controller/ErrorController'] as $class) {
    require_once $root . '/src/' . $class . '.php';
}
try {
    $page = new Page($root . '/data/pages.json');
    $view = new View($root . '/views', ['store'=>$page->data()['store_name']]);
    $router = new Router($root . '/data/routes.csv');
    $controllers = ['HomeController'=>new HomeController($view,$page), 'CatalogController'=>new CatalogController($view), 'ErrorController'=>new ErrorController($view)];
    [$controller,$action] = $router->resolve($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
    if (!isset($controllers[$controller]) || !is_callable([$controllers[$controller],$action])) {
        $controllers['ErrorController']->notFound();
    } else { $controllers[$controller]->$action(); }
} catch (Throwable $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo 'Не удалось загрузить приложение. Проверьте файлы данных.';
}
