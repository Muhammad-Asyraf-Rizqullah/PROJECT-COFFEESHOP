<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kopijo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-900 flex items-center justify-center min-h-screen text-stone-100">

    <div class="w-full max-w-md p-8 mx-4 bg-stone-800/80 backdrop-blur-md rounded-2xl shadow-xl border border-stone-700">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold tracking-wider text-amber-500">Login Kasir / Admin</h1>
            <p class="text-stone-400 text-sm mt-1">Masuk untuk mengelola pesanan, menu, stok, dan laporan.</p>
        </div>

        {{-- Form Login diarahkan ke route('login.post') --}}
        <form action="{{ route('proses.login') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="username" class="block text-sm font-medium text-stone-300 mb-1">Username</label>
                <input type="text" id="username" name="username" required
                    class="w-full px-4 py-2.5 bg-stone-900 border border-stone-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-100 placeholder-stone-500"
                    placeholder="Masukkan username Anda">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-stone-300 mb-1">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2.5 bg-stone-900 border border-stone-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 text-stone-100 placeholder-stone-500"
                    placeholder="••••••••">
            </div>

            <div>
                <button type="submit" 
                    class="w-full py-3 px-4 bg-amber-600 hover:bg-amber-500 text-stone-950 font-semibold rounded-lg transition duration-200 shadow-lg shadow-amber-600/20">
                    Masuk Aplikasi
                </button>
            </div>
        </form>

        <div class="text-center mt-8 pt-4 border-t border-stone-700/50 space-y-3">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center text-sm text-amber-400 hover:text-amber-300">
                ← Lanjut sebagai Pembeli
            </a>
            <p class="text-xs text-stone-500">&copy; 2026 Kopijo Team. All rights reserved.</p>
        </div>
    </div>

</body>
</html>