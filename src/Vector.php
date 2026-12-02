<?php

namespace App;

class Vector
{
    private $x;
    private $y;

    public function __construct(float $x, float $y)
    {
        $this->x = $x;
        $this->y = $y;
    }

    public function getX(): float
    {
        return $this->x;
    }

    public function getY(): float
    {
        return $this->y;
    }

    // длина по формуле корня из x в квадрате плюс y в квадрате
    public function getLength(): float
    {
        return sqrt($this->x ** 2 + $this->y ** 2);
    }

    // вектор нулевой, если обе координаты равны нулю
    public function isZero(): bool
    {
        return $this->x == 0 && $this->y == 0;
    }

    // векторы перпендикулярны, если их скалярное произведение равно нулю
    public function isPerpendicular(Vector $other): bool
    {
        $dot = $this->x * $other->getX() + $this->y * $other->getY();
        return abs($dot) < 0.000001;
    }
}