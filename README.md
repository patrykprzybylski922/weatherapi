# Weather API with Laravel 12

This project is a simple **Weather API** built with **Laravel 12**.\
It fetches weather data from **OpenWeather API (v2.5)** and demonstrates
integration with external APIs, request validation, caching, and
authentication using **Laravel Sanctum**.

------------------------------------------------------------------------

## 🚀 Features

-   Fetch current weather data for any city
-   Secured endpoint with **Laravel Sanctum**
-   **Laravel Cache** -- supports multiple drivers (file, Redis, array)
-   Configurable API key and cache settings
-   Rate limiting (`throttle:60,1`) → max 60 requests per minute per
    user

------------------------------------------------------------------------

## 📂 Installation

Clone the repository and install dependencies:

``` bash
git clone https://github.com/patrykprzybylski922/weatherapi.git
cd weatherapi
composer install
cp .env.example .env
php artisan key:generate
```

Set your **OpenWeather API key** in `.env`:

``` env
OPENWEATHER_API_KEY=your_api_key_here
OPENWEATHER_BASE_URL=https://api.openweathermap.org/data/2.5
```

------------------------------------------------------------------------

## ⚙️ Configuration

Weather service config can be found in `config/weather.php`:

``` php
return [
   'base_url'  => env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org/data/2.5'),
    'api_key'   => env('OPENWEATHER_API_KEY'),
    'units'     => env('OPENWEATHER_UNITS', 'metric'),
    'lang'      => env('OPENWEATHER_LANG', 'en'),
    'cache_ttl' => env('OPENWEATHER_CACHE_TTL', 600) //seconds,
];
```

------------------------------------------------------------------------

## 🔐 Authentication

This project uses **Laravel Sanctum** to protect the API.\
Each request must include a **Bearer Token** in the header.

### Use Token

Include the token in requests:

``` bash
curl -H "Authorization: Bearer your_token_here" "http://localhost:8000/api/weather?city=London"
```

------------------------------------------------------------------------

## 📡 API Endpoint

**GET** `/api/weather?city={CITY_NAME}`

Example:

``` bash
curl -H "Authorization: Bearer your_token_here" "http://localhost:8000/api/weather?city=Elbląg"
```

Response:

``` json
{
    "city": "Elblag",
    "temp": 18.81,
    "feels_like": 19.07,
    "humidity": 89,
    "weather": "overcast clouds",
    "source": "openweather",
    "fetched_at": "2025-09-19 16:45:35"
}
```

------------------------------------------------------------------------

## 🛠️ Development

Run the local server:

``` bash
php artisan serve
```

Clear cache:

``` bash
php artisan cache:clear
```

------------------------------------------------------------------------


