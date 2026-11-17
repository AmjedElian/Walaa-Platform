<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Support\SampleData;

class CustomerHomeController extends Controller
{
    public function index()
    {
        $customer = SampleData::customer();
        $rewards = collect(SampleData::rewards())
            ->where('active', true)
            ->sortBy('cost')
            ->values()
            ->all();

        return view('customer.home', compact('customer', 'rewards'));
    }

    public function scan()
    {
        $customer = SampleData::customer();
        return view('customer.scan', compact('customer'));
    }

    public function scanStore(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $customer = SampleData::customer();

        if ($request->code !== 'CAT-123') {
            return view('customer.scan', [
                'customer' => $customer,
                'result' => ['success' => false, 'points' => 0, 'balance' => $customer['points']],
            ]);
        }

        $result = [
            'success' => true,
            'points'  => 3,
            'balance' => $customer['points'] + 3,
        ];

        return view('customer.scan', compact('customer', 'result'));
    }

    public function reward($id)
    {
        $customer = SampleData::customer();
        $reward = collect(SampleData::rewards())->firstWhere('id', (int) $id);

        if (!$reward || !$reward['active']) {
            abort(404);
        }

        return view('customer.reward', compact('customer', 'reward'));
    }
}