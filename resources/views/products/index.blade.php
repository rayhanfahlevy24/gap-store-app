@extends('layouts.app')

@section('content')
<div 
    x-data="productPage()" 
    class="min-h-screen bg-white py-10 px-6"
>

    <!-- Product Grid -->
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach($products as $product)
        <div class="border border-gray-200 bg-white rounded-xl shadow p-6 text-center hover:shadow-lg transition">

            <!-- Product Image -->
            <img src="{{ asset('storage/'.$product->image) }}" 
                 class="h-48 mx-auto mb-4 object-contain">

            <!-- Product Name -->
            <h3 class="font-semibold text-lg">{{ $product->name }}</h3>

            <!-- Price -->
            <p class="text-gray-500 mb-1">
                Rp {{ number_format($product->price,0,',','.') }}
            </p>

            <!-- Current Stock -->
            <p class="text-sm mb-3 
                {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                Current Stock: {{ $product->stock }}
            </p>

            <!-- Buy Button -->
            <button 
                @click="openModal({{ $product }})"
                {{ $product->stock <= 0 ? 'disabled' : '' }}
                class="mt-2 bg-[#01119B] text-white px-4 py-2 rounded-lg 
                       hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
                {{ $product->stock > 0 ? 'Buy' : 'Out of Stock' }}
            </button>

        </div>
        @endforeach
    </div>

    <!-- MODAL -->
    <div 
        x-show="showModal"
        x-transition
        class="fixed inset-0 bg-black/50 flex items-center justify-center"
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
                        Unit Price:
                        Rp <span x-text="formatPrice(selectedProduct.price)"></span>
                    </p>

                    <!-- Show Current Stock in Modal -->
                    <p class="text-sm text-gray-500 mt-1">
                        Current Stock:
                        <span x-text="selectedProduct.stock"></span>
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

                        <button 
                            @click="qty < selectedProduct.stock ? qty++ : qty"
                            class="px-3 py-1 bg-gray-200 rounded">
                            +
                        </button>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        @click="submitOrder"
                        :disabled="isLoading"
                        class="w-full bg-[#01119B] text-white py-2 rounded-lg 
                               hover:bg-blue-700 disabled:bg-gray-400"
                    >
                        <span x-show="!isLoading">Buy</span>
                        <span x-show="isLoading">Loading...</span>
                    </button>
                </div>
            </template>

        </div>
    </div>

    <!-- Success Alert -->
    <div 
        x-show="showSuccess"
        x-transition
        class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg"
        x-cloak
    >
        <p x-text="successMessage"></p>
    </div>

    <!-- Error Alert -->
    <div 
        x-show="showError"
        x-transition
        class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg"
        x-cloak
    >
        <p x-text="errorMessage"></p>
    </div>

</div>

<script>
function productPage() {
    return {
        showModal: false,
        selectedProduct: null,
        qty: 1,
        isLoading: false,
        showSuccess: false,
        successMessage: '',
        showError: false,
        errorMessage: '',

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
        },

        async submitOrder() {
            this.isLoading = true
            
            try {
                const response = await fetch('{{ route("orders.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        product_id: this.selectedProduct.id,
                        quantity: this.qty
                    })
                })

                const data = await response.json()

                if (data.success) {
                    this.showSuccess = true
                    this.successMessage = data.message
                    this.closeModal()
                    
                    setTimeout(() => {
                        this.showSuccess = false
                        location.reload() 
                    }, 1500)
                } else {
                    this.showError = true
                    this.errorMessage = data.message
                    
                    setTimeout(() => {
                        this.showError = false
                    }, 3000)
                }
            } catch (error) {
                this.showError = true
                this.errorMessage = 'An error occurred while processing the order.'
                
                setTimeout(() => {
                    this.showError = false
                }, 3000)
            } finally {
                this.isLoading = false
            }
        }
    }
}
</script>
@endsection