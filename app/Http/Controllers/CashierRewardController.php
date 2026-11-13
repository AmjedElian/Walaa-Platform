<?php

namespace App\Http\Controllers;

class CashierRewardController extends Controller
{
    public function index()
    {
        // TEMPORARY SAMPLE DATA - replaced by database in Phase 2
        $rewards = [
            [
                'id' => 1,
                'name' => 'Free Latte',
                'cost' => 10,
                'stock' => null,
                'active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Free Croissant',
                'cost' => 8,
                'stock' => 6,
                'active' => true,
            ],
            [
                'id' => 3,
                'name' => 'Cheesecake Slice',
                'cost' => 15,
                'stock' => 5,
                'active' => true,
            ],
            [
                'id' => 4,
                'name' => 'Walaa Mug',
                'cost' => 30,
                'stock' => 3,
                'active' => true,
            ],
            [
                'id' => 5,
                'name' => 'Blueberry Muffin',
                'cost' => 8,
                'stock' => 0,
                'active' => false,
            ],
        ];

        $lastScan = [
            'reward' => 'Free Latte',
            'customer' => 'Sara',
            'points' => 10,
            'left' => 4,
        ];

        return view('cashier.rewards', compact('rewards', 'lastScan'));
    }
}

