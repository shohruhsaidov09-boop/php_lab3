<?php

require 'vendor/autoload.php';

use App\MagicClass;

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

title('конец скрипта, остальные объекты удалятся сами');
