@extends('layouts.app')

@section('content')
<div class="flex min-h-screen bg-slate-50">
    
    <aside class="w-64 bg-white border-r border-slate-200 p-6 hidden md:block">
        <div class="mb-8">
            <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Vendor Console</h4>
        </div>
        <nav class="space-y-2">
            <a href="#" class="flex items-center space-x-3 bg-emerald-50 text-emerald-700 p-3 rounded-xl font-semibold transition">
                <span>📈</span> <span>Business Overview</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>📅</span> <span>Booking Calendar</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>✨</span> <span>My Services / Packages</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>💳</span> <span>Payouts & Earnings</span>
            </a>
            <a href="#" class="flex items-center space-x-3 text-slate-600 hover:bg-slate-50 p-3 rounded-xl font-medium transition">
                <span>💬</span> <span>Customer Reviews</span>
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8 md:p-12">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Business Dashboard 🏢</h2>
                <p class="text-slate-500 text-sm mt-1">Manage your wedding planning orders and showcase services flawlessly.</p>
            </div>
            <div>
                <a href="#" class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-md transition inline-block">+ Add New Package</a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Total Earnings</p>
                    <h3 class="text-2xl font-black text-slate-900">Rs. 485,000</h3>
                </div>
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-xl">📈</div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Pending Bookings</p>
                    <h3 class="text-2xl font-black text-slate-900">5 New Orders</h3>
                </div>
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-xl">🔔</div>
            </div>

            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex items-center justify-between">
                <div>
                    <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Profile Conversion</p>
                    <h3 class="text-2xl font-black text-slate-900">1.2k Views</h3>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-xl">👀</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-bold text-slate-900">Recent Booking Inquiries</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-400 font-bold text-xs uppercase tracking-wider border-b border-slate-100">
                            <th class="p-4 pl-6">Customer Name</th>
                            <th class="p-4">Event Date</th>
                            <th class="p-4">Requested Service</th>
                            <th class="p-4 text-right pr-6">Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-slate-700 text-sm divide-y divide-slate-100">
                        <tr>
                            <td class="p-4 pl-6 font-semibold text-slate-900">Nalin Perera</td>
                            <td class="p-4">2026-08-15</td>
                            <td class="p-4"><span class="bg-slate-100 text-slate-800 text-xs font-medium px-2.5 py-1 rounded-md">Full Day Cinema</span></td>
                            <td class="p-4 text-right pr-6">
                                <button class="text-emerald-600 font-bold hover:underline mr-4 cursor-pointer">Accept</button>
                                <button class="text-rose-500 font-bold hover:underline cursor-pointer">Decline</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-4 pl-6 font-semibold text-slate-900">Sanduni Silva</td>
                            <td class="p-4">2026-12-24</td>
                            <td class="p-4"><span class="bg-slate-100 text-slate-800 text-xs font-medium px-2.5 py-1 rounded-md">Pre-Wedding Shoot</span></td>
                            <td class="p-4 text-right pr-6">
                                <button class="text-emerald-600 font-bold hover:underline mr-4 cursor-pointer">Accept</button>
                                <button class="text-rose-500 font-bold hover:underline cursor-pointer">Decline</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>
@endsection