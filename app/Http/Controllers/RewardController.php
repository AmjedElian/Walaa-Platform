<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    // GET /cashier/rewards  (Raneem)
    public function index()
    {
        $rewards = Reward::latest('id')->get();

        // Demo result for the scan panel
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
        return view('rewards.create');
    }

    // POST /cashier/rewards  (Sadeel)
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'   => ['required', 'string', 'max:100'],
            'cost'   => ['required', 'integer', 'min:1'],
            'stock'  => ['nullable', 'integer', 'min:0'],
            'active' => ['required', 'boolean'],
            'icon'   => ['required', 'in:coffee,cup-soda,cookie,cake,gift'],
            'color'  => ['required', 'in:latte,honey,rose,matcha'],
        ]);

        Reward::create($data);

        return redirect()->route('rewards.index');
    }

    // GET /cashier/rewards/{reward}  (Raneem)
    public function show(Reward $reward)
    {
        return view('rewards.show', compact('reward'));
    }

    // GET /cashier/rewards/{reward}/edit  (Saad)
    public function edit(Reward $reward)
    {
        return view('rewards.edit', compact('reward'));
    }

    // PUT/PATCH /cashier/rewards/{reward}  (Saad)
    public function update(Request $request, Reward $reward)
    {
        $data = $request->validate([
            'name'   => ['required', 'string', 'max:100'],
            'cost'   => ['required', 'integer', 'min:1'],
            'stock'  => ['nullable', 'integer', 'min:0'],
            'active' => ['required', 'boolean'],
            'icon'   => ['required', 'in:coffee,cup-soda,cookie,cake,gift'],
            'color'  => ['required', 'in:latte,honey,rose,matcha'],
        ]);

        $reward->update($data);

        return redirect()->route('rewards.index');
    }

    // PATCH /cashier/rewards/{reward}/toggle  - show or hide the reward for customers
    public function toggle(Reward $reward)
    {
        $reward->update(['active' => ! $reward->active]);

        // Go back to the same row in the list
        return redirect()->route('rewards.index')->withFragment('reward-' . $reward->id);
    }

    // DELETE /cashier/rewards/{reward}  (Nesreen)
    public function destroy(Reward $reward)
    {
        $reward->delete();

        return redirect()->route('rewards.index');
    }
}