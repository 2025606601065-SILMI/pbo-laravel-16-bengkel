<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Akun - {{ config('app.name', 'Silmy Garage') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <main class="w-full max-w-sm bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h1 class="text-2xl font-extrabold text-slate-900">Siapkan Silmy Garage</h1>
        <p class="text-sm text-slate-500 mt-1 mb-6">Buat akun pemilik pertama untuk memulai.</p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama pemilik</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                       autocomplete="name"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata sandi</label>
                <input id="password" name="password" type="password" required autocomplete="new-password"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Ulangi kata sandi</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5 focus:border-blue-500 focus:ring-blue-500">
            </div>
            <button type="submit" class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700">
                Buat akun dan mulai
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-slate-500">
            <a href="{{ route('login') }}" class="font-semibold text-blue-600">Kembali ke masuk</a>
        </p>
    </main>
</body>
</html>
