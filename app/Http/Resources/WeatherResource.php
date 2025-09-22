<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class WeatherResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'city'       => $this['city'] ?? null,
            'temp'       => $this['temp'] ?? null,
            'feels_like' => $this['feels_like'] ?? null,
            'humidity'   => $this['humidity'] ?? null,
            'weather'    => $this['weather'] ?? null,
            'source'     => $this['source'] ?? null,
            'fetched_at' => now()->toDateTimeString(),
        ];
    }
}
