<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-2">
            <div>
                <h1 class="text-base font-bold text-slate-800">Servis</h1>
                <p class="text-xs text-slate-500">Daftar nota dan progres pekerjaan</p>
            </div>
            <a href="{{ route('work-orders.create') }}" class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white">
                + Nota baru
            </a>
        </div>
    </x-slot>

    <form method="GET" action="{{ route('work-orders.index') }}" class="mb-3 space-y-2">
        <input name="search" value="{{ $search }}" placeholder="Cari nota, pelanggan, atau nomor polisi"
               class="w-full rounded-xl border-slate-300 text-sm">
        <div class="grid grid-cols-4 gap-2">
            @foreach (['' => 'Semua', 'antre' => 'Antre', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $value => $label)
                <a href="{{ route('work-orders.index', ['search' => $search, 'status' => $value]) }}"
                   class="rounded-lg border py-2 text-center text-xs font-semibold {{ $status === $value ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-600' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <button class="w-full rounded-xl bg-slate-800 py-2 text-sm font-semibold text-white">Cari servis</button>
    </form>

    <div class="space-y-3">
        @forelse ($workOrders as $workOrder)
            <a href="{{ route('work-orders.show', $workOrder) }}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-bold text-slate-800">{{ $workOrder->invoice_no }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $workOrder->vehicle->customer->name }}</p>
                        <p class="text-xs text-slate-500">{{ $workOrder->vehicle->plate_number }} · {{ $workOrder->vehicle->brand }} {{ $workOrder->vehicle->model }}</p>
                    </div>
                    <span class="rounded-lg px-2 py-1 text-xs font-bold
                        {{ $workOrder->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : ($workOrder->status === 'proses' ? 'bg-blue-100 text-blue-700' : 'bg-amber-100 text-amber-800') }}">
                        {{ ucfirst($workOrder->status) }}
                    </span>
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                    <span class="text-xs {{ $workOrder->is_paid ? 'text-emerald-700' : 'text-red-600' }}">
                        {{ $workOrder->is_paid ? 'Lunas' : 'Belum dibayar' }}
                    </span>
                    <span class="font-bold text-slate-900">Rp {{ number_format($workOrder->total_price, 0, ',', '.') }}</span>
                </div>
            </a>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="font-semibold text-slate-700">Belum ada nota servis.</p>
                <p class="mt-1 text-sm text-slate-500">Buat nota baru setelah data pelanggan, kendaraan, dan item tersedia.</p>
            </div>
        @endforelse
    </div>

    @if ($workOrders->hasPages())
        <div class="mt-4">{{ $workOrders->links() }}</div>
    @endif
</x-app-layout>
