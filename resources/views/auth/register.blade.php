@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="fixed inset-0 flex items-center justify-center bg-[#01119B] overflow-hidden">
    
    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">
        
        <!-- Logo -->
        <div class="text-center mb-6">
            <img src="{{ asset('gap-logo.png') }}" alt="GAP Logo" class="mx-auto h-16 mb-4">
            <h2 class="text-xl font-semibold mt-4">
                Sign up now to start shopping and enjoy all the features of the GAP Store.
            </h2>
        </div>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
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

    <!-- Confirm Password -->
    <div>
        <label class="block text-sm font-medium mb-1">Confirm Password</label>
        <input type="password" name="password_confirmation"
            class="{{ $inputClass }} {{ $errors->has('password') ? $errorClass : $normalClass }}"
            placeholder="Confirm password">
    </div>

    <div class="text-center text-sm">
        Already have an account?
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Sign In</a>
    </div>

    <button type="submit"
        class="w-full bg-blue-900 text-white py-2 rounded-md hover:bg-blue-800 transition">
        Register
    </button>
</form>

    </div>
</div>
@endsection