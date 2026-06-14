@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-slate-50">
    
    <aside class="w-64 bg-white border-r border-slate-200 p-6 hidden md:block">
        <div class="mb-8">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Main Menu</h4>
        </div>
        <nav class="space-y-2">
            <a href="#" class="flex items-center space-x-3 bg-emerald-50 text-emerald-700 p-3 rounded-xl font-semibold transition">
                <span>📊</span> <span>Overview Dashboard</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>📅</span> <span>My Wedding Calendar</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>🤝</span> <span>Booked Vendors</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>💰</span> <span>Budget Tracker</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>⚙️</span> <span>Account Settings</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8 md:p-12">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Welcome Back, Plan Enthusiast! ✨</h2>
                <p class="text-slate-500 text-sm mt-1">Here is the quick snapshot of your ongoing wedding planning progress.</p>
            </div>
            <div>
                <a href="/#services" class="bg-slate-900 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition inline-block">Find New Vendors</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Estimated Budget</p>
                    <h3 class="text-2xl font-black text-slate-900">Rs. 1,500,000</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-xl">💵</div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Vendors Hired</p>
                    <h3 class="text-2xl font-black text-slate-900">3 Professionals</h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-xl">🤝</div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Days to Big Day</p>
                    <h3 class="text-2xl font-black text-slate-900">145 Days Left</h3>
                </div>
                <div class="w-12 h-12 bg-rose-50 rounded-xl flex items-center justify-center text-xl">⏳</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm p-6">
            <h3 class="text-lg font-bold text-slate-900 mb-4">Upcoming Urgent To-Do Checklist</h3>
            <div class="space-y-3">
                <label class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl border border-slate-100 cursor-pointer">
                    <input type="checkbox" checked class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span class="text-sm font-medium text-slate-500 line-through">Pay advanced deposit fee for the Catering Vendor</span>
                </label>
                <label class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl border border-slate-100 cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span class="text-sm font-medium text-slate-700">Confirm floral theme modifications with Decorator</span>
                </label>
                <label class="flex items-center space-x-3 p-3 bg-slate-50 rounded-xl border border-slate-100 cursor-pointer">
                    <input type="checkbox" class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                    <span class="text-sm font-medium text-slate-700">Schedule dress rehearsal session with Photographer</span>
                </label>
            </div>
        </div>
    </main>
</div>
@endsection