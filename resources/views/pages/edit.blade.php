<x-app-layout>
    <x-slot name="header">{{ __('Edit & Regenerate Sales Page') }}</x-slot>
    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('pages.update', $page) }}">
                        @csrf @method('PUT')

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Product/Service Name</label>
                            <input type="text" name="product_name" value="{{ old('product_name', $page->product_name) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Description</label>
                            <textarea name="description" rows="3" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $page->description) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Key Features (comma separated)</label>
                            <input type="text" name="key_features" value="{{ old('key_features', implode(', ', $page->key_features)) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Target Audience</label>
                            <input type="text" name="target_audience" value="{{ old('target_audience', $page->target_audience) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Price</label>
                            <input type="text" name="price" value="{{ old('price', $page->price) }}" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Unique Selling Points</label>
                            <textarea name="unique_selling_points" rows="2" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('unique_selling_points', $page->unique_selling_points) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block font-medium text-sm text-gray-700">Template</label>
                            <select name="template" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="classic" {{ $page->template == 'classic' ? 'selected' : '' }}>Classic</option>
                                <option value="modern" {{ $page->template == 'modern' ? 'selected' : '' }}>Modern</option>
                            </select>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700">Regenerate Page 🔄</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>