<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Category;

class ServiceController extends Controller
{
    // Show Add Service Form
    public function create()
    {
        $categories = Category::all();
        return view('services.create', compact('categories'));
    }

    // Save Service
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required',
            'category_id' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
        ]);

        Service::create([
            'vendor_id' => 1, // Temporary
            'category_id' => $request->category_id,
            'service_name' => $request->service_name,
            'description' => $request->description,
            'price' => $request->price,
        ]);

        return redirect()->back()->with('success', 'Service Added Successfully');
    }
}