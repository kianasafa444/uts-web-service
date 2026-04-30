<!DOCTYPE html>
<html>
<head>
    <title>E-Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F1F5F9]">

<!-- NAVBAR -->
<div class="flex justify-between items-center px-10 py-4 bg-white shadow">
    <h1 class="text-xl font-bold text-[#0B1B2B]">📚 E-Library</h1>

    <div>
        <a href="/login" class="mr-4 text-gray-600 hover:text-[#14B8A6]">Login</a>
        <a href="/register" class="bg-[#14B8A6] text-white px-4 py-2 rounded-lg hover:bg-[#0D9488]">
            Register
        </a>
    </div>
</div>

<!-- HERO -->
<div class="text-center mt-20 px-6">
    <h2 class="text-4xl font-bold text-[#0B1B2B] mb-4">
        Sistem Perpustakaan Modern
    </h2>

    <p class="text-gray-600 mb-6">
        Kelola buku, peminjaman, dan rekomendasi AI dalam satu platform.
    </p>

    <a href="/login" class="bg-[#14B8A6] text-white px-6 py-3 rounded-lg hover:bg-[#0D9488]">
        Mulai Sekarang
    </a>
</div>

<!-- FEATURES -->
<div class="grid md:grid-cols-3 gap-6 px-10 mt-16">

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">📚 Manajemen Buku</h3>
        <p class="text-gray-600 text-sm">Tambah, edit, dan kelola koleksi buku.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">📦 Peminjaman</h3>
        <p class="text-gray-600 text-sm">Pinjam dan kembalikan buku dengan mudah.</p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3 class="font-bold text-lg mb-2">🤖 AI Assistant</h3>
        <p class="text-gray-600 text-sm">Rekomendasi buku pintar berbasis AI.</p>
    </div>

</div>

</body>
</html>
