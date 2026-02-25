{{-- @extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="min-h-screen bg-white">

    <!-- Hero Section -->
    <section class="w-full">
        <img src="{{ asset('hero-image.jpg') }}" alt="GAP Store Hero" class="w-full h-auto object-cover">
    </section>

    <!-- Why Choose GAP -->
    <section class="py-16 px-6 text-center bg-white">
        <h2 class="text-2xl font-bold mb-10">Why Choose GAP?</h2>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <div class="border rounded-lg p-8 text-left">
                <h3 class="font-semibold text-base mb-2">Fast Delivery</h3>
                <p class="text-gray-500 text-sm">
                    Get your orders delivered quickly with our reliable shipping partners.
                </p>
            </div>

            <div class="border rounded-lg p-8 text-left">
                <h3 class="font-semibold text-base mb-2">Secure Shopping</h3>
                <p class="text-gray-500 text-sm">
                    Your data is protected with industry-leading security measures.
                </p>
            </div>

            <div class="border rounded-lg p-8 text-left">
                <h3 class="font-semibold text-base mb-2">Quality Guaranteed</h3>
                <p class="text-gray-500 text-sm">
                    All products are verified for quality and authenticity.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gray-100 py-16 text-center">
        <h2 class="text-2xl font-bold mb-3">Ready to Shop?</h2>
        <p class="text-gray-500 text-sm mb-8">
            Browse our worldwide of high-quality products and find exactly what you need.
        </p>

        <a href="{{ route('products.index') }}" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition text-sm font-medium">
            Browse All Products
        </a>
    </section>

</div>
@endsection --}}

@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="min-h-screen bg-white">

    <!-- Hero Section -->
    <section class="relative w-full h-96 overflow-hidden">
        <img src="{{ asset('Warehouse.jpg') }}" alt="GAP Store Hero" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white">
            <h1 class="text-5xl font-bold mb-4">Welcome to GAP Store</h1>
            <p class="text-xl mb-8">Discover premium products for every need.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-white text-[#01119B] px-8 py-3 rounded-lg hover:bg-gray-100 transition font-semibold flex items-center gap-2">
                Start Shopping
            </a>
        </div>
    </section>

    <!-- Why Choose GAP -->
    <section class="py-16 px-6 text-center bg-white">
        <h2 class="text-2xl font-bold mb-10">Why Choose EStore?</h2>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            <!-- Fast Delivery Card -->
            <div class="border border-gray-200 rounded-lg p-8 text-center hover:shadow-lg transition">
                <div class="flex justify-center mb-4">
                    <svg class="w-12 h-12 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3.5 3a2.5 2.5 0 100 5H4V5h2v3H3.5a2.5 2.5 0 100 5H4v2h2v-2h7v2h2v-2h.5a2.5 2.5 0 100-5H16V8h-2V5h2.5a2.5 2.5 0 100-5H16V2h-2v1H3.5zm0 2h10v1H3.5V5zm10 4H3.5v1h10v-1z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-base mb-2">Fast Delivery</h3>
                <p class="text-gray-500 text-sm">
                    Get your orders delivered quickly with our reliable shipping partners.
                </p>
            </div>

            <!-- Secure Shopping Card -->
            <div class="border border-gray-200 rounded-lg p-8 text-center hover:shadow-lg transition">
                <div class="flex justify-center mb-4">
                    <svg class="w-12 h-12 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-base mb-2">Secure Shopping</h3>
                <p class="text-gray-500 text-sm">
                    Your data is protected with industry-leading security measures.
                </p>
            </div>

            <!-- Quality Guaranteed Card -->
            <div class="border border-gray-200 rounded-lg p-8 text-center hover:shadow-lg transition">
                <div class="flex justify-center mb-4">
                    <svg class="w-12 h-12 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM15 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/>
                        <path d="M3 4a1 1 0 00-1 1v10a1 1 0 001 1h1.05a2.5 2.5 0 014.9 0H10a1 1 0 001-1V5a1 1 0 00-1-1H3zM14 7a1 1 0 00-1 1v6.05A2.5 2.5 0 0115.95 16H17a1 1 0 001-1v-5a1 1 0 00-.293-.707l-2-2A1 1 0 0015 7h-1z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-base mb-2">Quality Guaranteed</h3>
                <p class="text-gray-500 text-sm">
                    All products are verified for quality and authenticity.
                </p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gray-100 py-16 text-center">
        <h2 class="text-2xl font-bold mb-3">Ready to Shop?</h2>
        <p class="text-gray-500 text-sm mb-8">
            Browse our world of high-quality products and find exactly what you need.
        </p>

        <a href="{{ route('products.index') }}" class="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800 transition text-sm font-medium">
            Browse All Products
        </a>
    </section>

</div>
@endsection
