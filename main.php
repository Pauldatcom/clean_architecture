<?php

declare(strict_types=1);

require __DIR__ . '/Option.php';
require __DIR__ . '/Car.php';
require __DIR__ . '/CarFactory.php';

// ─── 1. Sans Factory (instanciation manuelle) ────────────────────────
echo "=== Sans Factory ===" . PHP_EOL;

$car1 = new Car('Renault Clio', 15000.0);
$car1->addOption(new ABSOption());
$car1->addOption(new SunroofOption());
echo $car1->describe() . PHP_EOL . PHP_EOL;

// ─── 2. Avec Factory ─────────────────────────────────────────────────
echo "=== Avec Factory ===" . PHP_EOL;

$car2 = CarFactory::create('Peugeot 308', 22000.0, ['abs', 'auto', 'sunroof']);
echo $car2->describe() . PHP_EOL . PHP_EOL;

// ─── 3. Voiture sans option ─────────────────────────────────────────
$car3 = CarFactory::create('Dacia Sandero', 12000.0);
echo $car3->describe() . PHP_EOL . PHP_EOL;

// ─── 4. Plusieurs voitures ───────────────────────────────────────────
$cars = [
    CarFactory::create('Citroën C3', 16000.0, ['abs']),
    CarFactory::create('VW Golf', 25000.0, ['auto', 'sunroof']),
    CarFactory::create('Tesla Model 3', 40000.0, ['abs', 'auto', 'sunroof']),
];
foreach ($cars as $i => $c) {
    echo sprintf('--- Voiture #%d ---%s%s%s', $i + 1, PHP_EOL, $c->describe(), PHP_EOL);
}