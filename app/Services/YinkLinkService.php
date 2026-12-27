<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class YinkLinkService
{
    /**
     * Shorten a given URL using the Yink.in API.
     *
     * @param string $originalUrl
     * @param string|null $title
     * @param string|null $customSlug
     * @return string
     */
    public function shorten(string $originalUrl, ?string $title = null, ?string $customSlug = null): string
    {
        $apiKey = config('services.yink.api_key');
        $apiUrl = config('services.yink.api_url', 'https://yink.in/api/v1/links');

        if (empty($apiKey)) {
            return $originalUrl;
        }

        try {
            $payload = [
                'url'   => $originalUrl,
                'title' => $title ?: 'View Once Secret Note',
            ];

            if (!empty($customSlug)) {
                $payload['custom_slug'] = $customSlug;
            }

            $response = Http::withToken($apiKey)
                ->acceptJson()
                ->connectTimeout(2)
                ->timeout(3)
                ->post($apiUrl, $payload);

            if ($response->successful()) {
                $shortUrl = $response->json('data.short_url') ?? $response->json('short_url') ?? $response->json('data.url');
                if (!empty($shortUrl) && is_string($shortUrl)) {
                    return $shortUrl;
                }
            }

            // If 422 error occurs and custom_slug was not provided, retry once with an auto-generated unique slug
            if ($response->status() === 422 && empty($customSlug) && str_contains(strtolower($response->body()), 'slug')) {
                $retryPayload = $payload;
                $retryPayload['custom_slug'] = 'v' . strtolower(Str::random(7));
                $retryRes = Http::withToken($apiKey)
                    ->acceptJson()
                    ->connectTimeout(2)
                    ->timeout(3)
                    ->post($apiUrl, $retryPayload);

                if ($retryRes->successful()) {
                    $shortUrl = $retryRes->json('data.short_url') ?? $retryRes->json('short_url') ?? $retryRes->json('data.url');
                    if (!empty($shortUrl) && is_string($shortUrl)) {
                        return $shortUrl;
                    }
                }
            }

            Log::warning('Yink link shortener API failed: [' . $response->status() . '] ' . $response->body());
        } catch (\Throwable $e) {
            Log::warning('Yink link shortener exception: ' . $e->getMessage());
        }

        return $originalUrl;
    }
}
