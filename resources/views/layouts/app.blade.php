<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Laravel</title>
    
    <!-- Load Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Load Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f4f8; /* Background abu-abu muda yang nyaman */
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <header class="bg-indigo-800 text-white shadow-md p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Sistem Informasi Perpustakaan</h1>
            <!-- Anda bisa menambahkan navigasi di sini -->
        </div>
    </header>

    <main class="py-8 px-4">
        {{-- TEMPAT HALAMAN MUNCUL --}}
        @yield('content')
    </main>

</body>
</html>