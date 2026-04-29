<x-app-layout>
    <x-slot name="header">{{ __('Create New Sales Page') }}</x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('pages.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Product/Service Name</label>
                            <input type="text" name="product_name" value="{{ old('product_name') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                            @error('product_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Description</label>
                            <textarea name="description" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Key Features (comma separated)</label>
                            <input type="text" name="key_features" value="{{ old('key_features') }}" placeholder="Fast, Reliable, 24/7 Support" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Target Audience</label>
                            <input type="text" name="target_audience" value="{{ old('target_audience') }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Price</label>
                            <input type="text" name="price" value="{{ old('price') }}" placeholder="$49 / month" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Unique Selling Points</label>
                            <textarea name="unique_selling_points" rows="2" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('unique_selling_points') }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Template</label>
                            <select name="template" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="classic">Classic</option>
                                <option value="modern">Modern</option>
                            </select>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Generate Sales Page ✨</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>