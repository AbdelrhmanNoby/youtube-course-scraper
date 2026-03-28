<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiGeneratorService
{
    /**
     * Generate educational playlist titles using Gemini API.
     *
     * @param string $category
     * @return array
     */
    public function generateTitles(string $category): array
    {
        $key = config('services.gemini.key');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$key}";

        try {
            $response = Http::post($url, [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => "Generate exactly 10 to 20 educational YouTube playlist titles for learning: {$category}. Return ONLY a valid JSON array of strings, without markdown formatting or any other text."
                            ]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $content = $response->json('candidates.0.content.parts.0.text');

                if ($content) {
                    $titles = json_decode(trim($content), true);
                    if (is_array($titles)) {
                        return $titles;
                    }
                }
            }

            Log::error('Gemini API response was invalid or unsuccessful.', ['response' => $response->body()]);
            return [];

        } catch (\Exception $e) {
            Log::error('Error fetching titles from Gemini API: ' . $e->getMessage());
            return [];
        }
    }
}
