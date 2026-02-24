@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="fixed inset-0 flex items-center justify-center bg-[#01119B] overflow-hidden">
    
    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">
        
        <div class="text-center mb-6">
            <img src="{{ asset('gap-logo.png') }}" alt="GAP Logo" class="mx-auto h-16 mb-4">
            <h2 class="text-xl font-semibold mt-4">Log in to your account to continue your shopping experience at the GAP Store.</h2>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
    @csrf

    @php
        $inputClass = "w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2";
        $errorClass = "border-red-500 focus:ring-red-500";
        $normalClass = "border-gray-300 focus:ring-blue-600";
    @endphp

    <!-- Email -->
    <div>
        <label class="block text-sm font-medium mb-1">Email</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            class="{{ $inputClass }} {{ $errors->has('email') ? $errorClass : $normalClass }}"
            placeholder="Enter your email">

        @error('email')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" name="password"
            class="{{ $inputClass }} {{ $errors->has('password') ? $errorClass : $normalClass }}"
            placeholder="Enter your password">

        @error('password')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="text-center text-sm">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-blue-600 font-semibold">Sign Up</a>
    </div>

    <button type="submit"
        class="w-full bg-blue-900 text-white py-2 rounded-md hover:bg-blue-800 transition">
        Login
    </button>
</form>

    </div>
</div>
@endsection