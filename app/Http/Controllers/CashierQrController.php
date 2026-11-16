<?php

namespace App\Http\Controllers;

class CashierQrController extends Controller
{
    public function index()
    {
        return view('cashier.qr');
    }
}