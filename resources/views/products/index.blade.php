@extends('layouts.app')

@section('content')
<div 
    x-data="productPage()" 
    class="min-h-screen bg-gray-100 py-10 px-6"
>

    <!-- Product Grid -->
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($products as $product)
        <div class="bg-white rounded-xl shadow p-6 text-center">
            <img src="{{ asset('storage/'.$product->image) }}" 
                 class="h-48 mx-auto mb-4 object-contain">

            <h3 class="font-semibold text-lg">{{ $product->name }}</h3>
            <p class="text-gray-500 mb-2">Rp {{ number_format($product->price,0,',','.') }}</p>

            <button 
                @click="openModal({{ $product }})"
                class="mt-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700"
            >
                Buy
            </button>
        </div>
        @endforeach
    </div>

    <!-- MODAL -->
    <div 
        x-show="showModal"
        x-transition
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center"
        x-cloak
    >
        <div class="bg-white rounded-xl p-8 w-full max-w-md relative">

            <button 
                @click="closeModal"
                class="absolute top-4 right-4 text-gray-500"
            >
                ✕
            </button>

            <h2 class="text-center font-bold mb-4">Product Details</h2>

            <template x-if="selectedProduct">
                <div class="text-center">
                    <img 
                        :src="'/storage/' + selectedProduct.image"
                        class="h-40 mx-auto mb-4 object-contain"
                    >

                    <h3 class="font-semibold text-lg" x-text="selectedProduct.name"></h3>

                    <p class="text-gray-600">
                        Harga Satuan:
                        Rp <span x-text="formatPrice(selectedProduct.price)"></span>
                    </p>

                    <p class="text-lg font-bold mt-2">
                        Total:
                        Rp <span x-text="formatPrice(selectedProduct.price * qty)"></span>
                    </p>

                    <!-- Quantity -->
                    <div class="flex justify-center items-center gap-3 my-4">
                        <button @click="qty > 1 ? qty-- : qty"
                            class="px-3 py-1 bg-gray-200 rounded">-</button>

                        <span x-text="qty"></span>

                        <button @click="qty++"
                            class="px-3 py-1 bg-gray-200 rounded">+</button>
                    </div>

                    <!-- Submit Form -->
                    <form method="POST" action="{{ route('orders.store') }}">
                        @csrf
                        <input type="hidden" name="product_id" :value="selectedProduct.id">
                        <input type="hidden" name="quantity" :value="qty">

                        <button 
                            type="submit"
                            class="w-full bg-black text-white py-2 rounded-lg hover:bg-gray-800"
                        >
                            Buy
                        </button>
                    </form>
                </div>
            </template>

        </div>
    </div>

</div>

<script>
function productPage() {
    return {
        showModal: false,
        selectedProduct: null,
        qty: 1,

        openModal(product) {
            this.selectedProduct = product
            this.qty = 1
            this.showModal = true
        },

        closeModal() {
            this.showModal = false
        },

        formatPrice(price) {
            return new Intl.NumberFormat('id-ID').format(price)
        }
    }
}
</script>
@endsection