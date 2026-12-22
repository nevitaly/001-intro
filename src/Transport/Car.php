<?php

namespace App\Transport;

class Car
{
    private static int $totalDistance = 0;
    private string $model;
    private int $mileage = 0;

    public function __construct(string $model)
    {
        $this->model = $model;
    }

    public function drive(int $kilometers): void
    {
        if ($kilometers < 0) {
            throw new \InvalidArgumentException('Расстояние не может быть отрицательным.');
        }

        $this->mileage += $kilometers;
        self::$totalDistance += $kilometers;
    }

    public function getInfo(): string
    {
        return "{$this->model} — пробег {$this->mileage} км";
    }

    public static function getTotalDistance(): int
    {
        return self::$totalDistance;
    }
}
