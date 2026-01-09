<!-- Cart Drawer Overlay -->
<div x-show="cartOpen" x-cloak
     class="fixed inset-0 z-50"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="cartOpen = false"></div>

    <!-- Cart Panel -->
    <div class="fixed inset-y-0 right-0 w-full max-w-md bg-white shadow-xl flex flex-col"
         x-show="cartOpen"
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         x-data="cartDrawer()">

        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-4 border-b">
            <h2 class="text-lg font-semibold text-gray-900">Shopping Cart</h2>
            <button @click="cartOpen = false" class="p-2 text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto py-4 px-4">
            <template x-if="loading">
                <div class="flex items-center justify-center h-32">
                    <svg class="animate-spin h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </div>
            </template>

            <template x-if="!loading && items.length === 0">
                <div class="text-center py-8">
                    <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <p class="mt-4 text-gray-500">Your cart is empty</p>
                    <a href="{{ url('/shop') }}" @click="cartOpen = false"
                       class="mt-4 inline-block text-primary-600 hover:text-primary-700 font-medium">
                        Continue Shopping
                    </a>
                </div>
            </template>

            <template x-if="!loading && items.length > 0">
                <div class="space-y-4">
                    <template x-for="item in items" :key="item.id">
                        <div class="flex items-center space-x-4 bg-gray-50 rounded-lg p-3">
                            <img :src="item.product_image || '/images/placeholder.jpg'" :alt="item.product_name"
                                 class="w-16 h-16 object-cover rounded-lg">
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-gray-900 truncate" x-text="item.product_name"></h4>
                                <p class="text-sm text-gray-500">
                                    $<span x-text="item.unit_price.toFixed(2)"></span>
                                </p>
                                <div class="flex items-center mt-1">
                                    <button @click="updateQuantity(item.id, item.quantity - 1)"
                                            class="w-6 h-6 flex items-center justify-center text-gray-500 hover:text-gray-700 border rounded">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                        </svg>
                                    </button>
                                    <span class="mx-2 text-sm" x-text="item.quantity"></span>
                                    <button @click="updateQuantity(item.id, item.quantity + 1)"
                                            class="w-6 h-6 flex items-center justify-center text-gray-500 hover:text-gray-700 border rounded">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-900">$<span x-text="item.total_price.toFixed(2)"></span></p>
                                <button @click="removeItem(item.id)"
                                        class="mt-1 text-red-500 hover:text-red-700 text-sm">
                                    Remove
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>

        <!-- Footer -->
        <template x-if="!loading && items.length > 0">
            <div class="border-t px-4 py-4 space-y-4">
                <div class="flex items-center justify-between text-lg font-semibold">
                    <span>Subtotal</span>
                    <span>$<span x-text="subtotal.toFixed(2)"></span></span>
                </div>
                <p class="text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
                <div class="grid grid-cols-2 gap-3">
                    @if(isset($currentTenant) && $currentTenant)
                    <a href="{{ route('store.cart', ['tenant' => $currentTenant->slug]) }}" @click="cartOpen = false"
                       class="py-3 text-center font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
                        View Cart
                    </a>
                    <a href="{{ route('store.checkout', ['tenant' => $currentTenant->slug]) }}" @click="cartOpen = false"
                       class="py-3 text-center font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700">
                        Checkout
                    </a>
                    @else
                    <a href="{{ url('/cart') }}" @click="cartOpen = false"
                       class="py-3 text-center font-medium text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
                        View Cart
                    </a>
                    <a href="{{ url('/checkout') }}" @click="cartOpen = false"
                       class="py-3 text-center font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700">
                        Checkout
                    </a>
                    @endif
                </div>
            </div>
        </template>
    </div>
</div>

<script>
function cartDrawer() {
    return {
        loading: true,
        items: [],
        subtotal: 0,

        init() {
            this.fetchCart();
            window.addEventListener('cart-updated', (e) => {
                if (e.detail) {
                    this.items = e.detail.items || [];
                    this.subtotal = e.detail.subtotal || 0;
                } else {
                    this.fetchCart();
                }
            });
        },

        async fetchCart() {
            try {
                const response = await fetch('/cart', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await response.json();
                this.items = data.items || [];
                this.subtotal = data.subtotal || 0;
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
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: data.cart }));
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: 'Item removed from cart', type: 'success' }
                    }));
                }
            } catch (error) {
                console.error('Failed to remove item:', error);
            }
        }
    }
}
</script>
