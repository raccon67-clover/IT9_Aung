<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Process Payment
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6 p-4 bg-gray-50 rounded">
                        <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                        <p><strong>Shoe:</strong> {{ $order->shoe->name }}</p>
                        <p><strong>Total Cost:</strong> ₱{{ number_format($order->total_cost, 2) }}</p>
                    </div>

                    <form method="POST" action="{{ route('payments.store') }}">
                        @csrf

                        <input type="hidden" name="order_id" value="{{ $order->id }}">

                        <div class="mb-4">
                            <x-input-label for="status" value="Payment Status" />
                            <select id="status" name="status"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    onchange="togglePartialAmount()">
                                <option value="Paid">Paid</option>
                                <option value="Partial">Partial</option>
                                <option value="Unpaid">Unpaid</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div id="partialAmountBox" class="mb-4 hidden">
                            <x-input-label for="amount_paid" value="Partial Amount Paid" />
                            <x-text-input id="amount_paid" name="amount_paid" type="number"
                                          step="0.01" min="0"
                                          class="mt-1 block w-full"
                                          value="{{ old('amount_paid') }}" />
                            <x-input-error :messages="$errors->get('amount_paid')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="payment_method" value="Payment Method" />
                            <select id="payment_method" name="payment_method"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Cash">Cash</option>
                                <option value="GCash">GCash</option>
                                <option value="Card">Card</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                            </select>
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <x-primary-button>Save Payment</x-primary-button>

                            <a href="{{ route('orders.index') }}"
                               class="text-sm text-gray-600 hover:underline">
                                Cancel
                            </a>
                        </div>
                    </form>

                    <script>
                        function togglePartialAmount() {
                            const status = document.getElementById('status').value;
                            const partialBox = document.getElementById('partialAmountBox');

                            if (status === 'Partial') {
                                partialBox.classList.remove('hidden');
                            } else {
                                partialBox.classList.add('hidden');
                                document.getElementById('amount_paid').value = '';
                            }
                        }

                        togglePartialAmount();
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
