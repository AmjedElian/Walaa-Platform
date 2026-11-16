<?php

namespace App\Http\Controllers;

use App\Support\SampleData;

class CashierRewardController extends Controller
{
    public function index()
    {
        $rewards = SampleData::rewards();

        $lastScan = [
            'reward' => 'Free Latte',
            'customer' => 'Sara',
            'points' => 10,
            'left' => 4,
        ];

        return view('cashier.rewards', compact('rewards', 'lastScan'));
    }
}
