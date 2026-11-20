<?php

namespace App\Http\Controllers;

use App\Support\SampleData;

class CustomerRewardController extends Controller
{
    // GET /me/rewards/{id}  → reward QR that the cashier scans
    public function show(int $id)
    {
        $customer = SampleData::customer();
        $reward   = SampleData::findReward($id);

        // Unknown or hidden reward → custom 404 page
        if (! $reward || ! $reward['active']) {
            abort(404);
        }

        // Not enough points → back to home (the button is Locked there anyway)
        if ($customer['points'] < $reward['cost']) {
            return redirect()->route('customer.home');
        }

        // TEMPORARY DEMO CODE - in Phase 2 this becomes a random one-time code saved in the database
        $code = 'WL-' . strtoupper(substr(md5('walaa-reward-' . $id), 0, 6));

        return view('customer.reward', compact('customer', 'reward', 'code'));
    }
}
