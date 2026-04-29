<x-app-layout>
    <x-slot name="header">
        {{ __('My Sales Pages') }}
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('pages.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    + Create New Page
                </a>
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if($pages->isEmpty())
                        <p class="text-gray-500">No sales pages yet. Create one!</p>
                    @else
                        <div class="grid gap-4">
                            @foreach($pages as $page)
                                <div class="border rounded-lg p-4 flex justify-between items-center">
                                    <div>
                                        <h3 class="text-lg font-bold">{{ $page->product_name }}</h3>
                                        <p class="text-gray-600">{{ $page->headline }}</p>
                                        <p class="text-xs text-gray-400">Created: {{ $page->created_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="flex space-x-2">
                                        <a href="{{ route('pages.show', $page) }}" class="text-blue-600 hover:underline">Preview</a>
                                        <a href="{{ route('pages.edit', $page) }}" class="text-yellow-600 hover:underline">Edit</a>
                                        <form action="{{ route('pages.destroy', $page) }}" method="POST" onsubmit="return confirm('Delete this page?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>