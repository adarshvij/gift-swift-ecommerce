@extends('layouts.main')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        📦 My Orders
    </h2>

    @if($orders->count() > 0)

        <div class="space-y-6">

            @foreach($orders as $order)

                <div class="bg-white rounded-xl shadow-md border border-pink-100 p-6">

                    <!-- Header -->
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold text-gray-700">
                            Order #{{ $order->id }}
                        </h3>

                        <span class="px-3 py-1 text-sm rounded-full 
                            @if($order->status == 'completed' || $order->status == 'delivered')
                                bg-green-100 text-green-600
                            @else
                                bg-yellow-100 text-yellow-600
                            @endif
                        ">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <!-- Total -->
                    <p class="text-gray-600 mb-3">
                        Total: 
                        <span class="font-semibold text-pink-500">
                            ₹{{ $order->total_price }}
                        </span>
                    </p>

                    <!-- Items -->
                    <div class="border-t pt-3">
                        <h4 class="text-sm font-semibold text-gray-600 mb-2">
                            Items:
                        </h4>

                        <div class="space-y-2 text-sm text-gray-700">

                            @foreach($order->items as $item)
                                <div class="flex justify-between">

                                    <span>
                                        {{ $item->product->name }} 
                                        (x{{ $item->quantity }})
                                    </span>

                                    <span>
                                        ₹{{ $item->price }}
                                    </span>

                                </div>
                            @endforeach

                        </div>
                    </div>

                </div>

            @endforeach

        </div>

    @else

        <!-- Empty State -->
        <div class="text-center py-20">
            <p class="text-gray-500 text-lg">No orders yet 😔</p>

            <a href="/"
               class="mt-4 inline-block bg-pink-500 text-white px-6 py-2 rounded-lg hover:bg-pink-600">
                Start Shopping
            </a>
        </div>

    @endif

</div>  
@endsection