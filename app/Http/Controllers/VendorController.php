<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use App\Models\Vendor;
use Illuminate\Support\Facades\Hash;

class VendorController extends Controller
{
    // 1. Vendor Register Form එක පෙන්වන කෑල්ල
    public function create()
    {
        return view('vendor-register');
    }

    // 2. Form එකෙන් එන දත්ත සේව් කරන කෑල්ල
    public function store(Request $request)
    {
        // දත්ත නිවැරදිද කියා බලන කොටස (Validation)
        $request->validate([
            'name' => 'required|string|max:255', 
            'email' => 'required|string|email|max:255|unique:users', 
            'password' => 'required|string|min:6', 
            'business_name' => 'required|string|max:255',
            'category' => 'required',
            'phone' => 'required',
        ]);

        // පියවර 1: Users Table එකේ සේව් කිරීම
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'vendor', 
        ]);

        // පියවර 2: Vendor Table එකේ බිස්නස් විස්තර ටික සේව් කිරීම
        Vendor::create([
            'user_id' => $user->id, 
            'business_name' => $request->business_name,
            'category' => $request->category,
            'phone' => $request->phone,
            'about' => $request->about,
        ]);

        // සාර්ථකව ඉවර වුණාම Homepage එකට යවා ලස්සන Popup එක පෙන්වීම
        return redirect('/')->with('success', 'Vendor registered successfully!');
    } // 👈 store ෆන්ක්ෂන් එක මෙතනින් නිවැරදිව අවසන් කලා!

    // 3. දැනට ඉන්න Vendorsලා ඔක්කොම Home Page එකට යවන කෑල්ල
    public function index()
    {
        $vendors = Vendor::all(); 
        return view('welcome', compact('vendors'));
    }
}