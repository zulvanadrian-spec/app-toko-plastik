<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko Plastik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-sm rounded-2xl p-6 shadow-md border border-slate-100 space-y-5">
        <div class="text-center space-y-1">
            <h1 class="text-xl font-bold text-[#1B2A4A]">Toko Plastik</h1>
            <p class="text-xs text-slate-500">Masuk untuk mulai mencatat transaksi</p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-600 text-xs rounded-xl p-3">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-3.5">
            @csrf
            <div>
                <label class="text-xs font-semibold text-slate-600 mb-1 block">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus
                    placeholder="Contoh: owner / karyawan"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <div>
                <label class="text-xs font-semibold text-slate-600 mb-1 block">Password</label>
                <input type="password" name="password" required placeholder="Masukkan password"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1B2A4A]">
            </div>

            <button type="submit"
                class="w-full bg-[#1B2A4A] text-white text-sm font-bold py-2.5 rounded-xl active:scale-95 transition">
                Masuk
            </button>
        </form>
    </div>
</body>
</html>