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

            <div>
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Enter your email" required>
            </div>

            <div>
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600"
                    placeholder="Enter your password" required>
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