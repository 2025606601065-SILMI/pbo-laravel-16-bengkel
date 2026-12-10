<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-base font-bold text-slate-800">Laporan Omzet & Laba</h1>
            <p class="text-xs text-slate-500">Rekapitulasi transaksi bengkel (Khusus Admin/Owner)</p>
        </div>
    </x-slot>

    <!-- Filter Tanggal -->
    <form method="GET" action="{{ route('reports.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-4 space-y-3">
        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label for="start_date" class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
                <input id="start_date"
                       type="date"
                       name="start_date"
                       value="{{ $startDate }}"
                       class="w-full rounded-xl border-slate-300 text-xs py-2.5 px-3">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                <input id="end_date"
                       type="date"
                       name="end_date"
                       value="{{ $endDate }}"
                       class="w-full rounded-xl border-slate-300 text-xs py-2.5 px-3">
            </div>
        </div>
        <button type="submit"
                class="w-full py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold">
            Tampilkan Laporan
        </button>
    </form>

    <!-- Ringkasan Keuangan -->
    <div class="grid grid-cols-2 gap-3 mb-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Omzet Lunas</p>
            <p class="text-base font-extrabold text-emerald-600 mt-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ $paidOrdersCount }} nota lunas</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Estimasi Laba Bersih</p>
            <p class="text-base font-extrabold text-blue-600 mt-1">
                Rp {{ number_format($totalEstimatedProfit, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-0.5">Jual dikurangi modal</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Total Nota</p>
            <p class="text-xl font-extrabold text-slate-800 mt-1">{{ $totalOrders }}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">Semua status servis</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500">Piutang / Belum Lunas</p>
            <p class="text-base font-extrabold text-amber-600 mt-1">
                Rp {{ number_format($unpaidAmount, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-0.5">{{ $unpaidOrdersCount }} nota belum bayar</p>
        </div>
    </div>

    <!-- Sparepart & Jasa Terlaris -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-4">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Sparepart & Jasa Terlaris</h2>
        <div class="space-y-2">
            @forelse ($topItems as $row)
                <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="min-w-0 pr-2">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $row->item?->name ?? 'Item' }}</p>
                        <p class="text-[11px] text-slate-400">Terjual {{ $row->total_qty }}x</p>
                    </div>
                    <span class="shrink-0 text-xs font-extrabold text-slate-800">
                        Rp {{ number_format($row->total_sales, 0, ',', '.') }}
                    </span>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-2">Belum ada transaksi pada rentang tanggal ini.</p>
            @endforelse
        </div>
    </div>

    <!-- Daftar Transaksi Periode Ini -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Riwayat Nota Periode Ini</h2>
        <div class="space-y-2">
            @forelse ($orders as $order)
                <a href="{{ route('work-orders.show', $order) }}"
                   class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-100">
                    <div>
                        <p class="text-xs font-mono font-bold text-slate-800">{{ $order->invoice_no }}</p>
                        <p class="text-[11px] text-slate-500">
                            {{ $order->vehicle?->plate_number ?? '-' }} &bull; {{ $order->created_at?->format('d/m/Y') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-extrabold text-slate-900">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </p>
                        <span class="text-[10px] font-bold {{ $order->is_paid ? 'text-emerald-600' : 'text-amber-600' }}">
                            {{ $order->is_paid ? 'LUNAS' : 'BELUM LUNAS' }}
                        </span>
                    </div>
                </a>
            @empty
                <p class="text-xs text-slate-400 text-center py-3">Tidak ada transaksi pada rentang tanggal ini.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
