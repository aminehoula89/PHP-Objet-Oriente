<?php

require_once 'Bicycle.php';
require_once 'Car.php';

$bicycle = new Bicycle('blue', 1);

echo $bicycle->forward();

var_dump($bicycle);



$car = new Car('green', 4, 'electric');

echo $car->forward();

var_dump($car);

require_once 'Truck.php';

$truck = new Truck('red', 3, 'diesel', 100);

var_dump($truck);

echo $truck->forward();

echo $truck->brake();

echo $truck->isFull();

$truck->setCurrentLoad(100);



echo $truck->isFull();

$truck2 = new Truck('blue', 2, 'electric', 200);

var_dump($truck2);