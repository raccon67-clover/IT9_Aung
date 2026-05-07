<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Order
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('orders.store') }}">
                        @csrf

                        <div class="mb-4">
                            <x-input-label for="customer_name" value="Customer Name" />
                            <x-text-input id="customer_name" name="customer_name" type="text"
                                          class="mt-1 block w-full"
                                          value="{{ old('customer_name') }}" required />
                            <x-input-error :messages="$errors->get('customer_name')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="shoe_id" value="Shoe Product" />
                            <select id="shoe_id" name="shoe_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Select Shoe</option>
                                @foreach($shoes as $shoe)
                                    <option value="{{ $shoe->id }}" {{ old('shoe_id') == $shoe->id ? 'selected' : '' }}>
                                        {{ $shoe->name }} - ₱{{ number_format($shoe->price, 2) }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('shoe_id')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="quantity" value="Quantity" />
                            <x-text-input id="quantity" name="quantity" type="number"
                                          class="mt-1 block w-full"
                                          value="{{ old('quantity', 1) }}" min="1" required />
                            <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="status" value="Order Status" />
                            <select id="status" name="status"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Pending">Pending</option>
                                <option value="Shipped">Shipped</option>
                                <option value="Delivered">Delivered</option>
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <x-primary-button>Create Order</x-primary-button>

                            <a href="{{ route('orders.index') }}"
                               class="text-sm text-gray-600 hover:underline">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
