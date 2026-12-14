<?php
declare(strict_types=1);

namespace Portfolio\Inventory;

enum Movement: string
{
    case Receipt = 'receipt';
    case Shipment = 'shipment';
    case ReturnToStock = 'return_to_stock';
}

final class Inventory
{
    public static function apply(int $available, Movement $movement, int $quantity): int
    {
        if ($available < 0 || $quantity <= 0) {
            throw new \InvalidArgumentException('Invalid stock or quantity.');
        }
        if ($movement === Movement::Shipment) {
            if ($quantity > $available) {
                throw new \DomainException('Insufficient stock.');
            }
            return $available - $quantity;
        }
        if ($quantity > PHP_INT_MAX - $available) {
            throw new \OverflowException('Stock exceeds integer range.');
        }
        return $available + $quantity;
    }
}
