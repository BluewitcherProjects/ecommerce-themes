@extends('theme::layouts.app', ['title' => 'Checkout'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center space-x-2">
            @if(isset($currentTenant) && $currentTenant)
            <li><a href="{{ route('store.home', ['tenant' => $currentTenant->slug]) }}" class="text-gray-500 hover:text-primary-600">Home</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><a href="{{ route('store.cart', ['tenant' => $currentTenant->slug]) }}" class="text-gray-500 hover:text-primary-600">Cart</a></li>
            @else
            <li><a href="{{ url('/') }}" class="text-gray-500 hover:text-primary-600">Home</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><a href="{{ url('/cart') }}" class="text-gray-500 hover:text-primary-600">Cart</a></li>
            @endif
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">Checkout</span></li>
        </ol>
    </nav>

    <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

    @if(isset($currentTenant) && $currentTenant)
    <form action="{{ route('store.checkout.process', ['tenant' => $currentTenant->slug]) }}" method="POST" x-data="checkoutForm()">
    @else
    <form action="{{ url('/checkout/process') }}" method="POST" x-data="checkoutForm()">
    @endif
        @csrf
        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Contact Information -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Contact Information</h2>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                            <input type="text" name="billing_first_name" required
                                   value="{{ old('billing_first_name', $user->first_name ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            @error('billing_first_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                            <input type="text" name="billing_last_name" required
                                   value="{{ old('billing_last_name', $user->last_name ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            @error('billing_last_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" name="billing_email" required
                                   value="{{ old('billing_email', $user->email ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            @error('billing_email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" name="billing_phone"
                                   value="{{ old('billing_phone', $user->phone ?? '') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                    </div>
                </div>

                <!-- Billing Address -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Billing Address</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Street Address *</label>
                            <input type="text" name="billing_address_line_1" required
                                   value="{{ old('billing_address_line_1') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            @error('billing_address_line_1') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Apartment, suite, etc.</label>
                            <input type="text" name="billing_address_line_2"
                                   value="{{ old('billing_address_line_2') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                                <input type="text" name="billing_city" required
                                       value="{{ old('billing_city') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                @error('billing_city') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">State *</label>
                                <input type="text" name="billing_state" required
                                       value="{{ old('billing_state') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                @error('billing_state') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">ZIP Code *</label>
                                <input type="text" name="billing_postal_code" required
                                       value="{{ old('billing_postal_code') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                @error('billing_postal_code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Country *</label>
                            <select name="billing_country" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Select Country</option>
                                <option value="US" {{ old('billing_country') === 'US' ? 'selected' : '' }}>United States</option>
                                <option value="CA" {{ old('billing_country') === 'CA' ? 'selected' : '' }}>Canada</option>
                                <option value="GB" {{ old('billing_country') === 'GB' ? 'selected' : '' }}>United Kingdom</option>
                                <option value="IN" {{ old('billing_country') === 'IN' ? 'selected' : '' }}>India</option>
                                <option value="AU" {{ old('billing_country') === 'AU' ? 'selected' : '' }}>Australia</option>
                            </select>
                            @error('billing_country') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="same_as_billing" value="1" x-model="sameAsBilling"
                                   class="w-5 h-5 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-3 text-gray-700">Shipping address same as billing</span>
                        </label>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-white rounded-xl shadow-sm p-6" x-show="!sameAsBilling" x-collapse>
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Shipping Address</h2>
                    <div class="space-y-4">
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                <input type="text" name="shipping_first_name"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                <input type="text" name="shipping_last_name"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Street Address *</label>
                            <input type="text" name="shipping_address_line_1"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Apartment, suite, etc.</label>
                            <input type="text" name="shipping_address_line_2"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
                                <input type="text" name="shipping_city"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">State *</label>
                                <input type="text" name="shipping_state"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">ZIP Code *</label>
                                <input type="text" name="shipping_postal_code"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Country *</label>
                            <select name="shipping_country"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                <option value="">Select Country</option>
                                <option value="US">United States</option>
                                <option value="CA">Canada</option>
                                <option value="GB">United Kingdom</option>
                                <option value="IN">India</option>
                                <option value="AU">Australia</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Shipping Method</h2>
                    <div class="space-y-3">
                        @foreach($shippingMethods ?? [['id' => 'standard', 'name' => 'Standard Shipping', 'description' => '5-7 business days', 'price' => 5.00], ['id' => 'express', 'name' => 'Express Shipping', 'description' => '2-3 business days', 'price' => 15.00]] as $method)
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-primary-500 transition"
                               :class="shippingMethod === '{{ $method['id'] }}' ? 'border-primary-600 bg-primary-50' : 'border-gray-200'">
                            <input type="radio" name="shipping_method" value="{{ $method['id'] }}"
                                   x-model="shippingMethod" @change="updateTotals()"
                                   class="w-5 h-5 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <div class="ml-4 flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-medium text-gray-900">{{ $method['name'] }}</span>
                                    <span class="font-semibold text-gray-900">${{ number_format($method['price'], 2) }}</span>
                                </div>
                                <p class="text-sm text-gray-500">{{ $method['description'] }}</p>
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Payment Method</h2>
                    <div class="space-y-3">
                        @foreach($paymentGateways ?? [['id' => 'cod', 'name' => 'Cash on Delivery'], ['id' => 'stripe', 'name' => 'Credit/Debit Card']] as $gateway)
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:border-primary-500 transition"
                               :class="paymentGateway === '{{ $gateway['id'] }}' ? 'border-primary-600 bg-primary-50' : 'border-gray-200'">
                            <input type="radio" name="payment_gateway" value="{{ $gateway['id'] }}"
                                   x-model="paymentGateway" required
                                   class="w-5 h-5 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="ml-4 font-medium text-gray-900">{{ $gateway['name'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Order Notes -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Additional Information</h2>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Order Notes (optional)</label>
                        <textarea name="notes" rows="3"
                                  placeholder="Notes about your order, e.g. special delivery instructions"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>

                    <div class="space-y-4 mb-6">
                        @foreach($cart->items ?? [] as $item)
                        <div class="flex items-center space-x-4">
                            <div class="relative">
                                <img src="{{ $item->product->primary_image_url ?? '/images/placeholder.jpg' }}"
                                     alt="{{ $item->product->name ?? 'Product' }}"
                                     class="w-16 h-16 object-cover rounded-lg">
                                <span class="absolute -top-2 -right-2 w-6 h-6 bg-gray-500 text-white text-xs rounded-full flex items-center justify-center">
                                    {{ $item->quantity }}
                                </span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-gray-900 truncate">{{ $item->product->name ?? 'Product' }}</p>
                                <p class="text-sm text-gray-500">${{ number_format($item->unit_price, 2) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-gray-900">${{ number_format($item->total_price, 2) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="border-t pt-4 space-y-3 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span>${{ number_format($totals['subtotal'] ?? 0, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping</span>
                            <span x-text="'$' + shipping.toFixed(2)"></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tax</span>
                            <span>${{ number_format($totals['tax'] ?? 0, 2) }}</span>
                        </div>
                    </div>

                    <div class="flex justify-between text-xl font-bold text-gray-900 mb-6 border-t pt-4">
                        <span>Total</span>
                        <span x-text="'$' + total.toFixed(2)"></span>
                    </div>

                    <button type="submit"
                            class="w-full py-4 bg-primary-600 text-white text-center font-semibold rounded-lg hover:bg-primary-700 transition">
                        Place Order
                    </button>

                    <p class="mt-4 text-sm text-gray-500 text-center">
                        By placing your order, you agree to our
                        <a href="{{ url('/terms') }}" class="text-primary-600 hover:underline">Terms of Service</a> and
                        <a href="{{ url('/privacy') }}" class="text-primary-600 hover:underline">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function checkoutForm() {
    return {
        sameAsBilling: true,
        shippingMethod: 'standard',
        paymentGateway: 'cod',
        subtotal: {{ $totals['subtotal'] ?? 0 }},
        shipping: 5.00,
        tax: {{ $totals['tax'] ?? 0 }},
        total: {{ ($totals['subtotal'] ?? 0) + 5 + ($totals['tax'] ?? 0) }},

        updateTotals() {
            const shippingCosts = {
                'standard': 5.00,
                'express': 15.00,
                'overnight': 25.00
            };
            this.shipping = shippingCosts[this.shippingMethod] || 0;
            this.total = this.subtotal + this.shipping + this.tax;
        }
    }
}
</script>
@endsection
