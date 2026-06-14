@extends('layouts.app')

@section('content')
    <style>
        .slide {
            transition: opacity 1000ms ease-in-out;
        }
    </style>

    <header class="relative h-[650px] overflow-hidden bg-slate-900 text-white shadow-inner">
        <div id="slider" class="absolute inset-0 w-full h-full">
            <div class="slide absolute inset-0 w-full h-full opacity-100 bg-cover bg-center transition-all duration-1000" style="background-image: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.6)), url('{{ asset('images/slider1.jpg') }}');"></div>
            <div class="slide absolute inset-0 w-full h-full opacity-0 bg-cover bg-center transition-all duration-1000" style="background-image: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.6)), url('{{ asset('images/slider2.jpg') }}');"></div>
            <div class="slide absolute inset-0 w-full h-full opacity-0 bg-cover bg-center transition-all duration-1000" style="background-image: linear-gradient(rgba(15, 23, 42, 0.6), rgba(15, 23, 42, 0.6)), url('{{ asset('images/slider3.jpg') }}');"></div>
        </div>

        <div class="relative z-10 max-w-4xl mx-auto h-full flex flex-col items-center justify-center text-center px-6">
            <span class="bg-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-full mb-4 backdrop-blur-sm border border-emerald-500/30">The Ultimate Wedding Marketplace</span>
            <h2 class="text-5xl md:text-7xl font-black mb-6 tracking-tight leading-none">Plan Your Perfect <br><span class="text-transparent bg-clip-text bg-gradient-to-r bg-emerald-400 to-teal-300">Wedding Day</span></h2>
            <p class="text-lg md:text-xl mb-10 text-slate-200 font-light max-w-2xl mx-auto">Discover and book premium curated vendors tailored flawlessly for your unforgettable moment.</p>
            
            <div class="flex justify-center items-center">
                <a href="#services" class="bg-emerald-600 hover:bg-emerald-500 text-white px-10 py-4 rounded-xl font-bold shadow-lg shadow-emerald-900/30 transform active:scale-95 transition-all duration-200 inline-block cursor-pointer">
                    Explore Services &darr;
                </a>
            </div>
        </div>

        <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 z-20 flex space-x-3 bg-slate-900/40 px-4 py-2 rounded-full backdrop-blur-sm">
            <button onclick="goToSlide(0)" class="dot w-3 h-3 rounded-full bg-white opacity-100 transition-all duration-300 focus:outline-none"></button>
            <button onclick="goToSlide(1)" class="dot w-3 h-3 rounded-full bg-white/40 transition-all duration-300 focus:outline-none"></button>
            <button onclick="goToSlide(2)" class="dot w-3 h-3 rounded-full bg-white/40 transition-all duration-300 focus:outline-none"></button>
        </div>
    </header>

    <section id="services" class="py-24 container mx-auto text-center">
        <h3 class="text-3xl md:text-4xl font-black mb-3 text-slate-900 tracking-tight">Our Curated Services</h3>
        <p class="text-slate-500 mb-16 max-w-md mx-auto text-base">Everything you need from handpicked trusted professionals.</p>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 px-6">
            <div class="bg-white p-6 shadow-sm hover:shadow-xl rounded-3xl border border-slate-100/80 hover:-translate-y-1 transition duration-300 text-left group">
                <div class="overflow-hidden rounded-2xl mb-6 shadow-sm">
                    <img src="{{ asset('images/slider1.jpg') }}" class="w-full h-52 object-cover group-hover:scale-105 transition duration-500">
                </div>
                <h4 class="text-xl font-bold mb-2 text-slate-900">Photography & Cinema</h4>
                <p class="text-slate-600 text-sm leading-relaxed">Capture timeless and candid moments forever with premium master photographers.</p>
            </div>
            <div class="bg-white p-6 shadow-sm hover:shadow-xl rounded-3xl border border-slate-100/80 hover:-translate-y-1 transition duration-300 text-left group">
                <div class="overflow-hidden rounded-2xl mb-6 shadow-sm">
                    <img src="{{ asset('images/slider2.jpg') }}" class="w-full h-52 object-cover group-hover:scale-105 transition duration-500">
                </div>
                <h4 class="text-xl font-bold mb-2 text-slate-900">Exquisite Catering</h4>
                <p class="text-slate-600 text-sm leading-relaxed">Delectable cuisines crafted beautifully to absolute perfection for your guests.</p>
            </div>
            <div class="bg-white p-6 shadow-sm hover:shadow-xl rounded-3xl border border-slate-100/80 hover:-translate-y-1 transition duration-300 text-left group">
                <div class="overflow-hidden rounded-2xl mb-6 shadow-sm">
                    <img src="{{ asset('images/slider1.jpg') }}" class="w-full h-52 object-cover group-hover:scale-105 transition duration-500">
                </div>
                <h4 class="text-xl font-bold mb-2 text-slate-900">Luxury Floral & Decor</h4>
                <p class="text-slate-600 text-sm leading-relaxed">Transforming venues into magical experiences with custom breathtaking themes.</p>
            </div>
        </div>
    </section>

    <section class="bg-slate-100/70 py-24 border-t border-b border-slate-200/40">
        <div class="max-w-7xl mx-auto px-6">
            <h3 class="text-3xl md:text-4xl font-black text-slate-900 text-center mb-2 tracking-tight">Featured Wedding Vendors</h3>
            <p class="text-slate-500 text-center mb-16 text-base">Premium creators currently open for upcoming season bookings.</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($vendors as $vendor)
                    <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-slate-200/50 p-6 flex flex-col justify-between hover:-translate-y-1 transition duration-300">
                        <div>
                            <div class="flex items-start justify-between mb-4">
                                <h4 class="text-xl font-bold text-slate-900 tracking-tight">{{ $vendor->business_name }}</h4>
                                <span class="inline-block bg-emerald-50 text-emerald-700 text-xs font-bold px-3 py-1 rounded-full border border-emerald-200/60 uppercase tracking-wide">{{ $vendor->category }}</span>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3 mb-6">{{ $vendor->about ?? 'No descriptive profile provided yet.' }}</p>
                        </div>
                        
                        <div>
                            <div class="border-t border-slate-100 pt-4 mb-4 flex items-center justify-between text-sm">
                                <span class="text-slate-400 font-medium flex items-center gap-1">📞 Contact:</span>
                                <span class="font-bold text-slate-800 bg-slate-50 border border-slate-200/40 px-3 py-1 rounded-xl">{{ $vendor->phone }}</span>
                            </div>
                            <a href="#" class="block text-center w-full bg-slate-900 hover:bg-emerald-600 text-white text-xs font-bold py-3 rounded-xl shadow-sm hover:shadow-md transition duration-200 cursor-pointer">View Full Profile</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-slate-400 text-lg font-medium">No verified vendors registered at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    @if(session('success'))
        <div id="successModal" class="fixed inset-0 bg-slate-950/70 backdrop-blur-md flex items-center justify-center p-4 z-50 transition-opacity duration-300">
            <div class="bg-white p-8 rounded-3xl text-center max-w-sm w-full shadow-2xl border border-slate-100 transform scale-100 transition-all duration-300">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-500 border border-emerald-200 rounded-full flex items-center justify-center mx-auto mb-5 text-3xl font-bold">✓</div>
                <h3 class="text-2xl font-black text-slate-900 mb-2">Registration Success!</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">{{ session('success') }}</p>
                <button onclick="closeModal()" class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-3.5 rounded-xl transition shadow-md shadow-slate-900/10 cursor-pointer">Proceed to Dashboard</button>
            </div>
        </div>
        <script>
            function closeModal() { document.getElementById('successModal').style.display = 'none'; }
        </script>
    @endif
@endsection