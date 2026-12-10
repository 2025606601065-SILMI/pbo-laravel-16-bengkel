<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'Silmy Garage') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <main class="w-full max-w-sm bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900">Silmy Garage</h1>
        <p class="text-sm text-slate-500 mt-1 mb-6">Masuk untuk mengelola operasional bengkel.</p>

        @if (session('error'))
            <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ session('error') }}</p>
        @endif
        @if ($errors->any())
            <p class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300">
                Ingat saya
            </label>
            <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700">
                Masuk
            </button>
        </form>

        @unless (\App\Models\User::query()->exists())
            <p class="mt-5 text-center text-sm text-slate-500">
                Pertama kali? <a href="{{ route('register') }}" class="font-semibold text-blue-600">Buat akun pemilik</a>
            </p>
        @endunless
    </main>
</body>
</html>
