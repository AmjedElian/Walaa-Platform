<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Support\SampleData;

class CustomerRewardController extends Controller
{
    public function show(int $id)
    {
        $customer = SampleData::customer();
        $reward = Reward::findOrFail($id);

        if (! $reward->active) {
            abort(404);
        }

        if ($customer['points'] < $reward->cost) {
            return redirect()->route('customer.home');
        }

        $code = 'WL-' . strtoupper(
            substr(md5('walaa-reward-' . $id), 0, 6)
        );

        return view('customer.reward', compact(
            'customer', 'reward', 'code'
        ));
    }
}