<?php

require 'vendor/autoload.php';

use App\MagicClass;

use App\Point;
use App\Vector;

// вспомогательная функция для подписей
function title($text)
{
    echo PHP_EOL . '--- ' . $text . ' ---' . PHP_EOL;
}

title('создаём объект');
$obj = new MagicClass();

title('вызываем несуществующий метод');
$obj->anyMethod();

title('вызываем несуществующий статический метод');
MagicClass::anyStaticMethod();

title('читаем несуществующее свойство');
$obj->name;

title('пишем в несуществующее свойство');
$obj->name = 'test';

title('проверяем свойство через isset');
isset($obj->name);

title('удаляем свойство через unset');
unset($obj->name);

title('используем объект как строку');
echo $obj . PHP_EOL;

title('вызываем объект как функцию');
$obj();

title('serialize вызывает __sleep');
$str = serialize($obj);

title('unserialize вызывает __wakeup');
$obj2 = unserialize($str);

title('клонируем объект');
$copy = clone $obj;

title('var_export и eval вызывают __set_state');
eval('$restored = ' . var_export($obj, true) . ';');

title('var_dump вызывает __debugInfo');
var_dump($obj);

title('удаляем клон, вызывается __destruct');
$copy = null;

title('геометрия: создаём точку и векторы');
$t1 = new Point(2, 3);
$v1 = new Vector(3, 4);
$v2 = new Vector(0, 0);
$v3 = new Vector(-4, 3);

title('длины векторов');
echo 'V1: ' . $v1->getLength() . PHP_EOL;
echo 'V2: ' . $v2->getLength() . PHP_EOL;
echo 'V3: ' . $v3->getLength() . PHP_EOL;

title('проверка на нулевой вектор');
echo 'V1 нулевой: ' . ($v1->isZero() ? 'да' : 'нет') . PHP_EOL;
echo 'V2 нулевой: ' . ($v2->isZero() ? 'да' : 'нет') . PHP_EOL;

title('проверка перпендикулярности V3 и V1');
echo 'V3 перпендикулярен V1: ' . ($v3->isPerpendicular($v1) ? 'да' : 'нет') . PHP_EOL;

title('переносим T1 на вектор V1');
echo 'T1 до: (' . $t1->getX() . ', ' . $t1->getY() . ')' . PHP_EOL;
$t1->moveX($v1->getX());
$t1->moveY($v1->getY());
echo 'T1 после: (' . $t1->getX() . ', ' . $t1->getY() . ')' . PHP_EOL;

title('конец скрипта, остальные объекты удалятся сами');
