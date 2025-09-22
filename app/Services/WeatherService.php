<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\RequestException;

class WeatherService
{
    private string $baseUrl;
    private string $apiKey;
    private int $ttl;
    private string $units;
    private string $lang;

    public function __construct()
    {
        $this->baseUrl = config('weather.base_url');
        $this->apiKey  = config('weather.api_key');
        $this->ttl     = (int) config('weather.cache_ttl', 600);
        $this->units   = config('weather.units', 'metric');
        $this->lang    = config('weather.lang', 'en');
    }

    public function getCurrentWeather(string $city): array
    {
        $cacheKey = "weather:current:" . strtolower($city);

       //return data from the cache if it exists
        if ($cached = Cache::get($cacheKey)) {
            return array_merge($cached, ['source' => 'cache']);
        }

        try {
            $response = Http::retry(2, 100)
                ->timeout(5)
                ->get("{$this->baseUrl}/weather", [
                    'q'     => $city,
                    'appid' => $this->apiKey,
                    'units' => $this->units,
                    'lang'  => $this->lang,
                ]);

            if ($response->successful()) {
                $data = $response->json();

                $result = [
                    'city'       => $data['name'] ?? $city,
                    'temp'       => $data['main']['temp'] ?? null,
                    'feels_like' => $data['main']['feels_like'] ?? null,
                    'pressure'   => $data['main']['pressure'] ?? null,
                    'humidity'   => $data['main']['humidity'] ?? null,
                    'weather'    => $data['weather'][0]['description'] ?? null,
                    'raw'        => $data,
                    'source'     => 'openweather',
                ];

                Cache::put($cacheKey, $result, $this->ttl);
                return $result;
            }

            // API error handling
            Log::warning('OpenWeather returned non-success', [
                'status' => $response->status(),
                'city'   => $city,
                'body'   => $response->body(),
            ]);

            throw new \RuntimeException("OpenWeather API error: {$response->status()}");

        } catch (\Throwable $e) {
            Log::error('OpenWeather request failed', [
                'message' => $e->getMessage(),
                'city'    => $city,
            ]);

            if ($cached) {
                return array_merge($cached, ['source' => 'cache_fallback']);
            }

            throw $e;
        }
    }
}
