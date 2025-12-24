<!-- resources/views/welcome.blade.php -->
@extends('layouts.app')

@section('title', 'Breeze Property - Luxury Real Estate')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-primary via-secondary to-primary min-h-screen flex items-center overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-0 w-96 h-96 bg-accent rounded-full mix-blend-multiply filter blur-3xl animate-pulse"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-gold rounded-full mix-blend-multiply filter blur-3xl animate-pulse animation-delay-2000"></div>
        <div class="absolute bottom-0 left-1/2 w-96 h-96 bg-accent rounded-full mix-blend-multiply filter blur-3xl animate-pulse animation-delay-4000"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center">
        <div class="space-y-8">
            <div class="animate-fade-in">
                <span class="inline-block bg-accent/20 text-accent px-6 py-2 rounded-full text-sm font-semibold tracking-wider mb-4 border border-accent/30">
                    ✨ EXCLUSIVE LUXURY PROPERTIES
                </span>
            </div>

            <h1 class="text-5xl md:text-7xl font-serif font-bold text-white leading-tight animate-slide-up">
                Discover Your
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-accent to-gold">
                    Dream Property
                </span>
            </h1>

            <p class="text-xl md:text-2xl text-gray-300 max-w-3xl mx-auto animate-slide-up animation-delay-200">
                Temukan hunian mewah dengan pemandangan spektakuler dan fasilitas eksklusif yang dirancang untuk gaya hidup Anda.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-slide-up animation-delay-400">
                <a href="{{ route('properties.index') }}" class="btn-primary text-lg px-8 py-4 shadow-2xl hover:shadow-accent/50 transform hover:scale-105">
                    Explore Properties
                </a>
                <a href="#featured" class="bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white font-semibold py-4 px-8 rounded-lg transition duration-300 border border-white/30 text-lg">
                    Learn More
                </a>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-8 max-w-3xl mx-auto mt-16 animate-fade-in animation-delay-600">
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-accent mb-2">{{ \App\Models\Property::count() }}+</div>
                    <div class="text-gray-400 text-sm md:text-base">Properties</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-accent mb-2">{{ \App\Models\User::count() }}+</div>
                    <div class="text-gray-400 text-sm md:text-base">Happy Clients</div>
                </div>
                <div class="text-center">
                    <div class="text-4xl md:text-5xl font-bold text-accent mb-2">4.9</div>
                    <div class="text-gray-400 text-sm md:text-base">Rating</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
        <svg class="w-6 h-6 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
        </svg>
    </div>
</div>

<!-- Featured Properties Section -->
<section id="featured" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <span class="inline-block bg-accent/10 text-accent px-6 py-2 rounded-full text-sm font-semibold tracking-wider mb-4">
                FEATURED LISTINGS
            </span>
            <h2 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-4">
                Properti Pilihan Kami
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Koleksi eksklusif properti premium yang telah kami kurasi khusus untuk Anda
            </p>
        </div>

        <!-- Properties Grid -->
        @if($featuredProperties->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredProperties as $property)
                <div class="card-luxury group">
                    <div class="relative overflow-hidden h-64">
                        <img src="{{ $property->main_image ? asset('storage/' . $property->main_image) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800' }}"
                             alt="{{ $property->title }}"
                             class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">

                        <div class="absolute top-4 right-4 bg-accent text-white px-4 py-2 rounded-lg font-semibold shadow-lg">
                            {{ $property->formatted_price }}
                        </div>

                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-primary px-3 py-1 rounded-lg text-sm font-semibold">
                            {{ ucfirst($property->type) }}
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-2xl font-serif font-bold text-primary mb-2 group-hover:text-accent transition">
                            {{ $property->title }}
                        </h3>

                        <p class="text-gray-600 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            {{ $property->location }}
                        </p>

                        <div class="flex items-center justify-between text-sm text-gray-600 mb-6 pt-4 border-t">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                                {{ $property->bedrooms }} Beds
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                {{ $property->bathrooms }} Baths
                            </div>
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-accent mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                </svg>
                                {{ $property->land_size }}m²
                            </div>
                        </div>

                        <a href="{{ route('properties.show', $property->slug) }}" class="block w-full bg-primary hover:bg-accent text-white text-center py-3 rounded-lg font-semibold transition duration-300 shadow-lg hover:shadow-xl">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('properties.index') }}" class="btn-primary inline-block">
                    View All Properties →
                </a>
            </div>
        @else
            <div class="text-center py-20">
                <div class="text-gray-400 text-xl">Belum ada properti featured</div>
            </div>
        @endif
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="py-20 bg-gradient-to-br from-primary to-secondary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-serif font-bold mb-4">
                Mengapa Memilih <span class="text-accent">Breeze Property?</span>
            </h2>
            <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                Kami memberikan pengalaman terbaik dalam mencari properti impian Anda
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl border border-white/20 hover:bg-white/15 transition duration-300">
                <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Terpercaya</h3>
                <p class="text-gray-300">Properti terverifikasi dengan legalitas lengkap dan proses transparan</p>
            </div>

            <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl border border-white/20 hover:bg-white/15 transition duration-300">
                <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Harga Kompetitif</h3>
                <p class="text-gray-300">Dapatkan harga terbaik dengan sistem pembayaran yang fleksibel dan aman</p>
            </div>

            <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl border border-white/20 hover:bg-white/15 transition duration-300">
                <div class="w-16 h-16 bg-accent rounded-full flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-4">Dukungan 24/7</h3>
                <p class="text-gray-300">Tim profesional siap membantu Anda kapan saja dalam proses pembelian</p>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 1s ease-out;
}

.animate-slide-up {
    animation: slide-up 1s ease-out;
}

.animation-delay-200 {
    animation-delay: 0.2s;
    opacity: 0;
    animation-fill-mode: forwards;
}

.animation-delay-400 {
    animation-delay: 0.4s;
    opacity: 0;
    animation-fill-mode: forwards;
}

.animation-delay-600 {
    animation-delay: 0.6s;
    opacity: 0;
    animation-fill-mode: forwards;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
@endsection
