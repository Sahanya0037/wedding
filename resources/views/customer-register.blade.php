@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 bg-slate-50">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl shadow-xl border border-slate-100">
        <div>
            <h2 class="mt-2 text-center text-3xl font-extrabold text-slate-900 tracking-tight">
                Register as a Customer
            </h2>
            <p class="mt-2 text-center text-sm text-slate-500">
                Join us to find the best vendors for your big day.
            </p>
        </div>
        
        <form action="{{ route('customer.register.store') }}" method="POST">
            @csrf
            <div class="rounded-md space-y-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Full Name</label>
                    <input id="name" name="name" type="text" required class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm" placeholder="John Doe">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email Address</label>
                    <input id="email" name="email" type="email" required class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm" placeholder="sahanyajayasooriya.2004@gmail.com">
                </div>
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1">Phone Number</label>
                    <input id="phone" name="phone" type="text" required class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm" placeholder="07XXXXXXXX">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" required class="appearance-none rounded-xl relative block w-full px-4 py-3 border border-slate-200 placeholder-slate-400 text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm" placeholder="••••••••">
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition shadow-lg shadow-emerald-900/10 cursor-pointer">
                    Register
                </button>
            </div>
            
            <div class="text-center text-xs text-slate-500">
                Want to join as a vendor? <a href="{{ route('vendor.register') }}" class="font-semibold text-emerald-600 hover:text-emerald-700">Register here</a>
            </div>
        </form>
    </div>
</div>
@endsection