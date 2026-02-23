@extends('layouts.app')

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
@endsection