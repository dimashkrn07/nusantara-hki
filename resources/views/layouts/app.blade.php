<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal Resmi Pusat Inovasi dan HKI Politeknik Negeri Banjarmasin (Poliban) — katalog inovasi terapan dan status perlindungan Kekayaan Intelektual.')">
    <title>@yield('title', 'Pusat Inovasi & HKI Poliban')</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-canvas text-ink font-sans antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-deep-navy focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-md">
        Lewati ke konten utama
    </a>

    <x-navbar />

    <main id="konten-utama" class="flex-1 min-w-0">
        @yield('content')
    </main>

    <x-footer />
</body>
</html>
