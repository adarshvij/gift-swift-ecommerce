@extends('layouts.main')

@section('content')

<div class="max-w-6xl mx-auto py-10 px-4">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">
        📦 All Orders (Admin)
    </h2>

    <div class="space-y-6">

        @foreach($orders as $order)

            <div class="bg-white rounded-xl shadow-md border border-pink-100 p-6">

                <!-- Header -->
                <div class="flex justify-between items-center mb-3">
                    <h3 class="font-semibold text-gray-700">
                        Order #{{ $order->id }}
                    </h3>

                    <!-- Status Badge -->
                    <span class="px-3 py-1 text-sm rounded-full 
                        @if($order->status == 'delivered' || $order->status == 'completed')
                            bg-green-100 text-green-600
                        @elseif($order->status == 'processing')
                            bg-blue-100 text-blue-600
                        @else
                            bg-yellow-100 text-yellow-600
                        @endif
                    ">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <!-- User -->
                <p class="text-gray-600 mb-1">
                    👤 {{ $order->user->name }}
                </p>

                <!-- Total -->
                <p class="text-gray-600 mb-3">
                    Total:
                    <span class="text-pink-500 font-semibold">
                        ₹{{ $order->total_price }}
                    </span>
                </p>

                <!-- Items -->
                <div class="border-t pt-3 mb-4">
                    <h4 class="text-sm font-semibold text-gray-600 mb-2">
                        Items:
                    </h4>

                    <div class="space-y-1 text-sm text-gray-700">
                        @foreach($order->items as $item)
                            <div class="flex justify-between">
                                <span>
                                    {{ $item->product->name }} (x{{ $item->quantity }})
                                </span>
                                <span>
                                    ₹{{ $item->price }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-3">

                    <!-- Processing -->
                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="processing">
                        <button class="bg-blue-500 text-white px-4 py-1 rounded-md hover:bg-blue-600">
                            Processing
                        </button>
                    </form>

                    <!-- Delivered -->
                    <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="delivered">
                        <button class="bg-green-500 text-white px-4 py-1 rounded-md hover:bg-green-600">
                            Delivered
                        </button>
                    </form>

                </div>

            </div>

        @endforeach

    </div>

</div>

@endsection