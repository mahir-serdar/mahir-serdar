<?php
declare(strict_types=1);
require __DIR__ . '/Inventory.php';
use Portfolio\Inventory\{Inventory, Movement};

$cases = [
    [0, Movement::Receipt, 5, 5],
    [5, Movement::Shipment, 5, 0],
    [5, Movement::Shipment, 2, 3],
    [5, Movement::ReturnToStock, 2, 7],
    [2, Movement::Shipment, 3, DomainException::class],
    [-1, Movement::Receipt, 1, InvalidArgumentException::class],
    [2, Movement::Receipt, 0, InvalidArgumentException::class],
    [2, Movement::Shipment, -1, InvalidArgumentException::class],
    [PHP_INT_MAX, Movement::Receipt, 1, OverflowException::class],
];
foreach ($cases as [$stock, $movement, $quantity, $expected]) {
    try {
        $actual = Inventory::apply($stock, $movement, $quantity);
    } catch (Throwable $error) {
        $actual = $error::class;
    }
    if ($actual !== $expected) {
        throw new RuntimeException('Unexpected inventory result.');
    }
}
echo count($cases) . " inventory cases passed.\n";
