@extends('admin.layouts.app')

@section('content')

<div x-data="{
    showAdd: false,
    showEdit: false,
    editProduct: { id: '', name: '', sku: '', stock: '', price: '', description: '' }
}">

    <!-- Page Title -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold">Admin Panel</h1>
    </div>

    <!-- Products Header -->
    <div class="flex justify-between items-start mb-6">
        <div>
            <h2 class="text-xl font-bold">Products</h2>
            <p class="text-gray-400 text-sm">Manage your product catalog</p>
        </div>

        <button @click="showAdd = true"
            class="border bg-black text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-gray-800 transition">
            + Add Product
        </button>
    </div>

    <!-- Product List Card -->
    <div class="border border-gray-200 rounded-xl p-6">
        <h3 class="text-lg font-bold mb-1">Product List</h3>
        <p class="text-gray-400 text-sm mb-6">{{ $products->count() }} products</p>

        @forelse($products as $product)
            <div class="flex items-start gap-6 border border-gray-200 rounded-xl p-4 mb-4">
                <!-- Product Image -->
                <div class="w-40 h-40 flex-shrink-0 bg-gray-50 rounded-lg overflow-hidden border border-gray-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-300 text-xs">No Image</div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="flex-1">
                    <h4 class="font-semibold text-base">{{ $product->name }}</h4>
                    <p class="text-gray-400 text-sm mt-1 mb-3 line-clamp-2">{{ $product->description }}</p>
                    <p class="text-sm font-medium">Stock: {{ $product->stock }}</p>
                    <p class="text-sm font-medium mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                    <div class="flex gap-3 mt-4">
                        <button
                            @click="editProduct = {
                                id: {{ $product->id }},
                                name: '{{ addslashes($product->name) }}',
                                sku: '{{ addslashes($product->sku) }}',
                                stock: '{{ $product->stock }}',
                                price: '{{ $product->price }}',
                                description: '{{ addslashes($product->description) }}'
                            }; showEdit = true"
                            class="border bg-black text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-gray-800 transition">
                            Edit Product
                        </button>

                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="border bg-[#C20E0E] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#940000] transition">
                                Delete Product
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-sm">No products yet. Click "+ Add Product" to create one.</p>
        @endforelse
    </div>

    <!-- ADD PRODUCT MODAL -->
    <div x-show="showAdd" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">

        <div class="bg-white w-full max-w-lg rounded-xl p-6 shadow-lg"
             @click.away="showAdd = false">

            <h3 class="text-xl font-bold mb-6">New Product</h3>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Row 1: Name + SKU -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g., Wireless Phone"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">SKU <span class="text-red-500">*</span></label>
                        <input type="text" name="sku" required placeholder="e.g., WH-001"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                </div>

                <!-- Row 2: Stock + Price -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Current Stock <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" required value="0"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Price <span class="text-red-500">*</span></label>
                        <input type="number" name="price" required value="0"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Description <span class="text-red-500">*</span></label>
                    <textarea name="description" required rows="3" placeholder="Product description.."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black resize-none"></textarea>
                </div>

                <!-- Image -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Image <span class="text-red-500">*</span></label>
                    <input type="file" name="image" required accept="image/*"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="showAdd = false"
                        class="border border-gray-300 text-sm font-medium px-5 py-2 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-black text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-gray-800 transition">
                        Create Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- EDIT PRODUCT MODAL -->
    <div x-show="showEdit" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50">

        <div class="bg-white w-full max-w-lg rounded-xl p-6 shadow-lg"
             @click.away="showEdit = false">

            <h3 class="text-xl font-bold mb-6">Edit Product</h3>

            <form :action="'/admin/products/' + editProduct.id" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Row 1: Name + SKU -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" required x-model="editProduct.name"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">SKU <span class="text-red-500">*</span></label>
                        <input type="text" name="sku" required x-model="editProduct.sku"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                </div>

                <!-- Row 2: Stock + Price -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium mb-1">Current Stock <span class="text-red-500">*</span></label>
                        <input type="number" name="stock" required x-model="editProduct.stock"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Price <span class="text-red-500">*</span></label>
                        <input type="number" name="price" required x-model="editProduct.price"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black">
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Description <span class="text-red-500">*</span></label>
                    <textarea name="description" required rows="3" x-model="editProduct.description"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-black resize-none"></textarea>
                </div>

                <!-- Image (optional on edit) -->
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-1">Image <span class="text-gray-400 text-xs">(leave empty to keep current)</span></label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3">
                    <button type="button" @click="showEdit = false"
                        class="border border-gray-300 text-sm font-medium px-5 py-2 rounded-lg hover:bg-gray-50 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="bg-black text-white text-sm font-medium px-5 py-2 rounded-lg hover:bg-gray-800 transition">
                        Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- SUCCESS TOAST -->
@if(session('success'))
<div 
    x-data="{ show: true }"
    x-show="show"
    x-transition
    x-init="setTimeout(() => show = false, 2000)"
    class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50"
>
    {{ session('success') }}
</div>
@endif

<!-- ERROR TOAST (DELETE) -->
@if(session('error'))
<div 
    x-data="{ show: true }"
    x-show="show"
    x-transition
    x-init="setTimeout(() => show = false, 2000)"
    class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50"
>
    {{ session('error') }}
</div>
@endif

</div>

@endsection