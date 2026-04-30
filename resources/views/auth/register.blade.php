<!DOCTYPE html>
<html>
<head>
    <title>Register - E-Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B1B2B] h-screen flex items-center justify-center">

<div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">

    <h2 class="text-2xl font-bold text-center text-[#14B8A6] mb-6">
        📚 Register E-Library
    </h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <input name="name" placeholder="Nama Lengkap"
            class="w-full mb-3 p-3 border rounded-lg focus:ring-2 focus:ring-[#14B8A6]">

        <input name="email" type="email" placeholder="Email"
            class="w-full mb-3 p-3 border rounded-lg focus:ring-2 focus:ring-[#14B8A6]">

        <input name="password" type="password" placeholder="Password"
            class="w-full mb-3 p-3 border rounded-lg focus:ring-2 focus:ring-[#14B8A6]">

        <input name="password_confirmation" type="password" placeholder="Konfirmasi Password"
            class="w-full mb-4 p-3 border rounded-lg focus:ring-2 focus:ring-[#14B8A6]">

        <button class="w-full bg-[#14B8A6] hover:bg-[#0D9488] text-white py-2 rounded-lg transition">
            Register
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Sudah punya akun?
        <a href="/login" class="text-[#14B8A6] font-semibold">Login</a>
    </p>

</div>

</body>
</html>
