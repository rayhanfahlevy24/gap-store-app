@extends('admin.layouts.app')

@section('content')

<!-- Title -->
<div class="mb-8">
    <h1 class="text-2xl font-bold">Admin Panel</h1>
</div>

<!-- Stat Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-sm text-gray-700 font-medium">Total Products</h3>
        <p class="text-3xl font-bold mt-3">
            {{ \App\Models\Product::count() }}
        </p>
    </div>

    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-sm text-gray-700 font-medium">Total Stocks</h3>
        <p class="text-3xl font-bold mt-3">
        {{ \App\Models\Product::sum('stock') }}
        </p>
    </div>

    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-sm text-gray-700 font-medium">Total User</h3>
        <p class="text-3xl font-bold mt-3">
            {{ \App\Models\User::count() }}
        </p>
    </div>

    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-sm text-gray-700 font-medium">Total Purchases</h3>
        <p class="text-3xl font-bold mt-3">
    {{ number_format(
        \App\Models\OrderItem::sum(\DB::raw('quantity * price')),
        0, ',', '.'
    ) }}
</p>
    </div>

</div>

@endsection