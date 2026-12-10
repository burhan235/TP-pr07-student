<?php
declare(strict_types=1);
final class CatalogController {
    public function __construct(private View $view) {}
    public function index(): void {
        // Временный массив: полноценная модель каталога появится в следующей работе.
        $items = [ ['id'=>1,'name'=>'Практикум PHP','price'=>790], ['id'=>2,'name'=>'Основы веб-разработки','price'=>950], ['id'=>3,'name'=>'Архитектура ПО','price'=>1200] ];
        $this->view->render('catalog', ['title'=>'Каталог', 'items'=>$items]);
    }
}
