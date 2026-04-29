<div>
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white p-8 text-center">
        <h1 class="text-4xl font-extrabold">
            <span id="section-headline" class="regenerate-content">{{ $page->headline }}</span>
            <button class="regenerate-btn ml-2 text-xs align-top" data-section="headline">✨</button>
        </h1>
        <p class="text-xl mt-2">
            <span id="section-subheadline" class="regenerate-content">{{ $page->subheadline }}</span>
            <button class="regenerate-btn text-xs" data-section="subheadline">✨</button>
        </p>
    </div>
    <div class="p-8">
        <div class="mb-8 regenerate-container">
            <h2 class="text-2xl font-semibold">Description</h2>
            <div id="section-generated_description" class="regenerate-content">{{ $page->generated_description }}</div>
            <button class="regenerate-btn text-sm mt-1" data-section="generated_description">✨ Regenerate description</button>
        </div>

        <div class="grid md:grid-cols-2 gap-8 regenerate-container">
            <div>
                <h3 class="text-xl font-bold">✨ Benefits</h3>
                <ul id="section-benefits" class="list-disc pl-5 regenerate-content">
                    @foreach($page->benefits as $benefit)<li>{{ $benefit }}</li>@endforeach
                </ul>
                <button class="regenerate-btn text-sm mt-1" data-section="benefits">⟳ Regenerate benefits</button>
            </div>
            <div>
                <h3 class="text-xl font-bold">⚙️ Features</h3>
                <ul id="section-features_breakdown" class="list-disc pl-5 regenerate-content">
                    @foreach($page->features_breakdown as $feature)<li>{{ $feature }}</li>@endforeach
                </ul>
                <button class="regenerate-btn text-sm mt-1" data-section="features_breakdown">⟳ Regenerate features</button>
            </div>
        </div>

        <div class="mt-8 p-4 bg-gray-100 rounded regenerate-container">
            <p class="italic">
                “<span id="section-social_proof_placeholder" class="regenerate-content">{{ $page->social_proof_placeholder }}</span>”
                <button class="regenerate-btn text-xs" data-section="social_proof_placeholder">✨</button>
            </p>
        </div>

        <div class="mt-8 text-center regenerate-container">
            <span class="text-3xl font-bold text-indigo-600">
                <span id="section-pricing_display" class="regenerate-content">{{ $page->pricing_display }}</span>
                <button class="regenerate-btn text-xs" data-section="pricing_display">✨</button>
            </span>
            <div class="mt-4">
                <button class="bg-green-600 text-white px-8 py-3 rounded-full text-xl font-bold hover:bg-green-700">
                    <span id="section-cta_text" class="regenerate-content">{{ $page->cta_text }}</span>
                    <button class="regenerate-btn text-xs ml-1" data-section="cta_text">✨</button>
                </button>
            </div>
        </div>
    </div>
</div>