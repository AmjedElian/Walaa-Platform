<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CustomerLoginController extends Controller
{
    public function show()
    {
        if (view()->exists('customer.login')) {
            return view('customer.login');
        }

        return redirect()->route('customer.home');
    }
}