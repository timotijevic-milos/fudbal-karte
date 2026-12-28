<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fudbal karte</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
    <div class="min-h-screen flex flex-col items-center justify-center p-6">
        <h1 class="text-4xl font-bold">Fudbal karte</h1>
        <p class="mt-3 text-gray-600 text-center max-w-md">Online prodaja karata za fudbalske utakmice. Izaberite utakmicu i sektor, platite i pokažite šifru karte na ulazu.</p>
        <div class="mt-8 flex gap-4">
            @auth
                <a href="{{ route('shop.index') }}" class="rounded-md bg-gray-800 px-5 py-2 text-white hover:bg-gray-700">Utakmice</a>
            @else
                <a href="{{ route('login') }}" class="rounded-md bg-gray-800 px-5 py-2 text-white hover:bg-gray-700">Prijava</a>
                <a href="{{ route('register') }}" class="rounded-md border border-gray-800 px-5 py-2 hover:bg-white">Registracija</a>
            @endauth
        </div>
    </div>
</body>
</html>
