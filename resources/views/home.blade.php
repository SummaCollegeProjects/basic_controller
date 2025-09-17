<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body>
    <div class="flex flex-col md:flex-row gap-4 justify-center items-center mt-10">
    <a href="{{ url('/contact') }}" class="flex-1 text-center px-4 py-3 bg-blue-600 text-white rounded-xl shadow-lg hover:bg-blue-700 transition font-bold text-base whitespace-nowrap tracking-wide border-2 border-blue-500 hover:scale-105 duration-200">Contact</a>
    <a href="{{ url('/about_us') }}" class="flex-1 text-center px-4 py-3 bg-green-600 text-white rounded-xl shadow-lg hover:bg-green-700 transition font-bold text-base whitespace-nowrap tracking-wide border-2 border-green-500 hover:scale-105 duration-200">Over ons</a>
    <a href="{{ url('/our_team') }}" class="flex-1 text-center px-4 py-3 bg-purple-600 text-white rounded-xl shadow-lg hover:bg-purple-700 transition font-bold text-base whitespace-nowrap tracking-wide border-2 border-purple-500 hover:scale-105 duration-200">Ons team</a>
    </div>
</body>
</html>