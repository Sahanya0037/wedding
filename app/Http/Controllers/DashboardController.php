<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Customer Dashboard එක පෙන්වන කෑල්ල
    public function customerIndex()
    {
        return view('customer-dashboard');
    }

    // Vendor Dashboard එක පෙන්වන කෑල්ල
    public function vendorIndex()
    {
        return view('vendor-dashboard');
    }
}