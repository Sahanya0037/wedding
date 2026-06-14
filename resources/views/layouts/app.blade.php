<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeddingDream | Luxury Event & Wedding Marketplace</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    @vite(['resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <nav class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-2xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-emerald-800 to-emerald-600 bg-clip-text text-transparent transition duration-200 hover:opacity-90">
                        WeddingDream
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="/" class="text-sm font-semibold text-slate-700 hover:text-emerald-600 transition duration-150">
                        Home
                    </a>
                    
                    <div class="relative dropdown inline-block">
                        <button class="inline-flex items-center text-sm font-semibold text-slate-700 hover:text-emerald-600 transition duration-150 focus:outline-none">
                            <span>Find Vendors</span>
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="dropdown-menu absolute left-0 mt-2 w-56 bg-white rounded-xl shadow-xl border border-slate-100 hidden z-50 py-2">
                            <a href="#services" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 font-medium transition">📸 Photography & Cinema</a>
                            <a href="#services" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 font-medium transition">🍽️ Exquisite Catering</a>
                            <a href="#services" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 hover:text-emerald-600 font-medium transition">🌸 Luxury Floral & Decor</a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <a href="/vendors" class="block px-4 py-2.5 text-sm text-emerald-600 hover:bg-emerald-50 font-bold transition text-center">View All Vendors →</a>
                        </div>
                    </div>

                    <a href="/packages" class="text-sm font-semibold text-slate-700 hover:text-emerald-600 transition duration-150">
                        Wedding Packages
                    </a>
                    
                    <a href="/about" class="text-sm font-semibold text-slate-700 hover:text-emerald-600 transition duration-150">
                        About Us
                    </a>
                    
                    <a href="/contact" class="text-sm font-semibold text-slate-700 hover:text-emerald-600 transition duration-150">
                        Contact
                    </a>
                </div>

                <div class="flex items-center space-x-5">
                    
                    @guest
                        <a href="/login" class="inline-flex items-center justify-center bg-emerald-600 text-white text-sm font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-500 transition duration-200 transform active:scale-95 shadow-md shadow-emerald-900/10 cursor-pointer">
                            Login
                        </a>
                        
                        <div class="hidden lg:flex items-center space-x-3 text-xs font-bold tracking-wide uppercase text-slate-400">
                            <span>|</span>
                            <a href="{{ route('customer.register') }}" class="text-slate-600 hover:text-emerald-600 transition">Customer Reg</a>
                            <span>•</span>
                            <a href="{{ route('vendor.register') }}" class="text-slate-600 hover:text-emerald-600 transition">Vendor Reg</a>
                        </div>
                    @endguest

                    @auth
                        <a href="/dashboard" class="text-sm font-bold text-emerald-600 hover:text-emerald-700 bg-emerald-50 px-4 py-2 rounded-lg border border-emerald-100 transition">
                            🖥️ Dashboard
                        </a>
                        
                        <div class="relative dropdown inline-block">
                            <button class="inline-flex items-center text-sm font-semibold text-slate-800 focus:outline-none">
                                <span>🙋‍♂️ {{ Auth::user()->name }}</span>
                            </button>
                            <div class="dropdown-menu absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-slate-100 hidden z-50 p-1.5">
                                <a href="/profile" class="block px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 rounded-lg">My Profile</a>
                                <div class="border-t border-slate-100 my-1"></div>
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="w-full text-left block px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 rounded-lg font-medium">
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    <style>
        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>

    <main>
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-400 py-12 text-center text-sm">
        <div class="container mx-auto px-4">
            <p class="font-medium text-slate-300 mb-2">&copy; 2026 WeddingDream Platform. All rights reserved.</p>
            <p class="text-xs text-slate-500 font-light">Elevating modern multi-vendor destination event scheduling ecosystems.</p>
        </div>
    </footer>

    <script src="{{ asset('js/hero-slider.js') }}"></script>
</body>
</html>