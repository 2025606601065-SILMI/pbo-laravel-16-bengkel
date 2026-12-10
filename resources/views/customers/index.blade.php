<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-base font-bold text-slate-800">Pelanggan & Kendaraan</h1>
                <p class="text-xs text-slate-500">{{ $customers->total() }} pelanggan terdaftar</p>
            </div>
            <a href="{{ route('customers.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3 py-2 rounded-lg shadow-sm">
                + Tambah
            </a>
        </div>
    </x-slot>

    @php
        $isAdmin = in_array(Auth::user()->role ?? '', ['owner', 'admin'], true);
    @endphp

    <form method="GET" action="{{ route('customers.index') }}" class="flex gap-2 mb-4">
        <input type="search"
               name="search"
               value="{{ $search }}"
               placeholder="Cari nama, HP, atau plat nomor..."
               class="flex-1 rounded-xl border-slate-300 text-sm py-2.5 px-3 focus:border-blue-500 focus:ring-blue-500 bg-white">
        <button type="submit"
                class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2.5 rounded-xl text-sm font-medium">
            Cari
        </button>
    </form>

    <div class="space-y-3">
        @forelse ($customers as $customer)
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-bold text-slate-800 text-sm">{{ $customer->name }}</h2>
                        <p class="text-xs text-slate-500">{{ $customer->phone ?: 'Tanpa nomor HP' }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-semibold">
                        {{ $customer->work_orders_count }}x servis
                    </span>
                </div>

                @if ($customer->vehicles->isNotEmpty())
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        @foreach ($customer->vehicles as $vehicle)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $vehicle->isCar() ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-blue-50 text-blue-700 border border-blue-200' }}">
                                <span class="uppercase text-[10px] font-extrabold">{{ $vehicle->vehicle_type ?? 'motor' }}</span>
                                <span class="font-mono">{{ $vehicle->plate_number }}</span>
                                <span class="font-normal text-slate-500">&bull; {{ $vehicle->brand }} {{ $vehicle->model }}</span>
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                    <a href="{{ route('customers.edit', $customer) }}"
                       class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                        Detail / Tambah Kendaraan
                    </a>

                    @if ($isAdmin)
                        <form method="POST"
                              action="{{ route('customers.destroy', $customer) }}"
                              onsubmit="return confirm('Hapus pelanggan {{ addslashes($customer->name) }}?');">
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
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                <p class="text-sm font-semibold text-slate-600">Belum ada data pelanggan.</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan pelanggan beserta plat motor atau mobilnya.</p>
            </div>
        @endforelse
    </div>

    @if ($customers->hasPages())
        <div class="mt-4">
            {{ $customers->links() }}
        </div>
    @endif
</x-app-layout>
