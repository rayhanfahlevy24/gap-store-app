@extends('admin.layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-2xl font-bold">Admin Panel</h1>
</div>

<div class="mb-6">
    <h2 class="text-xl font-bold">Orders</h2>
    <p class="text-gray-400 text-sm">Manage customer orders</p>
</div>

<div class="border border-gray-200 rounded-xl p-6">
    <h3 class="text-lg font-bold mb-1">All Orders</h3>
    <p class="text-gray-400 text-sm mb-6">{{ $orders->count() }} order</p>

    @forelse($orders as $order)

        @foreach($order->items as $item)
        <div class="flex items-start gap-6 border border-gray-200 rounded-xl p-4 mb-4">

            <!-- Product Image -->
            <div class="w-40 h-40 flex-shrink-0 bg-gray-50 rounded-lg overflow-hidden border border-gray-100">
                <img src="{{ asset('storage/' . $item->product->image) }}"
                     class="w-full h-full object-contain">
            </div>

            <!-- Details -->
            <div class="flex-1">
                <h4 class="font-semibold text-base">
                    {{ $item->product->name }}
                </h4>

                <p class="text-sm font-medium mt-2">Quantity = {{ $item->quantity }}</p>

                <p class="text-sm font-medium mt-1">
                    Total Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                </p>

                <p class="text-sm mt-3 text-gray-600">
                    Buyer = {{ $order->user->email }}
                </p>

                <p class="text-sm mt-2 text-gray-500">
                    {{ $order->order_date->format('d M Y - H:i') }}
                </p>
            </div>

        </div>
        @endforeach

    @empty
        <p class="text-gray-400 text-sm">No orders yet.</p>
    @endforelse
</div>

@endsection