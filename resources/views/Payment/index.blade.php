<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Payment History
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Transactions</h3>

                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="py-2 px-3 text-left">#</th>
                                <th class="py-2 px-3 text-left">Customer</th>
                                <th class="py-2 px-3 text-left">Order Total</th>
                                <th class="py-2 px-3 text-left">Amount Paid</th>
                                <th class="py-2 px-3 text-left">Balance</th>
                                <th class="py-2 px-3 text-left">Status</th>
                                <th class="py-2 px-3 text-left">Method</th>
                                <th class="py-2 px-3 text-left">Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($payments as $payment)
                                <tr class="border-b">
                                    <td class="py-2 px-3">{{ $payment->id }}</td>
                                    <td class="py-2 px-3">{{ $payment->order->customer_name }}</td>
                                    <td class="py-2 px-3">₱{{ number_format($payment->order->total_cost, 2) }}</td>
                                    <td class="py-2 px-3">₱{{ number_format($payment->amount_paid, 2) }}</td>
                                    <td class="py-2 px-3">₱{{ number_format($payment->balance, 2) }}</td>
                                    <td class="py-2 px-3">{{ $payment->status }}</td>
                                    <td class="py-2 px-3">{{ $payment->payment_method }}</td>
                                    <td class="py-2 px-3">{{ $payment->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-6 text-center text-gray-400">
                                        No payment records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $payments->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
