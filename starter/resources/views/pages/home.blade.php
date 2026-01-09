@extends('theme::layouts.app', ['title' => 'Welcome to ' . config('app.name')])

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-primary-600 to-primary-800 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl lg:text-6xl font-bold leading-tight mb-6">
                    Discover Your Style
                </h1>
                <p class="text-xl text-primary-100 mb-8">
                    Shop the latest trends with premium quality products. Free shipping on orders over $50.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}"
                       class="px-8 py-4 bg-white text-primary-600 font-semibold rounded-lg hover:bg-gray-100 transition shadow-lg">
                        Shop Now
                    </a>
                    <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}"
                       class="px-8 py-4 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-primary-600 transition">
                        Browse Categories
                    </a>
                </div>
            </div>
            <div class="hidden lg:block">
                <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=500&fit=crop"
                     alt="Hero Image" class="rounded-2xl shadow-2xl">
            </div>
        </div>
    </div>

    <!-- Wave decoration -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="#f9fafb"/>
        </svg>
    </div>
</section>

<!-- Features -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="flex items-center space-x-4 p-4">
                <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Free Shipping</h3>
                    <p class="text-sm text-gray-600">On orders over $50</p>
                </div>
            </div>
            <div class="flex items-center space-x-4 p-4">
                <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Easy Returns</h3>
                    <p class="text-sm text-gray-600">30-day return policy</p>
                </div>
            </div>
            <div class="flex items-center space-x-4 p-4">
                <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">Secure Payment</h3>
                    <p class="text-sm text-gray-600">100% secure checkout</p>
                </div>
            </div>
            <div class="flex items-center space-x-4 p-4">
                <div class="flex-shrink-0 w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">24/7 Support</h3>
                    <p class="text-sm text-gray-600">Dedicated support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Shop by Category</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Browse our curated collection of products across various categories</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'electronics']) }}"
               class="group relative overflow-hidden rounded-2xl aspect-square">
                <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=400&h=400&fit=crop"
                     alt="Electronics" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-white font-semibold text-lg">Electronics</h3>
                    <p class="text-gray-300 text-sm">50+ Products</p>
                </div>
            </a>
            <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'clothing']) }}"
               class="group relative overflow-hidden rounded-2xl aspect-square">
                <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&h=400&fit=crop"
                     alt="Clothing" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-white font-semibold text-lg">Clothing</h3>
                    <p class="text-gray-300 text-sm">120+ Products</p>
                </div>
            </a>
            <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'accessories']) }}"
               class="group relative overflow-hidden rounded-2xl aspect-square">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop"
                     alt="Accessories" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-white font-semibold text-lg">Accessories</h3>
                    <p class="text-gray-300 text-sm">80+ Products</p>
                </div>
            </a>
            <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'home']) }}"
               class="group relative overflow-hidden rounded-2xl aspect-square">
                <img src="https://images.unsplash.com/photo-1484101403633-562f891dc89a?w=400&h=400&fit=crop"
                     alt="Home & Living" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div class="absolute bottom-4 left-4 right-4">
                    <h3 class="text-white font-semibold text-lg">Home & Living</h3>
                    <p class="text-gray-300 text-sm">90+ Products</p>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-2">Featured Products</h2>
                <p class="text-gray-600">Handpicked products for you</p>
            </div>
            <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}" class="text-primary-600 hover:text-primary-700 font-medium flex items-center">
                View All
                <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts ?? [] as $product)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-shadow">
                <a href="{{ route('store.product', ['tenant' => $currentTenant->slug, 'slug' => $product->slug]) }}" class="block">
                    <div class="relative aspect-square overflow-hidden">
                        @if($product->primary_image_url)
                        <img src="{{ $product->primary_image_url }}"
                             alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        @endif
                        @if($product->compare_price && $product->compare_price > $product->price)
                        <span class="absolute top-3 left-3 bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded">Sale</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-medium text-gray-900 mb-2 line-clamp-2">{{ $product->name }}</h3>
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                                @if($product->compare_price && $product->compare_price > $product->price)
                                <span class="text-sm text-gray-400 line-through ml-1">${{ number_format($product->compare_price, 2) }}</span>
                                @endif
                            </div>
                            <button onclick="event.preventDefault(); addToCart({{ $product->id }})"
                                    class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center hover:bg-primary-700 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No products yet</h3>
                <p class="mt-1 text-sm text-gray-500">Check back soon for new products.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Promotional Banner -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-gray-900 to-gray-800 rounded-3xl overflow-hidden">
            <div class="grid lg:grid-cols-2 gap-8 items-center">
                <div class="p-8 lg:p-12">
                    <span class="inline-block px-4 py-1 bg-primary-600 text-white text-sm font-semibold rounded-full mb-4">Limited Time</span>
                    <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4">
                        Summer Sale Up to 50% Off
                    </h2>
                    <p class="text-gray-300 mb-8">
                        Don't miss out on our biggest sale of the season. Shop now and save on your favorite items.
                    </p>
                    <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'sale' => 1]) }}"
                       class="inline-flex items-center px-6 py-3 bg-white text-gray-900 font-semibold rounded-lg hover:bg-gray-100 transition">
                        Shop the Sale
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
                <div class="hidden lg:block">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=600&h=400&fit=crop"
                         alt="Sale" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">What Our Customers Say</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">Don't just take our word for it - hear from our satisfied customers</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['name' => 'Sarah Johnson', 'role' => 'Verified Buyer', 'content' => 'Amazing quality and fast shipping! I\'ve been shopping here for years and never disappointed.'],
                ['name' => 'Mike Chen', 'role' => 'Verified Buyer', 'content' => 'The customer service is exceptional. They helped me find exactly what I was looking for.'],
                ['name' => 'Emily Davis', 'role' => 'Verified Buyer', 'content' => 'Great prices and even better products. This is my go-to store for all my shopping needs.']
            ] as $testimonial)
            <div class="bg-white p-6 rounded-2xl shadow-sm">
                <div class="flex text-yellow-400 mb-4">
                    @foreach(range(1, 5) as $star)
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endforeach
                </div>
                <p class="text-gray-600 mb-4">"{{ $testimonial['content'] }}"</p>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                        <span class="text-primary-600 font-semibold">{{ substr($testimonial['name'], 0, 1) }}</span>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium text-gray-900">{{ $testimonial['name'] }}</p>
                        <p class="text-sm text-gray-500">{{ $testimonial['role'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
