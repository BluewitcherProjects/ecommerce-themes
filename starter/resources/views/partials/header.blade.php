<header class="bg-white shadow-sm sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <div class="flex-shrink-0">
                @if(isset($currentTenant) && $currentTenant)
                <a href="{{ route('store.home', ['tenant' => $currentTenant->slug]) }}" class="text-2xl font-bold text-primary-600">
                    {{ $currentTenant->name ?? config('app.name', 'Store') }}
                </a>
                @else
                <a href="{{ url('/') }}" class="text-2xl font-bold text-primary-600">
                    {{ config('app.name', 'Store') }}
                </a>
                @endif
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                @if(isset($currentTenant) && $currentTenant)
                <a href="{{ route('store.home', ['tenant' => $currentTenant->slug]) }}" class="text-gray-700 hover:text-primary-600 font-medium transition">
                    Home
                </a>
                <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}" class="text-gray-700 hover:text-primary-600 font-medium transition">
                    Shop
                </a>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.outside="open = false"
                            class="text-gray-700 hover:text-primary-600 font-medium transition flex items-center">
                        Categories
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-2">
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'electronics']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Electronics</a>
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'clothing']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Clothing</a>
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'accessories']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Accessories</a>
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'home']) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Home & Living</a>
                    </div>
                </div>
                @else
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">Home</a>
                <a href="{{ url('/shop') }}" class="text-gray-700 hover:text-primary-600 font-medium transition">Shop</a>
                @endif
            </nav>

            <!-- Right Section -->
            <div class="flex items-center space-x-4">
                <!-- Search -->
                <div class="hidden lg:block relative" x-data="{ searchOpen: false }">
                    <button @click="searchOpen = !searchOpen" class="p-2 text-gray-600 hover:text-primary-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <div x-show="searchOpen" x-cloak @click.outside="searchOpen = false"
                         class="absolute right-0 mt-2 w-72 bg-white rounded-lg shadow-lg border p-3">
                        @if(isset($currentTenant) && $currentTenant)
                        <form action="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}" method="GET">
                        @else
                        <form action="{{ url('/shop') }}" method="GET">
                        @endif
                            <input type="text" name="q" placeholder="Search products..."
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </form>
                    </div>
                </div>

                <!-- Account -->
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.outside="open = false"
                                class="p-2 text-gray-600 hover:text-primary-600 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-cloak
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border py-2">
                            <div class="px-4 py-2 border-b">
                                <p class="font-medium text-gray-900">{{ auth()->user()->name }}</p>
                                <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="p-2 text-gray-600 hover:text-primary-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @endauth

                <!-- Cart (only show if cart plugin is enabled) -->
                @if(isset($currentTenant) && in_array('cart', $currentTenant->enabled_plugins ?? []))
                <button @click="cartOpen = true"
                        class="relative p-2 text-gray-600 hover:text-primary-600 transition"
                        x-data="{ count: 0 }"
                        @cart-updated.window="count = $event.detail.item_count || 0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span x-show="count > 0" x-text="count"
                          class="absolute -top-1 -right-1 bg-primary-600 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center"></span>
                </button>
                @endif

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = true" class="md:hidden p-2 text-gray-600 hover:text-primary-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>
