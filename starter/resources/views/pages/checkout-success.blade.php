@extends('theme::layouts.app', ['title' => 'Order Confirmed'])

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-2xl shadow-sm p-8 text-center">
        <!-- Success Icon -->
        <div class="mx-auto w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-3xl font-bold text-gray-900 mb-4">Thank You for Your Order!</h1>
        <p class="text-gray-600 mb-8">
            Your order has been placed successfully. We've sent a confirmation email with your order details.
        </p>

        <div class="bg-gray-50 rounded-xl p-6 mb-8">
            <p class="text-sm text-gray-500 mb-2">Order Number</p>
            <p class="text-2xl font-bold text-primary-600">#{{ $orderId ?? 'N/A' }}</p>
        </div>

        <div class="space-y-4 text-left mb-8">
            <div class="flex items-start space-x-3">
                <svg class="w-6 h-6 text-primary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Confirmation Email Sent</p>
                    <p class="text-sm text-gray-500">Check your inbox for order details and tracking information.</p>
                </div>
            </div>
            <div class="flex items-start space-x-3">
                <svg class="w-6 h-6 text-primary-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
                <div>
                    <p class="font-medium text-gray-900">Processing Your Order</p>
                    <p class="text-sm text-gray-500">We're preparing your items for shipment.</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ url('/shop') }}"
               class="inline-flex items-center justify-center px-6 py-3 bg-primary-600 text-white font-semibold rounded-lg hover:bg-primary-700 transition">
                Continue Shopping
            </a>
            <a href="{{ url('/account/orders') }}"
               class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-50 transition">
                View Orders
            </a>
        </div>
    </div>
</div>
@endsection
