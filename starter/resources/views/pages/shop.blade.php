@extends('theme::layouts.app', ['title' => 'Shop'])

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Breadcrumb -->
    <nav class="text-sm mb-6">
        <ol class="flex items-center space-x-2">
            <li><a href="{{ url('/') }}" class="text-gray-500 hover:text-primary-600">Home</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">Shop</span></li>
        </ol>
    </nav>

    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-xl p-6 shadow-sm sticky top-24" x-data="{ priceOpen: true, categoryOpen: true, brandOpen: true }">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-semibold text-gray-900">Filters</h3>
                    <a href="{{ url('/shop') }}" class="text-sm text-primary-600 hover:text-primary-700">Clear All</a>
                </div>

                <!-- Categories -->
                <div class="border-b pb-6 mb-6">
                    <button @click="categoryOpen = !categoryOpen" class="flex items-center justify-between w-full text-left">
                        <span class="font-medium text-gray-900">Categories</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': categoryOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="categoryOpen" x-collapse class="mt-4 space-y-2">
                        @foreach(['Electronics', 'Clothing', 'Accessories', 'Home & Living', 'Sports', 'Beauty'] as $category)
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="category[]" value="{{ strtolower($category) }}"
                                   class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-gray-600">{{ $category }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price Range -->
                <div class="border-b pb-6 mb-6">
                    <button @click="priceOpen = !priceOpen" class="flex items-center justify-between w-full text-left">
                        <span class="font-medium text-gray-900">Price Range</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': priceOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="priceOpen" x-collapse class="mt-4 space-y-2">
                        @foreach([['label' => 'Under $25', 'value' => '0-25'], ['label' => '$25 - $50', 'value' => '25-50'], ['label' => '$50 - $100', 'value' => '50-100'], ['label' => '$100 - $200', 'value' => '100-200'], ['label' => 'Over $200', 'value' => '200+']] as $price)
                        <label class="flex items-center cursor-pointer">
                            <input type="radio" name="price" value="{{ $price['value'] }}"
                                   class="w-4 h-4 text-primary-600 border-gray-300 focus:ring-primary-500">
                            <span class="ml-2 text-gray-600">{{ $price['label'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Brand -->
                <div>
                    <button @click="brandOpen = !brandOpen" class="flex items-center justify-between w-full text-left">
                        <span class="font-medium text-gray-900">Brand</span>
                        <svg class="w-5 h-5 text-gray-500 transition-transform" :class="{ 'rotate-180': brandOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="brandOpen" x-collapse class="mt-4 space-y-2">
                        @foreach(['Apple', 'Samsung', 'Nike', 'Adidas', 'Sony', 'LG'] as $brand)
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="brand[]" value="{{ strtolower($brand) }}"
                                   class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500">
                            <span class="ml-2 text-gray-600">{{ $brand }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Toolbar -->
            <div class="bg-white rounded-xl p-4 shadow-sm mb-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <p class="text-gray-600">Showing <span class="font-medium">1-24</span> of <span class="font-medium">128</span> products</p>
                </div>
                <div class="flex items-center space-x-4">
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option>Sort by: Featured</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest First</option>
                        <option>Best Sellers</option>
                    </select>
                    <div class="hidden sm:flex items-center border border-gray-300 rounded-lg">
                        <button class="p-2 text-primary-600 bg-primary-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                            </svg>
                        </button>
                        <button class="p-2 text-gray-400 hover:text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($products as $product)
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
                            @if($product->stock_quantity <= 0)
                            <span class="absolute top-3 left-3 bg-gray-500 text-white text-xs font-semibold px-2 py-1 rounded">Out of Stock</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-medium text-gray-900 mb-2 line-clamp-2 hover:text-primary-600 transition">{{ $product->name }}</h3>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-gray-900">${{ number_format($product->price / 100, 2) }}</span>
                                    @if($product->compare_price && $product->compare_price > $product->price)
                                    <span class="text-sm text-gray-400 line-through ml-1">${{ number_format($product->compare_price / 100, 2) }}</span>
                                    @endif
                                </div>
                                @if($product->stock_quantity > 0)
                                <button onclick="event.preventDefault(); addToCart({{ $product->id }})"
                                        class="w-10 h-10 bg-primary-600 text-white rounded-full flex items-center justify-center hover:bg-primary-700 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </div>
                    </a>
                </div>
                @empty
                <div class="col-span-full text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
                    <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter to find what you're looking for.</p>
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-8">
                {{ $products->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
