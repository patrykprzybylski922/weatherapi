<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\WeatherService;
use App\Http\Resources\WeatherResource;
use Illuminate\Http\Request;
use App\Http\Requests\Api\WeatherRequest;

class WeatherController extends Controller
{
    protected WeatherService $weather;

    public function __construct(WeatherService $weather)
    {
        $this->weather = $weather;
    }

    public function show(WeatherRequest $request)
    {
        try {
            $data = $this->weather->getCurrentWeather($request->validated()['city']);
            return new WeatherResource($data);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Failed to retrieve weather data',
                'message' => $e->getMessage()
            ], 503);
        }
    }
}
