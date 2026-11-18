<?php

namespace App\Http\Controllers;

class CustomerRewardController extends Controller
{
    public function show($id)
    {
        return redirect()->route('customer.home');
    }
}