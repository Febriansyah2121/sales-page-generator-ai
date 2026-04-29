<x-app-layout>
    <x-slot name="header">Live Preview: {{ $page->product_name }}</x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-end space-x-2 mb-4">
                <a href="{{ route('pages.export', $page) }}" class="bg-gray-600 text-white px-3 py-1 rounded text-sm">⬇️ Export HTML</a>
                <a href="{{ route('pages.edit', $page) }}" class="bg-yellow-600 text-white px-3 py-1 rounded text-sm">✏️ Edit & Regenerate</a>
            </div>

            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                @include("pages.templates.{$page->template}")
            </div>

            <div class="mt-6 text-center text-gray-500 text-sm">
                ⚡ Click the ✨ icon next to any section to regenerate it individually.
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.regenerate-btn').forEach(btn => {
            btn.addEventListener('click', async function(e) {
                let section = this.dataset.section;
                let container = document.getElementById(`section-${section}`);
                if (!container) {
                    // fallback: find parent element with class
                    container = this.closest('.regenerate-container')?.querySelector('.regenerate-content') || this.parentElement;
                }
                let originalHTML = container.innerHTML;
                container.innerHTML = '<span class="text-gray-500">⟳ Regenerating...</span>';
                try {
                    let response = await fetch('{{ route("pages.regenerate-section", $page) }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                        body: JSON.stringify({ section: section })
                    });
                    let data = await response.json();
                    if (data.success) {
                        container.innerHTML = data.newValue;
                    } else throw new Error(data.error);
                } catch (err) {
                    container.innerHTML = originalHTML;
                    alert('Failed to regenerate section.');
                }
            });
        });
    </script>
</x-app-layout>