<?php

namespace App\Human;

class Student
{
    private static int $count = 0;
    private string $name;
    private array $subjects = [];

    public function __construct(string $name)
    {
        $this->name = $name;
        self::$count++;
    }

    public function enroll(string $subject): void
    {
        if (!in_array($subject, $this->subjects, true)) {
            $this->subjects[] = $subject;
        }
    }

    public function getInfo(): string
    {
        return $this->name . ' — ' . implode(', ', $this->subjects);
    }

    public static function getCount(): int
    {
        return self::$count;
    }
}
