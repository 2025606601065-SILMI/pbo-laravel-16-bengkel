<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1e293b">

    <title>{{ $title ?? config('app.name', 'Silmy Garage') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 font-sans antialiased">
    @php
        $isAdmin = in_array(Auth::user()->role ?? '', ['owner', 'admin'], true);
    @endphp
    <div class="min-h-screen max-w-md mx-auto bg-slate-50 shadow-sm relative flex flex-col">

        <!-- Top App Bar -->
        <header class="sticky top-0 z-30 bg-slate-800 text-white px-4 h-14 flex items-center justify-between shadow">
            <a href="{{ route('dashboard') }}" class="font-bold text-base tracking-wide">
                Silmy Garage
            </a>

            <div class="flex items-center gap-2 text-xs">
                <a href="{{ route('profile.edit') }}" class="text-slate-200 hover:text-white truncate max-w-[110px]">
                    {{ Auth::user()->name ?? '' }}
                </a>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $isAdmin ? 'bg-amber-400 text-slate-900' : 'bg-slate-700 text-slate-200' }}">
                    {{ Auth::user()->role ?? 'user' }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-slate-700 hover:bg-slate-600 px-2.5 py-1.5 rounded text-xs font-medium">
                        Keluar
                    </button>
                </form>
            </div>
        </header>

        <!-- Judul Halaman -->
        @isset($header)
            <div class="bg-white border-b border-slate-200 px-4 py-3">
                {{ $header }}
            </div>
        @endisset

        <!-- Notifikasi -->
        @if (session('success') || session('error'))
            <div class="px-4 pt-3 space-y-2">
                @if (session('success'))
                    <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 px-3 py-2.5 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-300 text-red-800 px-3 py-2.5 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        @endif

        <!-- Konten Utama -->
        <main class="flex-1 px-4 py-3 pb-24">
            {{ $slot }}
        </main>

        <!-- Bottom Navigation Bar -->
        <nav class="fixed bottom-0 inset-x-0 z-40 max-w-md mx-auto bg-white border-t border-slate-200 shadow-lg">
            <div class="grid {{ $isAdmin ? 'grid-cols-5' : 'grid-cols-4' }} h-16">
                <a href="{{ route('dashboard') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-slate-500' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Home</span>
                </a>

                <a href="{{ route('work-orders.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('work-orders.*') ? 'text-blue-600' : 'text-slate-500' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <span>Servis</span>
                </a>

                <a href="{{ route('items.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('items.*') ? 'text-blue-600' : 'text-slate-500' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Stok</span>
                </a>

                <a href="{{ route('customers.index') }}"
                   class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('customers.*') ? 'text-blue-600' : 'text-slate-500' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pelanggan</span>
                </a>

                @if ($isAdmin)
                    <a href="{{ route('reports.index') }}"
                       class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->routeIs('reports.*') ? 'text-blue-600' : 'text-slate-500' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Laporan</span>
                    </a>
                @endif
            </div>
        </nav>

    </div>
</body>
</html>
