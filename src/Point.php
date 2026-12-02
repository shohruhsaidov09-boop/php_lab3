<?php

namespace App;

class Point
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

    // сдвигает точку по оси X
    public function moveX(float $dx): void
    {
        $this->x += $dx;
    }

    // сдвигает точку по оси Y
    public function moveY(float $dy): void
    {
        $this->y += $dy;
    }
}