<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mindfulness Class')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800">
    <header class="bg-green-600 text-white py-4">
        <div class="container mx-auto px-6">
            <h1 class="text-xl font-semibold">Kelas Mindfulness</h1>
        </div>
    </header>

    <main class="py-8 px-6">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-10">
        <p>&copy; {{ date('Y') }} Mindfulness Class</p>
    </footer>
</body>
</html>
