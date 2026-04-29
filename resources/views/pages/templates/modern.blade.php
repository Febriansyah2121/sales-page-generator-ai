<div class="divide-y divide-gray-200">
    <div class="bg-white p-8 text-center">
        <span class="text-sm uppercase tracking-wide text-indigo-600">🔥 Limited Offer</span>
        <h1 class="text-5xl font-black mt-2"><span id="section-headline" class="regenerate-content">{{ $page->headline }}</span> <button class="regenerate-btn" data-section="headline">✨</button></h1>
        <p class="text-xl text-gray-600 mt-2"><span id="section-subheadline" class="regenerate-content">{{ $page->subheadline }}</span> <button class="regenerate-btn" data-section="subheadline">✨</button></p>
        <div class="mt-6 inline-block bg-indigo-100 text-indigo-800 px-6 py-2 rounded-full font-semibold">{{ $page->pricing_display }} <button class="regenerate-btn" data-section="pricing_display">✨</button></div>
    </div>

    <div class="p-8">
        <div class="prose max-w-none mb-8">
            <h2>Why You'll Love It</h2>
            <div id="section-generated_description" class="regenerate-content">{{ $page->generated_description }}</div>
            <button class="regenerate-btn text-sm" data-section="generated_description">⟳</button>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-xl font-bold">✅ Benefits</h3>
                <ul id="section-benefits" class="space-y-2 regenerate-content">
                    @foreach($page->benefits as $benefit)<li>{{ $benefit }}</li>@endforeach
                </ul>
                <button class="regenerate-btn text-sm" data-section="benefits">⟳</button>
            </div>
            <div class="bg-gray-50 p-4 rounded-lg">
                <h3 class="text-xl font-bold">🔧 Features</h3>
                <ul id="section-features_breakdown" class="space-y-2 regenerate-content">
                    @foreach($page->features_breakdown as $feature)<li>{{ $feature }}</li>@endforeach
                </ul>
                <button class="regenerate-btn text-sm" data-section="features_breakdown">⟳</button>
            </div>
        </div>

        <div class="mt-8 p-6 bg-indigo-50 rounded-xl text-center">
            <p class="italic text-lg">“<span id="section-social_proof_placeholder" class="regenerate-content">{{ $page->social_proof_placeholder }}</span>”</p>
            <button class="regenerate-btn text-xs" data-section="social_proof_placeholder">✨</button>
        </div>

        <div class="mt-8 text-center">
            <a href="#" class="inline-block bg-black text-white px-10 py-4 rounded-full text-xl font-bold hover:bg-gray-800 transition">
                <span id="section-cta_text" class="regenerate-content">{{ $page->cta_text }}</span>
                <button class="regenerate-btn text-xs ml-2" data-section="cta_text">✨</button>
            </a>
        </div>
    </div>
</div>