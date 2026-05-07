<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Shoe Inventory
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">All Shoes</h3>
                        <a href="{{ route('Shoe.create') }}"
                           class="px-4 py-2 bg-gray-800 text-white text-sm rounded hover:bg-gray-700">
                            + Add Shoe
                        </a>
                    </div>

                   <div class="overflow-x-auto">
                <table class="w-full text-sm border-collapse">
                    <colgroup>
                        <col style="width: 5%">
                        <col style="width: 18%">
                        <col style="width: 16%">
                        <col style="width: 14%">
                        <col style="width: 8%">
                        <col style="width: 12%">
                        <col style="width: 8%">
                        <col style="width: 11%">
                        <col style="width: 8%">
                    </colgroup>

                    <thead>
                        <tr class="border-b">
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">#</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Name</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Brand</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Category</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Size</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Color</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Stock</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Price</th>
                            <th class="py-2 px-3 text-left font-semibold text-gray-600">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($shoes as $shoe)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="py-2 px-3 text-gray-500">{{ $shoe->id }}</td>
                                <td class="py-2 px-3 font-medium">{{ $shoe->name }}</td>
                                <td class="py-2 px-3">{{ $shoe->brand }}</td>
                                <td class="py-2 px-3">{{ $shoe->category }}</td>
                                <td class="py-2 px-3">{{ $shoe->size }}</td>
                                <td class="py-2 px-3">{{ $shoe->color }}</td>
                                <td class="py-2 px-3">{{ $shoe->stock }}</td>
                                <td class="py-2 px-3 whitespace-nowrap">₱{{ number_format($shoe->price, 2) }}</td>
                                <td class="py-2 px-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('Shoe.edit', ['Shoe' => $shoe->id]) }}"
                                        class="text-yellow-600 hover:underline">
                                            Edit
                                        </a>

                                        <form action="{{ route('Shoe.destroy', ['Shoe' => $shoe->id]) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Delete this shoe?')"
                                                    class="text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-6 text-center text-gray-400">
                                    No shoes found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>



                    <div class="mt-4">
                        {{ $shoes->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>