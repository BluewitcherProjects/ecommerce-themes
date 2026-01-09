<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(isset($currentTenant) && $currentTenant)
    <meta name="tenant-slug" content="{{ $currentTenant->slug }}">
    @endif

    <title>{{ $title ?? config('app.name', 'Store') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900" x-data="{ cartOpen: false, mobileMenuOpen: false }">
    <!-- Announcement Bar -->
    <div class="bg-primary-600 text-white text-sm py-2 text-center">
        <p>Free shipping on orders over $50! Use code: <strong>FREESHIP</strong></p>
    </div>

    <!-- Header -->
    @include('theme::partials.header')

    <!-- Mobile Menu -->
    @include('theme::partials.mobile-menu')

    <!-- Cart Drawer -->
    @include('theme::partials.cart-drawer')

    <!-- Main Content -->
    <main class="min-h-screen">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    @include('theme::partials.footer')

    <!-- Toast Notifications -->
    <div x-data="toast()" @toast.window="show($event.detail)"
         class="fixed bottom-4 right-4 z-50 space-y-2">
        <template x-for="(message, index) in messages" :key="index">
            <div x-show="message.visible"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform translate-x-8"
                 x-transition:enter-end="opacity-100 transform translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 :class="{
                     'bg-green-500': message.type === 'success',
                     'bg-red-500': message.type === 'error',
                     'bg-blue-500': message.type === 'info'
                 }"
                 class="text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2">
                <span x-text="message.text"></span>
            </div>
        </template>
    </div>

    <script>
        function toast() {
            return {
                messages: [],
                show(detail) {
                    const message = {
                        text: detail.message,
                        type: detail.type || 'success',
                        visible: true
                    };
                    this.messages.push(message);
                    setTimeout(() => {
                        message.visible = false;
                        setTimeout(() => {
                            this.messages = this.messages.filter(m => m !== message);
                        }, 300);
                    }, 3000);
                }
            }
        }

        // Global cart functions
        window.addToCart = async function(productId, quantity = 1, options = {}) {
            try {
                // Get tenant slug for multi-tenant cart URL
                const tenantMeta = document.querySelector('meta[name="tenant-slug"]');
                const tenantSlug = tenantMeta ? tenantMeta.content : null;
                const cartUrl = tenantSlug ? `/store/${tenantSlug}/cart/add` : '/cart/add';

                const response = await fetch(cartUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId, quantity, options })
                });
                const data = await response.json();
                if (data.success) {
                    window.dispatchEvent(new CustomEvent('cart-updated', { detail: data.summary }));
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: 'Added to cart!', type: 'success' }
                    }));
                } else {
                    window.dispatchEvent(new CustomEvent('toast', {
                        detail: { message: data.message || 'Failed to add to cart', type: 'error' }
                    }));
                }
                return data;
            } catch (error) {
                console.error('Cart error:', error);
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { message: 'Error adding to cart', type: 'error' }
                }));
            }
        };
    </script>

    @stack('scripts')
</body>
</html>
