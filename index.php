<?php

use App\Electronics\Television;
use App\Human\Student;
use App\Transport\Car;

require __DIR__ . '/autoload.php';

$student = new Student('Анна Иванова');
$student->enroll('PHP');
$student->enroll('Базы данных');
echo $student->getInfo(), PHP_EOL;
echo 'Всего студентов: ', Student::getCount(), PHP_EOL;

$firstCar = new Car('Lada Vesta');
$secondCar = new Car('Kia Rio');
$firstCar->drive(30);
$secondCar->drive(15);
echo $firstCar->getInfo(), PHP_EOL;
echo $secondCar->getInfo(), PHP_EOL;
echo 'Общий пробег машин: ', Car::getTotalDistance(), ' км', PHP_EOL;

$tv = new Television('Samsung');
echo 'Доступные каналы: ', implode(', ', Television::getChannels()), PHP_EOL;
echo $tv->getInfo(), PHP_EOL;
$tv->switchChannel(3);
echo $tv->getInfo(), PHP_EOL;
