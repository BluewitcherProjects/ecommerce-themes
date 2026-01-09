@extends('theme::layouts.app', ['title' => $product->name ?? 'Product Details'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center space-x-2">
            <li><a href="{{ route('store.home', ['tenant' => $currentTenant->slug]) }}" class="text-gray-500 hover:text-primary-600">Home</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><a href="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}" class="text-gray-500 hover:text-primary-600">Shop</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">{{ $product->name ?? 'Product' }}</span></li>
        </ol>
    </nav>

    <div class="grid lg:grid-cols-2 gap-12" x-data="productDetail()">
        <!-- Product Images -->
        <div class="space-y-4">
            <div class="aspect-square bg-gray-100 rounded-2xl overflow-hidden">
                <img :src="selectedImage" alt="{{ $product->name ?? 'Product' }}"
                     class="w-full h-full object-cover" id="main-image">
            </div>
            <div class="grid grid-cols-4 gap-4">
                @foreach(($product->images ?? []) as $index => $image)
                <button @click="selectedImage = '{{ $image->url }}'"
                        class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 transition"
                        :class="selectedImage === '{{ $image->url }}' ? 'border-primary-600' : 'border-transparent'">
                    <img src="{{ $image->url }}" alt="Thumbnail {{ $index + 1 }}" class="w-full h-full object-cover">
                </button>
                @endforeach
                @if(empty($product->images ?? []))
                @foreach(range(1, 4) as $i)
                <button class="aspect-square bg-gray-100 rounded-lg overflow-hidden border-2 border-transparent hover:border-primary-600 transition">
                    <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=200&h=200&fit=crop"
                         alt="Thumbnail {{ $i }}" class="w-full h-full object-cover">
                </button>
                @endforeach
                @endif
            </div>
        </div>

        <!-- Product Info -->
        <div>
            <div class="mb-4">
                <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">In Stock</span>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name ?? 'Premium Wireless Headphones' }}</h1>

            <div class="flex items-center space-x-4 mb-6">
                <div class="flex text-yellow-400">
                    @foreach(range(1, 5) as $star)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endforeach
                </div>
                <span class="text-gray-600">4.8 (124 reviews)</span>
                <span class="text-gray-400">|</span>
                <span class="text-gray-600">500+ sold</span>
            </div>

            <div class="mb-6">
                <div class="flex items-baseline space-x-3">
                    <span class="text-4xl font-bold text-gray-900">${{ number_format($product->price ?? 199.99, 2) }}</span>
                    @if(($product->compare_at_price ?? 0) > 0)
                    <span class="text-xl text-gray-400 line-through">${{ number_format($product->compare_at_price, 2) }}</span>
                    <span class="px-2 py-1 bg-red-100 text-red-700 text-sm font-semibold rounded">
                        -{{ round((1 - ($product->price / $product->compare_at_price)) * 100) }}%
                    </span>
                    @endif
                </div>
            </div>

            <p class="text-gray-600 mb-8 leading-relaxed">
                {{ $product->description ?? 'Experience premium sound quality with our wireless headphones. Featuring advanced noise cancellation technology, 30-hour battery life, and ultra-comfortable ear cushions for all-day listening.' }}
            </p>

            <!-- Color Selection -->
            <div class="mb-6">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Color</h3>
                <div class="flex space-x-3">
                    @foreach(['Black', 'White', 'Blue', 'Rose Gold'] as $color)
                    <button @click="selectedColor = '{{ $color }}'"
                            class="w-10 h-10 rounded-full border-2 transition"
                            :class="selectedColor === '{{ $color }}' ? 'border-primary-600 ring-2 ring-primary-200' : 'border-gray-200'"
                            style="background-color: {{ $color === 'Black' ? '#1f2937' : ($color === 'White' ? '#f9fafb' : ($color === 'Blue' ? '#3b82f6' : '#f4c7ab')) }}">
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Quantity -->
            <div class="mb-8">
                <h3 class="text-sm font-medium text-gray-900 mb-3">Quantity</h3>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center border border-gray-300 rounded-lg">
                        <button @click="quantity > 1 && quantity--"
                                class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </button>
                        <input type="number" x-model="quantity" min="1"
                               class="w-16 h-10 text-center border-x border-gray-300 focus:outline-none">
                        <button @click="quantity++"
                                class="w-10 h-10 flex items-center justify-center text-gray-600 hover:bg-gray-100 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </button>
                    </div>
                    <span class="text-gray-500">Only 12 items left!</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex space-x-4 mb-8">
                <button @click="addToCartWithOptions()"
                        class="flex-1 py-4 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition flex items-center justify-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Add to Cart</span>
                </button>
                <button class="px-4 py-4 border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
            </div>

            <!-- Product Meta -->
            <div class="border-t pt-6 space-y-3">
                <div class="flex items-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Free shipping on orders over $50</span>
                </div>
                <div class="flex items-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>30-day return policy</span>
                </div>
                <div class="flex items-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Secure checkout</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Tabs -->
    <div class="mt-16" x-data="{ activeTab: 'description' }">
        <div class="border-b border-gray-200">
            <nav class="flex space-x-8">
                <button @click="activeTab = 'description'"
                        class="py-4 px-1 border-b-2 font-medium transition"
                        :class="activeTab === 'description' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                    Description
                </button>
                <button @click="activeTab = 'specifications'"
                        class="py-4 px-1 border-b-2 font-medium transition"
                        :class="activeTab === 'specifications' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                    Specifications
                </button>
                <button @click="activeTab = 'reviews'"
                        class="py-4 px-1 border-b-2 font-medium transition"
                        :class="activeTab === 'reviews' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700'">
                    Reviews (124)
                </button>
            </nav>
        </div>

        <div class="py-8">
            <div x-show="activeTab === 'description'" class="prose max-w-none">
                <p>{{ $product->full_description ?? 'Our premium wireless headphones deliver an exceptional audio experience with crystal-clear sound and deep, rich bass. The advanced active noise cancellation technology blocks out ambient noise, letting you focus on your music, podcasts, or calls.' }}</p>
                <h3>Key Features</h3>
                <ul>
                    <li>40mm custom-tuned drivers for superior sound</li>
                    <li>Active Noise Cancellation with transparency mode</li>
                    <li>30-hour battery life with fast charging</li>
                    <li>Bluetooth 5.0 with multipoint connection</li>
                    <li>Premium protein leather ear cushions</li>
                    <li>Foldable design with carrying case included</li>
                </ul>
            </div>

            <div x-show="activeTab === 'specifications'" class="space-y-4">
                <div class="grid md:grid-cols-2 gap-4">
                    @foreach([
                        ['Driver Size', '40mm'],
                        ['Frequency Response', '20Hz - 20kHz'],
                        ['Impedance', '32 Ohms'],
                        ['Bluetooth Version', '5.0'],
                        ['Battery Life', 'Up to 30 hours'],
                        ['Charging Time', '2 hours'],
                        ['Weight', '250g'],
                        ['Warranty', '2 years']
                    ] as $spec)
                    <div class="flex justify-between py-3 border-b border-gray-100">
                        <span class="text-gray-600">{{ $spec[0] }}</span>
                        <span class="font-medium text-gray-900">{{ $spec[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div x-show="activeTab === 'reviews'" class="space-y-6">
                @foreach(range(1, 3) as $review)
                <div class="border-b border-gray-100 pb-6">
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400">
                            @foreach(range(1, 5) as $star)
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            @endforeach
                        </div>
                        <span class="ml-2 text-sm text-gray-500">2 weeks ago</span>
                    </div>
                    <h4 class="font-medium text-gray-900 mb-2">Great product, worth every penny!</h4>
                    <p class="text-gray-600">Amazing sound quality and the noise cancellation is superb. Battery lasts forever. Highly recommend!</p>
                    <div class="mt-2 text-sm text-gray-500">- John D., Verified Buyer</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function productDetail() {
    return {
        selectedImage: 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&h=800&fit=crop',
        selectedColor: 'Black',
        quantity: 1,

        addToCartWithOptions() {
            const productId = {{ $product->id ?? 1 }};
            window.addToCart(productId, this.quantity, { color: this.selectedColor });
        }
    }
}
</script>
@endsection
