<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // 👈 අපි කස්ටමර්ව ප්‍රධාන User මොඩල් එකට සම්බන්ධ කලා
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    // 1. Customer Register Form එක පෙන්වන කෑල්ල
    public function create()
    {
        return view('customer-register');
    }

    // 2. Form එකෙන් එන දත්ත සේව් කරන කෑල්ල
    public function store(Request $request)
    {
        // දත්ත නිවැරදිද කියා චෙක් කිරීම (Validation)
        // දැන් unique එක චෙක් කරන්නේ users table එකෙන්
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users', 
            'phone' => 'required',
            'password' => 'required|string|min:6',
        ]);

        // Database (users table) එකේ සේව් කිරීම
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password), // Password එක Encrypt කිරීම
            'role' => 'customer', // 👈 මෙන්න මේකෙන් තමා සිස්ටම් එක මෙයා කවුද කියලා අඳුරගන්නේ!
        ]);

        // සාර්ථකව ඉවර වුණාම Homepage එකට යවා ලස්සන Popup එක පෙන්වීම
        return redirect('/')->with('success', 'Customer registered successfully!');
    }
}