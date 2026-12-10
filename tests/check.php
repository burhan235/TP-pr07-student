<?php
declare(strict_types=1);
require_once __DIR__.'/../src/autoload.php';
use App\Repository\ProductRepository;
use App\Core\Router;
$r = new ProductRepository(__DIR__.'/../data/products.json',__DIR__.'/../data/categories.json');
$n=0; $fail=0;
function check(bool $ok,string $label): void { global $n,$fail; $n++; if (!$ok) $fail++; echo ($ok?'PASS':'FAIL')." $label\n"; }
$csv=fopen(__DIR__.'/../data/catalog_cases.csv','rb'); fgetcsv($csv,0,';','"','');
while (($row=fgetcsv($csv,0,';','"',''))!==false) { [$case,$cat,$sort,$min]=$row; $items=$r->search($cat===''?null:(int)$cat,$sort); check((int)$min===0?count($items)===0:count($items)>=(int)$min,$case); } fclose($csv);
check(count($r->all())===24,'24 products');
check(count($r->categories())===4,'4 categories');
check(count($r->search(1,'price'))===6,'6 books');
check($r->find(1)?->price===570,'product details');
check($r->find(999)===null,'unknown id');
check($r->find(11)?->available()===false,'zero stock');
$prices=array_column($r->search(null,'price'),'price'); $sorted=$prices; sort($sorted); check($prices===$sorted,'price sorting');
$router=new Router(__DIR__.'/../data/routes.csv'); check($router->resolve('GET','/product/1')===['CatalogController','show',1],'dynamic route');
echo ($n-$fail)."/$n tests passed\n"; exit($fail?1:0);
