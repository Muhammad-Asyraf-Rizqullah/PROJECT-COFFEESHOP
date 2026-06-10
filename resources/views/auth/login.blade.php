<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Kopijo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        .bg-noise {
            background-image:
                radial-gradient(ellipse 80% 60% at 50% -10%, rgba(245,158,11,0.12) 0%, transparent 60%),
                url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
        }
        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 30px #18181b inset !important;
            -webkit-text-fill-color: #e7e5e4 !important;
        }
        .input-field {
            width: 100%;
            padding: 0.7rem 1rem;
            background: #18181b;
            border: 1px solid #3f3f46;
            border-radius: 0.625rem;
            color: #e7e5e4;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .input-field:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245,158,11,0.12);
        }
        .input-field::placeholder { color: #52525b; }
    </style>
</head>
<body class="bg-[#0c0a09] bg-noise min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-sm">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 bg-amber-500 rounded-2xl mb-4 shadow-lg shadow-amber-500/20">
                <span class="text-stone-950 font-black text-xl">K</span>
            </div>
            <h1 class="text-2xl font-black text-white tracking-tight">Kopijo</h1>
            <p class="text-stone-500 text-sm mt-1">Masuk ke panel kasir</p>
        </div>

        {{-- Error alert --}}
        @if($errors->any() || session('error'))
            <div class="mb-5 flex items-start gap-3 bg-red-950/60 border border-red-800/60 text-red-400 p-4 rounded-xl text-sm">
                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                <span>{{ $errors->first() ?? session('error') }}</span>
            </div>
        @endif

        {{-- Card --}}
        <div class="bg-[#111110] border border-stone-800/70 rounded-2xl p-7 shadow-2xl shadow-black/40">
            <form action="{{ route('proses.login') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-semibold text-stone-400 uppercase tracking-wider mb-2">Username</label>
                    <input type="text" name="username" class="input-field" placeholder="username kamu" value="{{ old('username') }}" required autofocus>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-400 uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password" class="input-field" placeholder="••••••••" required>
                </div>

                <button type="submit"
                    class="w-full py-2.5 bg-amber-500 hover:bg-amber-400 active:bg-amber-600 text-stone-950 font-bold text-sm rounded-xl transition-all shadow-lg shadow-amber-500/20 mt-2">
                    Masuk
                </button>
            </form>
        </div>

        {{-- Footer --}}
        <div class="mt-6 text-center space-y-3">
            <p class="text-[10px] text-stone-700">© 2026 Kopijo</p>
        </div>

    </div>
</body>
</html>