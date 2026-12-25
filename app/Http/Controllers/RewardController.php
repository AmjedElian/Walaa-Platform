<?php

namespace App\Http\Controllers;

use App\Models\Reward;

use Illuminate\Http\Request;

class RewardController extends Controller
{
    // GET /cashier/rewards  (Raneem)
    public function index()
    {
        // TEMPORARY SAMPLE DATA - to be replaced with the Reward model
        $rewards = Reward::latest('id')->get();

        $lastScan = [
            'reward' => 'Free Latte',
            'customer' => 'Sara',
            'points' => 10,
            'left' => 4,
        ];

        return view('cashier.rewards', compact('rewards', 'lastScan'));
    }

    // GET /cashier/rewards/create  (Sadeel)
    public function create()
    {
        //
    }

    // POST /cashier/rewards  (Sadeel)
    public function store(Request $request)
    {
        //
    }

    // GET /cashier/rewards/{reward}  (Raneem)
    public function show(Reward $reward)
{
    return view('rewards.show', compact('reward'));
}

    // GET /cashier/rewards/{reward}/edit  (Saad)
    public function edit(Reward $reward)
    {
        //
    }

    // PUT/PATCH /cashier/rewards/{reward}  (Saad)
    public function update(Request $request, Reward $reward)
    {
        //
    }

    // DELETE /cashier/rewards/{reward}  (Nesreen)
    public function destroy(Reward $reward)
    {
        $reward->delete();

        return redirect()->route('rewards.index');
    }
}
