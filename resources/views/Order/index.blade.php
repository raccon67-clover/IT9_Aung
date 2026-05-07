<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Orders
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">Order Summary</h3>

                        <a href="{{ route('orders.create') }}"
                           class="px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">
                            + Create Order
                        </a>
                    </div>

                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-2 px-3 text-left">#</th>
                                <th class="py-2 px-3 text-left">Customer</th>
                                <th class="py-2 px-3 text-left">Shoe</th>
                                <th class="py-2 px-3 text-left">Quantity</th>
                                <th class="py-2 px-3 text-left">Total Cost</th>
                                <th class="py-2 px-3 text-left">Status</th>
                                <th class="py-2 px-3 text-left">Date</th>
                                <th class="py-2 px-3 text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($orders as $order)
                                <tr class="border-b">
                                    <td class="py-2 px-3">{{ $order->id }}</td>
                                    <td class="py-2 px-3">{{ $order->customer_name }}</td>
                                    <td class="py-2 px-3">{{ $order->shoe->name }}</td>
                                    <td class="py-2 px-3">{{ $order->quantity }}</td>
                                    <td class="py-2 px-3">₱{{ number_format($order->total_cost, 2) }}</td>
                                    <td class="py-2 px-3">{{ $order->status }}</td>
                                    <td class="py-2 px-3">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="py-2 px-3">
                                         <form method="GET" action="{{ route('payments.create') }}">
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">

                                            <button type="submit"
                                                    style="background: #2563eb; color: white; padding: 8px 14px; border-radius: 6px; font-weight: 600;">
                                                Pay
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-gray-400">
                                        No orders found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
