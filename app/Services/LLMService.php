<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LLMService
{
    protected ?string $apiKey;
    protected ?string $baseUrl;
    protected ?string $siteUrl;
    protected ?string $siteTitle;

    public function __construct()
    {
        $this->apiKey = config('services.openrouter.api_key');
        $this->baseUrl = config('services.openrouter.api_endpoint');
        $this->siteUrl = config('services.openrouter.site_url');
        $this->siteTitle = config('services.openrouter.site_title');
    }

    public function generateSalesCopy(array $productData): array
    {
        // Validasi konfigurasi wajib
        if (empty($this->apiKey)) {
            throw new \Exception('OpenRouter API key is not configured. Please set OPENROUTER_API_KEY in .env');
        }
        if (empty($this->baseUrl)) {
            throw new \Exception('OpenRouter API endpoint is not configured. Please set OPENROUTER_API_ENDPOINT in .env');
        }

        $prompt = $this->buildPrompt($productData);

        try {
            $model = 'google/gemini-2.0-flash-lite-001'; // Bisa diganti model lain

            // Siapkan header dasar
            $headers = [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
            ];

            // Tambahkan header opsional hanya jika nilai tersedia
            if (!empty($this->siteUrl)) {
                $headers['HTTP-Referer'] = $this->siteUrl;
            }
            if (!empty($this->siteTitle)) {
                $headers['X-Title'] = $this->siteTitle;
            }

            $response = Http::withHeaders($headers)
                ->timeout((int) config('services.openrouter.api_timeout', 30))
                ->post($this->baseUrl . 'chat/completions', [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'You are an expert marketing copywriter. Return ONLY valid JSON, no other text, no markdown formatting.'
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt
                        ]
                    ],
                    'temperature' => 0.7,
                    'response_format' => ['type' => 'json_object']
                ]);

            if (!$response->successful()) {
                Log::error('OpenRouter API error', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                throw new \Exception('AI generation failed: ' . $response->body());
            }

            $content = $response->json('choices.0.message.content');
            $data = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Log::error('Invalid JSON from OpenRouter', ['content' => $content]);
                throw new \Exception('Invalid JSON from AI: ' . json_last_error_msg());
            }

            return $this->normalizeResponse($data);

        } catch (\Exception $e) {
            Log::error('LLMService Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function buildPrompt(array $data): string
    {
        return "
        Product name: {$data['product_name']}
        Description: {$data['description']}
        Key features: " . implode(', ', $data['key_features']) . "
        Target audience: {$data['target_audience']}
        Price: {$data['price']}
        Unique selling points: {$data['usp']}

        Generate a complete sales page copy as JSON with these exact keys:
        - headline (short, powerful)
        - subheadline (supporting line)
        - generated_description (expanded product description, persuasive)
        - benefits (array of 3-4 strings)
        - features_breakdown (array of 4-5 strings, each a feature + short explanation)
        - social_proof_placeholder (a fake testimonial or trust signal)
        - pricing_display (attractive price presentation, e.g. \"Only {$data['price']} – limited offer\")
        - cta_text (e.g. \"Buy Now – Get Started\")
        ";
    }

    protected function normalizeResponse(array $data): array
    {
        return [
            'headline' => $data['headline'] ?? 'Amazing Product',
            'subheadline' => $data['subheadline'] ?? 'Transform your life today',
            'generated_description' => $data['generated_description'] ?? $data['description'] ?? '',
            'benefits' => $data['benefits'] ?? ['Increases productivity', 'Saves time', 'Easy to use'],
            'features_breakdown' => $data['features_breakdown'] ?? ['Feature 1: explanation', 'Feature 2: explanation'],
            'social_proof_placeholder' => $data['social_proof_placeholder'] ?? '"This changed everything!" – Happy Customer',
            'pricing_display' => $data['pricing_display'] ?? 'Special launch price',
            'cta_text' => $data['cta_text'] ?? 'Get Started Now',
        ];
    }
}