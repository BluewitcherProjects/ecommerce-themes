<!-- Mobile Menu Overlay -->
<div x-show="mobileMenuOpen" x-cloak
     class="fixed inset-0 z-50 lg:hidden"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0">

    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black bg-opacity-50" @click="mobileMenuOpen = false"></div>

    <!-- Menu Panel -->
    <div class="fixed inset-y-0 left-0 w-full max-w-xs bg-white shadow-xl"
         x-show="mobileMenuOpen"
         x-transition:enter="transition ease-in-out duration-300 transform"
         x-transition:enter-start="-translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in-out duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="-translate-x-full">

        <div class="h-full flex flex-col">
            <!-- Header -->
            <div class="flex items-center justify-between px-4 py-4 border-b">
                <span class="text-xl font-bold text-primary-600">Menu</span>
                <button @click="mobileMenuOpen = false" class="p-2 text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Search -->
            <div class="px-4 py-4 border-b">
                @if(isset($currentTenant) && $currentTenant)
                <form action="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}" method="GET">
                @else
                <form action="{{ url('/shop') }}" method="GET">
                @endif
                    <div class="relative">
                        <input type="text" name="q" placeholder="Search products..."
                               class="w-full px-4 py-2 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto py-4">
                @if(isset($currentTenant) && $currentTenant)
                <a href="{{ route('store.home', ['tenant' => $currentTenant->slug]) }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 font-medium">
                    Home
                </a>
                <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug]) }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 font-medium">
                    Shop All
                </a>

                <!-- Categories -->
                <div x-data="{ open: false }" class="border-t border-b my-2">
                    <button @click="open = !open"
                            class="flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 font-medium">
                        <span>Categories</span>
                        <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-collapse class="bg-gray-50">
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'electronics']) }}" class="block px-8 py-2 text-gray-600 hover:text-primary-600">Electronics</a>
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'clothing']) }}" class="block px-8 py-2 text-gray-600 hover:text-primary-600">Clothing</a>
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'accessories']) }}" class="block px-8 py-2 text-gray-600 hover:text-primary-600">Accessories</a>
                        <a href="{{ route('store.shop', ['tenant' => $currentTenant->slug, 'category' => 'home']) }}" class="block px-8 py-2 text-gray-600 hover:text-primary-600">Home & Living</a>
                    </div>
                </div>
                @else
                <a href="{{ url('/') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 font-medium">Home</a>
                <a href="{{ url('/shop') }}" class="block px-4 py-3 text-gray-700 hover:bg-gray-100 font-medium">Shop All</a>
                @endif
            </nav>

            <!-- Account Section -->
            <div class="border-t px-4 py-4">
                @auth
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center">
                            <span class="text-primary-600 font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <div class="ml-3">
                            <p class="font-medium text-gray-900">{{ auth()->user()->name }}</p>
                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full py-2 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100">
                            Logout
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}"
                           class="text-center py-2 text-sm font-medium text-primary-600 border border-primary-600 rounded-lg hover:bg-primary-50">
                            Login
                        </a>
                        <a href="{{ url('/register') }}"
                           class="text-center py-2 text-sm font-medium text-white bg-primary-600 rounded-lg hover:bg-primary-700">
                            Register
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
