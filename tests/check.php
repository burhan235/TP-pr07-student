<?php
declare(strict_types=1);
require_once __DIR__.'/../src/Core/Router.php';
require_once __DIR__.'/../src/Model/Page.php';
$r = new Router(__DIR__.'/../data/routes.csv');
$cases = ['/' => ['HomeController','index'], '/catalog'=>['CatalogController','index'], '/about'=>['HomeController','about'], '/missing'=>['ErrorController','notFound'], '/unknown'=>['ErrorController','notFound'], '/catalog?test=1'=>['CatalogController','index']];
$passed=0;
foreach ($cases as $path=>$expected) { $ok=$r->resolve('GET',$path)===$expected; echo ($ok?'PASS ':'FAIL ').$path.PHP_EOL; $passed+=(int)$ok; }
$ok=(new Page(__DIR__.'/../data/pages.json'))->data()['store_name']==='Учебный магазин'; echo ($ok?'PASS':'FAIL').' pages.json'.PHP_EOL; $passed+=(int)$ok;
echo "$passed/7 tests passed
"; exit($passed===7?0:1);
