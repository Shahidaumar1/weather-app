<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weather App</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            width: 400px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        h1 { color: #333; margin-bottom: 20px; }
        input {
            width: 70%;
            padding: 12px;
            border: 2px solid #667eea;
            border-radius: 10px;
            font-size: 16px;
            outline: none;
        }
        button {
            padding: 12px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            margin-left: 5px;
        }
        .weather-info {
            margin-top: 30px;
            background: #f0f4ff;
            padding: 20px;
            border-radius: 15px;
        }
        .temp {
            font-size: 60px;
            font-weight: bold;
            color: #667eea;
        }
        .detail {
            font-size: 18px;
            color: #555;
            margin: 8px 0;
        }
        .error {
            color: red;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>🌤 Weather App</h1>

        <form method="POST" action="/weather">
            @csrf
            <input type="text" name="city" placeholder="City likho..." required>
            <button type="submit">Search</button>
        </form>

        @if(isset($weather) && isset($weather['main']))
            <div class="weather-info">
                <h2>{{ $city }}</h2>
                <div class="temp">{{ round($weather['main']['temp']) }}°C</div>
                <p class="detail">☁ {{ ucfirst($weather['weather'][0]['description']) }}</p>
                <p class="detail">💧 Humidity: {{ $weather['main']['humidity'] }}%</p>
                <p class="detail">🌬 Wind: {{ $weather['wind']['speed'] }} m/s</p>
                <p class="detail">🌡 Feels like: {{ round($weather['main']['feels_like']) }}°C</p>
            </div>
        @elseif(isset($weather))
            <p class="error">❌ City not found.</p>
        @endif
    </div>
</body>
</html>