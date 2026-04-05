<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class WeatherController extends Controller
{
    public function index()
    {
        return view("weather");
    }
    public function getWeather(Request $request)
    {
        $city = $request->city;
        $apiKey = env("WEATHER_API_KEY");
        $response =Http::get("https://api.openweathermap.org/data/2.5/weather", [
            'q'     => $city,
            'appid' => $apiKey,
            'units' => 'metric'
        ]);
        $data = $response->json();
        return view ("weather" , [
            "weather" => $data,
            'city' => $city
        ]);
    }
}
