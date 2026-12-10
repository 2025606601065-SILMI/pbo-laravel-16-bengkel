<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-500">Selamat datang,</p>
                <h1 class="text-base font-bold text-slate-800">{{ Auth::user()->name }}</h1>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600">
                Bengkel Motor & Mobil
            </span>
        </div>
    </x-slot>

    @php
        $isAdmin = in_array(Auth::user()->role ?? '', ['owner', 'admin'], true);
        $totalParts = \App\Models\Item::where('category', 'part')->count();
        $totalServices = \App\Models\Item::where('category', 'service')->count();
        $lowStockItems = \App\Models\Item::where('category', 'part')
            ->where('stock', '<=', 3)
            ->orderBy('stock')
            ->limit(5)
            ->get();
        $activeOrders = \App\Models\WorkOrder::whereIn('status', ['antre', 'proses'])->count();
        $todayRevenue = \App\Models\WorkOrder::whereDate('created_at', today())
            ->where('is_paid', true)
            ->sum('total_price');
        $totalVehicles = \App\Models\Vehicle::count();
    @endphp

    <!-- Ringkasan Cepat -->
    <div class="grid grid-cols-2 gap-3 mb-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Servis Aktif</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $activeOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Antre & proses</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Omzet Hari Ini</p>
            <p class="text-lg font-extrabold text-emerald-600 mt-1">
                Rp {{ number_format($todayRevenue, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-0.5">Nota lunas hari ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Master Item</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalParts + $totalServices }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ $totalParts }} part &bull; {{ $totalServices }} jasa</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-medium text-slate-500">Kendaraan Terdaftar</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1">{{ $totalVehicles }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Motor & mobil pelanggan</p>
        </div>
    </div>

    <!-- Aksi Cepat -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-4">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Aksi Cepat</h2>
        <div class="grid grid-cols-2 gap-2.5">
            <a href="{{ route('work-orders.create') }}"
               class="py-3 px-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-center text-xs font-bold shadow-sm">
                + Buat Nota Servis
            </a>
            <a href="{{ route('customers.create') }}"
               class="py-3 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-center text-xs font-bold">
                + Pelanggan / Plat
            </a>
            <a href="{{ route('items.create') }}"
               class="py-3 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-center text-xs font-bold">
                + Tambah Part / Jasa
            </a>
            @if ($isAdmin)
                <a href="{{ route('reports.index') }}"
                   class="py-3 px-3 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-center text-xs font-bold">
                    Laporan Omzet
                </a>
            @else
                <a href="{{ route('work-orders.index') }}"
                   class="py-3 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-center text-xs font-bold">
                    Antrean Servis
                </a>
            @endif
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Stok Menipis</h2>
            <a href="{{ route('items.index', ['category' => 'part']) }}" class="text-xs font-semibold text-blue-600">
                Semua &rarr;
            </a>
        </div>

        <div class="space-y-2">
            @forelse ($lowStockItems as $item)
                <a href="{{ route('items.edit', $item) }}"
                   class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-100">
                    <div class="min-w-0 pr-2">
                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $item->name }}</p>
                        <p class="text-xs text-slate-400">Rp {{ number_format($item->sell_price, 0, ',', '.') }}</p>
                    </div>
                    <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $item->stock <= 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-800' }}">
                        Sisa {{ $item->stock }}
                    </span>
                </a>
            @empty
                <p class="text-xs text-slate-400 text-center py-3">
                    Semua stok sparepart aman atau belum ada data sparepart.
                </p>
            @endforelse
        </div>
    </div>
</x-app-layout>
