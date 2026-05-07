<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Shoe
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('Shoe.update', ['Shoe' => $shoe->id]) }}">

                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="mb-4">
                            <x-input-label for="name" value="Shoe Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                                          value="{{ old('name', $shoe->name) }}" required autofocus />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Brand -->
                        <div class="mb-4">
                            <x-input-label for="brand" value="Brand" />
                            <x-text-input id="brand" name="brand" type="text" class="mt-1 block w-full"
                                          value="{{ old('brand', $shoe->brand) }}" required />
                            <x-input-error :messages="$errors->get('brand')" class="mt-2" />
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <x-input-label for="category" value="Category" />
                            <select id="category" name="category"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">
                                <option value="">— Select Category —</option>
                                @foreach(['Sneakers','Running','Basketball','Formal','Sandals','Boots','Casual','Others'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $shoe->category) == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category')" class="mt-2" />
                        </div>

                        <!-- Size & Color -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="size" value="Size (EU)" />
                                <x-text-input id="size" name="size" type="number" step="0.5"
                                              class="mt-1 block w-full" value="{{ old('size', $shoe->size) }}" required />
                                <x-input-error :messages="$errors->get('size')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="color" value="Color" />
                                <x-text-input id="color" name="color" type="text"
                                              class="mt-1 block w-full" value="{{ old('color', $shoe->color) }}" required />
                                <x-input-error :messages="$errors->get('color')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Stock & Quantity -->
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <x-input-label for="stock" value="Stock" />
                                <x-text-input id="stock" name="stock" type="number"
                                              class="mt-1 block w-full" value="{{ old('stock', $shoe->stock) }}" required />
                                <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="quantity" value="Quantity" />
                                <x-text-input id="quantity" name="quantity" type="number"
                                              class="mt-1 block w-full" value="{{ old('quantity', $shoe->quantity) }}" required />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <x-input-label for="price" value="Price (₱)" />
                            <x-text-input id="price" name="price" type="number" step="0.01"
                                          class="mt-1 block w-full" value="{{ old('price', $shoe->price) }}" required />
                            <x-input-error :messages="$errors->get('price')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <x-input-label for="description" value="Description (optional)" />
                            <textarea id="description" name="description" rows="3"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-indigo-200">{{ old('description', $shoe->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-3 mt-6">
                            <x-primary-button>Update Shoe</x-primary-button>
                            <a href="{{ route('Shoe.index') }}" class="text-sm text-gray-600 hover:underline">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>