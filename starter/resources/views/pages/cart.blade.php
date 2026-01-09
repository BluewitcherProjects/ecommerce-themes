@extends('theme::layouts.app', ['title' => 'Shopping Cart'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="cartPage()">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center space-x-2">
            <li><a href="{{ url('/') }}" class="text-gray-500 hover:text-primary-600">Home</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">Shopping Cart</span></li>
        </ol>
    </nav>

    <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

    <template x-if="loading">
        <div class="flex items-center justify-center py-16">
            <svg class="animate-spin h-10 w-10 text-primary-600" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
        </div>
    </template>

    <template x-if="!loading && items.length === 0">
        <div class="text-center py-16 bg-white rounded-2xl shadow-sm">
            <svg class="mx-auto h-24 w-24 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <h2 class="mt-6 text-2xl font-semibold text-gray-900">Your cart is empty</h2>
            <p class="mt-2 text-gray-500">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ url('/shop') }}"
               class="mt-8 inline-flex items-center px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Continue Shopping
            </a>
        </div>
    </template>

    <template x-if="!loading && items.length > 0">
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                <template x-for="item in items" :key="item.id">
                    <div class="bg-white rounded-xl shadow-sm p-6 flex items-start space-x-6">
                        <img :src="item.product_image || '/images/placeholder.jpg'" :alt="item.product_name"
                             class="w-24 h-24 object-cover rounded-lg flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-medium text-gray-900 text-lg" x-text="item.product_name"></h3>
                                    <p class="text-sm text-gray-500 mt-1" x-show="item.options && Object.keys(item.options).length > 0">
                                        <template x-for="(value, key) in item.options" :key="key">
                                            <span class="mr-2" x-text="key + ': ' + value"></span>
                                        </template>
                                    </p>
                                </div>
                                <button @click="removeItem(item.id)"
                                        class="text-gray-400 hover:text-red-500 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-4 flex items-center justify-between">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button @click="updateQuantity(item.id, item.quantity - 1)"
                                            class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition rounded-l-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                        </svg>
                                    </button>
                                    <span class="w-12 text-center font-medium" x-text="item.quantity"></span>
                                    <button @click="updateQuantity(item.id, item.quantity + 1)"
                                            class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition rounded-r-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="text-right">
                                    <p class="text-lg font-semibold text-gray-900">$<span x-text="item.total_price.toFixed(2)"></span></p>
                                    <p class="text-sm text-gray-500">$<span x-text="item.unit_price.toFixed(2)"></span> each</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Continue Shopping -->
                <div class="flex items-center justify-between pt-4">
                    <a href="{{ url('/shop') }}"
                       class="text-primary-600 hover:text-primary-700 font-medium flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Continue Shopping
                    </a>
                    <button @click="clearCart()"
                            class="text-red-600 hover:text-red-700 font-medium flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Clear Cart
                    </button>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal (<span x-text="itemCount"></span> items)</span>
                            <span>$<span x-text="subtotal.toFixed(2)"></span></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span class="text-green-600">Calculated at checkout</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tax</span>
                            <span>Calculated at checkout</span>
                        </div>
                    </div>

                    <!-- Coupon Code -->
                    <div class="border-t border-b py-4 mb-6">
                        <div class="flex space-x-2">
                            <input type="text" placeholder="Coupon code"
                                   class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <button class="px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition">
                                Apply
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-between text-xl font-bold text-gray-900 mb-6">
                        <span>Total</span>
                        <span>$<span x-text="subtotal.toFixed(2)"></span></span>
                    </div>

                    @if(isset($currentTenant) && $currentTenant)
                    <a href="{{ route('store.checkout', ['tenant' => $currentTenant->slug]) }}"
                       class="block w-full py-4 bg-primary-600 text-white text-center font-semibold rounded-lg hover:bg-primary-700 transition">
                        Proceed to Checkout
                    </a>
                    @else
                    <a href="{{ url('/checkout') }}"
                       class="block w-full py-4 bg-primary-600 text-white text-center font-semibold rounded-lg hover:bg-primary-700 transition">
                        Proceed to Checkout
                    </a>
                    @endif

                    <div class="mt-6 flex items-center justify-center space-x-4 text-gray-400">
                        <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z"/>
                        </svg>
                        <span class="text-sm">Secure 256-bit SSL encryption</span>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
function cartPage() {
    return {
        loading: true,
        items: [],
        subtotal: 0,
        itemCount: 0,

        init() {
            this.fetchCart();
            window.addEventListener('cart-updated', () => this.fetchCart());
        },

        async fetchCart() {
            try {
                const response = await fetch('/cart', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();
                this.items = data.items || [];
                this.subtotal = data.subtotal || 0;
                this.itemCount = data.item_count || 0;
            } catch (error) {
                console.error('Failed to fetch cart:', error);
            } finally {
                this.loading = false;
            }
        },

        async updateQuantity(itemId, quantity) {
            if (quantity < 1) {
                return this.removeItem(itemId);
            }

            try {
                const response = await fetch(`/cart/item/${itemId}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ quantity })
                });
                const data = await response.json();
                if (data.success) {
                    this.fetchCart();
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: data.cart }));
                }
            } catch (error) {
                console.error('Failed to update quantity:', error);
            }
        },

        async removeItem(itemId) {
            try {
                const response = await fetch(`/cart/item/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    this.fetchCart();
                    window.dispatchEvent(new CustomEvent('cart-updated'));
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: 'Item removed from cart', type: 'success' }
                    }));
                }
            } catch (error) {
                console.error('Failed to remove item:', error);
            }
        },

        async clearCart() {
            if (!confirm('Are you sure you want to clear your cart?')) return;

            try {
                const response = await fetch('/cart/clear', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    this.fetchCart();
                    window.dispatchEvent(new CustomEvent('cart-updated'));
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: 'Cart cleared', type: 'success' }
                    }));
                }
            } catch (error) {
                console.error('Failed to clear cart:', error);
            }
        }
    }
}
</script>
@endsection
