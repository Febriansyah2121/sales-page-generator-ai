<?php

namespace App\Http\Controllers;

use App\Models\SalesPage;
use App\Services\LLMService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class SalesPageController extends Controller
{
    use AuthorizesRequests; // <-- Tambahkan ini

    /**
     * Display a listing of the user's sales pages.
     */
    public function index()
    {
        $pages = Auth::user()->salesPages()->latest()->get();
        return view('pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new sales page.
     */
    public function create()
    {
        return view('pages.create');
    }

    /**
     * Store a newly created sales page (generate AI copy and save).
     */
    public function store(Request $request, LLMService $llm)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'required|string',
            'key_features' => 'required|string',
            'target_audience' => 'required|string',
            'price' => 'required|string',
            'unique_selling_points' => 'required|string',
            'template' => 'sometimes|string|in:classic,modern',
        ]);

        $featuresArray = array_map('trim', explode(',', $validated['key_features']));

        $productData = [
            'product_name' => $validated['product_name'],
            'description' => $validated['description'],
            'key_features' => $featuresArray,
            'target_audience' => $validated['target_audience'],
            'price' => $validated['price'],
            'usp' => $validated['unique_selling_points'],
        ];

        $generated = $llm->generateSalesCopy($productData);

        $page = Auth::user()->salesPages()->create([
            'product_name' => $validated['product_name'],
            'description' => $validated['description'],
            'key_features' => $featuresArray,
            'target_audience' => $validated['target_audience'],
            'price' => $validated['price'],
            'unique_selling_points' => $validated['unique_selling_points'],
            'headline' => $generated['headline'],
            'subheadline' => $generated['subheadline'],
            'generated_description' => $generated['generated_description'],
            'benefits' => $generated['benefits'],
            'features_breakdown' => $generated['features_breakdown'],
            'social_proof_placeholder' => $generated['social_proof_placeholder'],
            'pricing_display' => $generated['pricing_display'],
            'cta_text' => $generated['cta_text'],
            'template' => $request->input('template', 'classic'),
        ]);

        return redirect()->route('pages.show', $page)->with('success', 'Sales page generated!');
    }

    /**
     * Display the specified sales page (live preview).
     */
    public function show(SalesPage $page)
    {
        $this->authorize('view', $page);
        return view('pages.show', compact('page'));
    }

    /**
     * Show the form for editing the sales page.
     */
    public function edit(SalesPage $page)
    {
        $this->authorize('update', $page);
        return view('pages.edit', compact('page'));
    }

    /**
     * Update the sales page (regenerate from updated product data).
     */
    public function update(Request $request, SalesPage $page, LLMService $llm)
    {
        $this->authorize('update', $page);

        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'description' => 'required|string',
            'key_features' => 'required|string',
            'target_audience' => 'required|string',
            'price' => 'required|string',
            'unique_selling_points' => 'required|string',
            'template' => 'sometimes|string|in:classic,modern',
        ]);

        $featuresArray = array_map('trim', explode(',', $validated['key_features']));

        $productData = [
            'product_name' => $validated['product_name'],
            'description' => $validated['description'],
            'key_features' => $featuresArray,
            'target_audience' => $validated['target_audience'],
            'price' => $validated['price'],
            'usp' => $validated['unique_selling_points'],
        ];

        $generated = $llm->generateSalesCopy($productData);

        $page->update([
            'product_name' => $validated['product_name'],
            'description' => $validated['description'],
            'key_features' => $featuresArray,
            'target_audience' => $validated['target_audience'],
            'price' => $validated['price'],
            'unique_selling_points' => $validated['unique_selling_points'],
            'headline' => $generated['headline'],
            'subheadline' => $generated['subheadline'],
            'generated_description' => $generated['generated_description'],
            'benefits' => $generated['benefits'],
            'features_breakdown' => $generated['features_breakdown'],
            'social_proof_placeholder' => $generated['social_proof_placeholder'],
            'pricing_display' => $generated['pricing_display'],
            'cta_text' => $generated['cta_text'],
            'template' => $request->input('template', $page->template),
        ]);

        return redirect()->route('pages.show', $page)->with('success', 'Page regenerated!');
    }

    /**
     * Remove the specified sales page from storage.
     */
    public function destroy(SalesPage $page)
    {
        $this->authorize('delete', $page);
        $page->delete();
        return redirect()->route('pages.index')->with('success', 'Page deleted.');
    }

    /**
     * Regenerate a single section of the sales page via AJAX.
     */
    public function regenerateSection(Request $request, SalesPage $page, LLMService $llm)
    {
        $this->authorize('update', $page);
        $section = $request->input('section');
        $allowed = ['headline', 'subheadline', 'generated_description', 'benefits', 'features_breakdown', 'social_proof_placeholder', 'pricing_display', 'cta_text'];
        if (!in_array($section, $allowed)) {
            return response()->json(['error' => 'Invalid section'], 400);
        }

        $productData = [
            'product_name' => $page->product_name,
            'description' => $page->description,
            'key_features' => $page->key_features,
            'target_audience' => $page->target_audience,
            'price' => $page->price,
            'usp' => $page->unique_selling_points,
        ];

        $fullCopy = $llm->generateSalesCopy($productData);
        $newValue = $fullCopy[$section] ?? null;

        if ($newValue) {
            $page->update([$section => $newValue]);
            return response()->json(['success' => true, 'newValue' => $newValue]);
        }
        return response()->json(['error' => 'Could not regenerate'], 500);
    }

    /**
     * Export the sales page as a standalone HTML file.
     */
    public function export(SalesPage $page)
    {
        $this->authorize('view', $page);
        $html = view('pages.export-template', compact('page'))->render();
        return response($html, 200)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="salespage-'.$page->id.'.html"');
    }
}