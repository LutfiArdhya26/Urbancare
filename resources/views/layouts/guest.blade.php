<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — UrbanCare</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-50 font-sans text-gray-800 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <a href="{{ \Illuminate\Support\Facades\Route::has('beranda') ? route('beranda') : url('/') }}"
           class="mb-6 text-3xl font-bold tracking-tight text-brand-700">UrbanCare</a>

        <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg ring-1 ring-black/5">
            @yield('content')
        </div>

        <p class="mt-6 text-xs text-gray-500">&copy; {{ date('Y') }} UrbanCare</p>
    </div>
</body>
</html>
