<?php

namespace App;

class MagicClass
{
    // вызывается при создании объекта
    public function __construct()
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при удалении объекта
    public function __destruct()
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при вызове недоступного метода
    public function __call($name, $arguments)
    {
        echo __METHOD__ . PHP_EOL;
    }

    // то же самое, но для статического метода
    public static function __callStatic($name, $arguments)
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при чтении недоступного свойства
    public function __get($name)
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при записи в недоступное свойство
    public function __set($name, $value)
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при isset или empty для недоступного свойства
    public function __isset($name)
    {
        echo __METHOD__ . PHP_EOL;
        return false;
    }

    // вызывается при unset для недоступного свойства
    public function __unset($name)
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается перед serialize
    public function __sleep()
    {
        echo __METHOD__ . PHP_EOL;
        return [];
    }

    // вызывается после unserialize
    public function __wakeup()
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается когда объект используют как строку
    public function __toString()
    {
        return __METHOD__;
    }

    // вызывается когда объект вызывают как функцию
    public function __invoke()
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при var_export
    public static function __set_state($properties)
    {
        echo __METHOD__ . PHP_EOL;
        return new self();
    }

    // вызывается при клонировании объекта
    public function __clone()
    {
        echo __METHOD__ . PHP_EOL;
    }

    // вызывается при var_dump
    public function __debugInfo()
    {
        echo __METHOD__ . PHP_EOL;
        return [];
    }
}
