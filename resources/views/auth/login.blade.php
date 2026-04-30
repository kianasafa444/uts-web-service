<!DOCTYPE html>
<html>
<head>
    <title>Login - E-Library</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0B1B2B] h-screen flex items-center justify-center">

<div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-xl">

    <h2 class="text-2xl font-bold text-center text-[#14B8A6] mb-6">
        📚 E-Library Login
    </h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-600 p-2 rounded mb-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input name="email" type="email" placeholder="Email"
            class="w-full mb-3 p-3 border rounded-lg focus:ring-2 focus:ring-[#14B8A6]">

        <input name="password" type="password" placeholder="Password"
            class="w-full mb-4 p-3 border rounded-lg focus:ring-2 focus:ring-[#14B8A6]">

        <button class="w-full bg-[#14B8A6] hover:bg-[#0D9488] text-white py-2 rounded-lg transition">
            Login
        </button>
    </form>

    <p class="text-center mt-4 text-sm">
        Belum punya akun?
        <a href="/register" class="text-[#14B8A6] font-semibold">Register</a>
    </p>

</div>

</body>
</html>
