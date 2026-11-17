<?php

namespace App\Http\Controllers;

use App\Support\SampleData;
use Illuminate\Http\Request;

class CustomerHomeController extends Controller
{
    // TEMPORARY DEMO CODE - in Phase 2 every QR gets a random one-time token from the database
    private const DEMO_CODE = 'CAT-123';
    private const POINTS_PER_QR = 3;

    // GET /me  → customer home
    public function index()
    {
        $customer = SampleData::customer();

        $rewards = collect(SampleData::rewards())
            ->where('active', true)   // hidden rewards are not shown to customers
            ->sortBy('cost')          // cheapest first
            ->values()
            ->all();

        $hour = now('Asia/Amman')->hour;
        $greeting = match (true) {
            $hour < 12 => 'Good morning,',
            $hour < 18 => 'Good afternoon,',
            default    => 'Good evening,',
        };

        return view('customer.home', compact('customer', 'rewards', 'greeting'));
    }

    // GET /me/scan  → camera + demo QR (no result yet)
    public function scan()
    {
        $customer = SampleData::customer();
        $demoCode = self::DEMO_CODE;
        $result   = null;

        return view('customer.scan', compact('customer', 'demoCode', 'result'));
    }

    // POST /me/scan  → check the code and show the result
    public function scanStore(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $customer = SampleData::customer();
        $demoCode = self::DEMO_CODE;
        $success  = strtoupper(trim($request->input('code'))) === self::DEMO_CODE;
        $earned   = $success ? self::POINTS_PER_QR : 0;

        $result = [
            'success' => $success,
            'points'  => $earned,
            'balance' => $customer['points'] + $earned,
        ];

        return view('customer.scan', compact('customer', 'demoCode', 'result'));
    }
}
