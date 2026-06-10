<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Back Button --}}
            <div class="flex justify-start m-2 p-2">
                <a href="{{ route('admin.menus.index') }}"
                   class="px-4 py-2 bg-indigo-500 hover:bg-indigo-700 rounded-lg text-white">
                    All Menus
                </a>
            </div>

            {{-- Form Container --}}
            <div class="flex flex-col m-4 p-6 bg-white shadow rounded-lg">

                <form method="POST"
                      action="{{ route('admin.menus.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name"
                               class="block mb-2 text-sm font-medium text-gray-700">
                            Name
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500
                               @error('name') border-red-400 @enderror">

                        @error('name')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div>
                        <label for="image"
                               class="block mb-2 text-sm font-medium text-gray-700">
                            Image
                        </label>

                        <input type="file"
                               id="image"
                               name="image"
                               class="w-full text-sm border rounded-lg cursor-pointer bg-gray-50
                               @error('image') border-red-400 @enderror">

                        @error('image')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div>
                        <label for="price"
                               class="block mb-2 text-sm font-medium text-gray-700">
                            Price
                        </label>

                        <input type="number"
                               id="price"
                               name="price"
                               step="0.01"
                               min="0"
                               value="{{ old('price') }}"
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500
                               @error('price') border-red-400 @enderror">

                        @error('price')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description"
                               class="block mb-2 text-sm font-medium text-gray-700">
                            Description
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="4"
                                  class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500
                                  @error('description') border-red-400 @enderror"
                                  placeholder="Leave a description...">{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Categories --}}
                    <div>
                        <label for="categories"
                               class="block mb-2 text-sm font-medium text-gray-700">
                            Categories
                        </label>

                        <select multiple
                                id="categories"
                                name="categories[]"
                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500
                                @error('categories') border-red-400 @enderror">

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('categories')
                            <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Special Dish Checkbox --}}
                    <div class="flex items-center gap-3 p-4 bg-gray-50 border rounded-lg">
                        <input type="checkbox"
                               id="is_special"
                               name="is_special"
                               value="1"
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">

                        <label for="is_special"
                               class="text-sm font-medium text-gray-700">
                            Is this a special dish?
                        </label>
                    </div>

                    {{-- Submit --}}
                    <div>
                        <button type="submit"
                                class="w-full sm:w-auto px-6 py-2.5 bg-blue-600 text-white rounded-lg
                                       hover:bg-blue-700 focus:ring-4 focus:ring-blue-300">
                            Submit
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

            <script src="{{ asset('zendo_assets/js/jquery.js') }}"></script>


    <script>
        $(document).ready(function () {
            $('#is_special').on('change', function () {
                if ($(this).is(':checked')) {
                    console.log("Special dish enabled");
                } else {
                    console.log("Special dish disabled");
                }
            });
        });
    </script>

</x-admin-layout>