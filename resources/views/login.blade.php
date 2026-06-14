@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50">
    
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-md">

        <h2 class="text-3xl font-bold text-center mb-6">
            Login
        </h2>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-medium">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    required>
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-lg p-3"
                    required>
            </div>

            <button
                type="submit"
                class="w-full bg-emerald-600 text-white py-3 rounded-lg font-bold">
                Login
            </button>

        </form>

    </div>

</div>
@endsection