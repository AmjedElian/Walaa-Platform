<?php

namespace App\Support;

// TEMPORARY SAMPLE DATA - replaced by database in Phase 2
class SampleData
{
    public static function menuItems(): array
    {
        return [
            ['id' => 1, 'name' => 'Espresso',   'points' => 1, 'icon' => 'coffee',      'color' => 'latte'],
            ['id' => 2, 'name' => 'Americano',  'points' => 1, 'icon' => 'coffee',      'color' => 'honey'],
            ['id' => 3, 'name' => 'Latte',      'points' => 2, 'icon' => 'coffee',      'color' => 'latte'],
            ['id' => 4, 'name' => 'Cappuccino', 'points' => 2, 'icon' => 'coffee',      'color' => 'honey'],
            ['id' => 5, 'name' => 'Iced Mocha', 'points' => 2, 'icon' => 'cup-soda',    'color' => 'rose'],
            ['id' => 6, 'name' => 'Croissant',  'points' => 1, 'icon' => 'cookie',      'color' => 'honey'],
            ['id' => 7, 'name' => 'Cheesecake', 'points' => 2, 'icon' => 'cake',        'color' => 'rose'],
            ['id' => 8, 'name' => 'Water',      'points' => 1, 'icon' => 'glass-water', 'color' => 'matcha'],
        ];
    }

    public static function sampleOrder(): array
    {
        return [
            ['item_id' => 3, 'name' => 'Latte',     'points' => 2, 'qty' => 1],
            ['item_id' => 6, 'name' => 'Croissant', 'points' => 1, 'qty' => 1],
        ];
    }

    public static function rewards(): array
    {
        return [
            ['id' => 1, 'name' => 'Free Latte',       'cost' => 10, 'stock' => null, 'active' => true,  'icon' => 'coffee', 'color' => 'latte'],
            ['id' => 2, 'name' => 'Free Croissant',   'cost' => 8,  'stock' => 24,   'active' => true,  'icon' => 'cookie', 'color' => 'honey'],
            ['id' => 3, 'name' => 'Cheesecake Slice', 'cost' => 15, 'stock' => 12,   'active' => true,  'icon' => 'cake',   'color' => 'rose'],
            ['id' => 4, 'name' => 'Walaa Mug',        'cost' => 30, 'stock' => 5,    'active' => true,  'icon' => 'gift',   'color' => 'matcha'],
            ['id' => 5, 'name' => 'Blueberry Muffin', 'cost' => 8,  'stock' => 0,    'active' => false, 'icon' => 'cookie', 'color' => 'honey'],
        ];
    }

    public static function findReward(int $id): ?array
    {
        return collect(self::rewards())->firstWhere('id', $id);
    }

    public static function customer(): array
    {
        return ['name' => 'Sara Khaled', 'phone' => '79 123 4567', 'points' => 14];
    }

    public static function cashier(): array
    {
        return ['name' => 'Ahmad'];
    }
}