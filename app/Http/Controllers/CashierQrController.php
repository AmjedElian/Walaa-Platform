<?php

namespace App\Http\Controllers;

use App\Support\SampleData;

class CashierQrController extends Controller
{
    public function index()
    {
        $items = SampleData::menuItems();

        return view('cashier.qr', compact('items'));
    }
}