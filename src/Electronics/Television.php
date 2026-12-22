<?php

namespace App\Electronics;

class Television
{
    private static array $channels = [1 => 'Новости', 2 => 'Спорт', 3 => 'Кино'];
    private string $brand;
    private int $channel = 1;

    public function __construct(string $brand)
    {
        $this->brand = $brand;
    }

    public function switchChannel(int $number): void
    {
        if (!isset(self::$channels[$number])) {
            throw new \InvalidArgumentException('Такого канала нет.');
        }

        $this->channel = $number;
    }

    public function getInfo(): string
    {
        return $this->brand . ' — канал «' . self::$channels[$this->channel] . '»';
    }

    public static function getChannels(): array
    {
        return self::$channels;
    }
}
