<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-base font-bold text-slate-800">Stok Sparepart & Jasa</h1>
                <p class="text-xs text-slate-500">Total {{ $items->total() }} item terdaftar</p>
            </div>
            <a href="{{ route('items.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-lg shadow-sm">
                + Tambah
            </a>
        </div>
    </x-slot>

    @php
        $isAdmin = in_array(Auth::user()->role ?? '', ['owner', 'admin'], true);
    @endphp

    <!-- Pencarian & Filter Kategori -->
    <form method="GET" action="{{ route('items.index') }}" class="space-y-3 mb-4">
        <input type="hidden" name="category" value="{{ $category }}">

        <div class="flex gap-2">
            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama atau kode..."
                   class="flex-1 rounded-xl border-slate-300 text-sm py-2.5 px-3 focus:border-blue-500 focus:ring-blue-500 bg-white">
            <button type="submit"
                    class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium">
                Cari
            </button>
        </div>

        <div class="grid grid-cols-3 gap-2">
            <a href="{{ route('items.index', ['search' => $search, 'category' => 'all']) }}"
               class="text-center py-2 rounded-xl text-xs font-semibold border transition {{ $category === 'all' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('items.index', ['search' => $search, 'category' => 'part']) }}"
               class="text-center py-2 rounded-xl text-xs font-semibold border transition {{ $category === 'part' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200' }}">
                Sparepart
            </a>
            <a href="{{ route('items.index', ['search' => $search, 'category' => 'service']) }}"
               class="text-center py-2 rounded-xl text-xs font-semibold border transition {{ $category === 'service' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-600 border-slate-200' }}">
                Jasa Servis
            </a>
        </div>
    </form>

    <!-- Daftar Kartu -->
    <div class="space-y-3">
        @forelse ($items as $item)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 mb-1">
                            @if ($item->isPart())
                                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded-full bg-indigo-100 text-indigo-700">
                                    Sparepart
                                </span>
                            @else
                                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded-full bg-teal-100 text-teal-700">
                                    Jasa
                                </span>
                            @endif

                            @if ($item->code)
                                <span class="text-xs font-mono text-slate-400">{{ $item->code }}</span>
                            @endif
                        </div>

                        <h2 class="font-bold text-slate-800 text-sm leading-snug break-words">
                            {{ $item->name }}
                        </h2>
                    </div>

                    @if ($item->isPart())
                        @php
                            $stockClass = $item->stock <= 0
                                ? 'bg-red-100 text-red-700'
                                : ($item->stock <= 3 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-700');
                        @endphp
                        <span class="shrink-0 px-2.5 py-1 rounded-lg text-xs font-bold {{ $stockClass }}">
                            Stok: {{ $item->stock }}
                        </span>
                    @endif
                </div>

                <!-- Harga & Tombol Aksi -->
                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-base font-extrabold text-slate-900">
                            Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                        </p>
                        @if ($isAdmin && $item->isPart() && $item->buy_price > 0)
                            <p class="text-[11px] text-slate-400">
                                Modal: Rp {{ number_format($item->buy_price, 0, ',', '.') }}
                            </p>
                        @endif
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('items.edit', $item) }}"
                           class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                            Edit
                        </a>

                        @if ($isAdmin)
                            <form method="POST"
                                  action="{{ route('items.destroy', $item) }}"
                                  onsubmit="return confirm('Hapus {{ addslashes($item->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 text-xs font-semibold">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                <p class="text-sm font-semibold text-slate-600">Belum ada data sparepart atau jasa.</p>
                <p class="text-xs text-slate-400 mt-1">Tekan tombol + di bawah untuk menambahkan item pertama.</p>
            </div>
        @endforelse
    </div>

    @if ($items->hasPages())
        <div class="mt-4">
            {{ $items->links() }}
        </div>
    @endif

    <div class="fixed bottom-20 inset-x-0 max-w-md mx-auto px-4 flex justify-end pointer-events-none z-30">
        <a href="{{ route('items.create') }}"
           aria-label="Tambah Sparepart atau Jasa"
           class="pointer-events-auto w-14 h-14 rounded-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white shadow-lg flex items-center justify-center transition">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </a>
    </div>
</x-app-layout>
