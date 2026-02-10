<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Peminjaman Pakaian</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-pink-50 min-h-screen">

    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between">
            <a href="/" class="text-pink-600 font-bold text-xl">
                RENT FASHION
            </a>

            <div class="space-x-4 text-sm">
                <a href="{{ route('shop.index') }}">Shop</a>
                <a href="{{ route('invoice.index') }}">Riwayat</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

</body>
</html>
