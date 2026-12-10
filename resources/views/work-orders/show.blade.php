<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <a href="{{ route('work-orders.index') }}" class="text-slate-500 hover:text-slate-800 text-sm font-semibold">
                    &larr;
                </a>
                <div>
                    <h1 class="text-sm font-bold text-slate-800 font-mono">{{ $workOrder->invoice_no }}</h1>
                    <p class="text-[11px] text-slate-500">{{ $workOrder->created_at?->format('d M Y, H:i') }}</p>
                </div>
            </div>
            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $workOrder->is_paid ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                {{ $workOrder->is_paid ? 'LUNAS' : 'BELUM LUNAS' }}
            </span>
        </div>
    </x-slot>

    <!-- Info Kendaraan & Pelanggan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-3 space-y-2">
        <div class="flex items-center justify-between">
            <span class="font-mono font-extrabold text-base text-slate-900">
                {{ $workOrder->vehicle?->plate_number ?? '-' }}
            </span>
            @if ($serviceSchedule)
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $workOrder->vehicle?->isCar() ? 'bg-indigo-100 text-indigo-700' : 'bg-blue-100 text-blue-700' }}">
                    {{ $serviceSchedule->getVehicleTypeLabel() }}
                </span>
            @endif
        </div>

        <p class="text-xs text-slate-600">
            {{ $workOrder->vehicle?->brand }} {{ $workOrder->vehicle?->model }} &bull;
            Pemilik: <strong>{{ $workOrder->vehicle?->customer?->name ?? '-' }}</strong>
        </p>

        @if ($workOrder->odometer)
            <div class="p-2.5 rounded-xl bg-blue-50 border border-blue-100 text-xs text-blue-900 flex items-center justify-between">
                <span>Odometer Masuk: <strong>{{ number_format($workOrder->odometer, 0, ',', '.') }} KM</strong></span>
                @if ($serviceSchedule)
                    <span>Servis Berikutnya: <strong>{{ number_format($serviceSchedule->calculateNextServiceKm(), 0, ',', '.') }} KM</strong></span>
                @endif
            </div>
        @endif

        @if ($workOrder->complaint)
            <p class="text-xs text-slate-600 bg-slate-50 p-2.5 rounded-xl">
                <strong>Keluhan:</strong> {{ $workOrder->complaint }}
            </p>
        @endif
    </div>

    <!-- Rincian Item & Jasa -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-3">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Rincian Sparepart & Jasa</h2>

        <div class="space-y-2.5">
            @foreach ($workOrder->details as $detail)
                <div class="flex items-start justify-between gap-2 pb-2.5 border-b border-slate-100 last:border-0 last:pb-0">
                    <div>
                        <p class="text-sm font-semibold text-slate-800">{{ $detail->item?->name ?? 'Item' }}</p>
                        <p class="text-xs text-slate-400">
                            {{ $detail->qty }} x Rp {{ number_format($detail->price, 0, ',', '.') }}
                        </p>
                    </div>
                    <p class="text-sm font-bold text-slate-800">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="mt-3 pt-3 border-t border-slate-200 flex items-center justify-between">
            <span class="text-xs font-bold uppercase text-slate-500">Total Tagihan</span>
            <span class="text-lg font-extrabold text-slate-900">
                Rp {{ number_format($workOrder->total_price, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <!-- Fitur Unik: Cetak Thermal 58mm & Kirim WhatsApp -->
    <div class="grid grid-cols-2 gap-2.5 mb-3">
        <a href="{{ route('work-orders.receipt', $workOrder) }}"
           target="_blank"
           class="py-3 px-3 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-center text-xs font-bold shadow-sm">
            Cetak Nota 58mm
        </a>

        @if ($whatsAppUrl)
            <a href="{{ $whatsAppUrl }}"
               target="_blank"
               rel="noopener"
               class="py-3 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-center text-xs font-bold shadow-sm">
                Kirim ke WhatsApp
            </a>
        @else
            <span class="py-3 px-3 rounded-xl bg-slate-200 text-slate-400 text-center text-xs font-semibold">
                No. HP Belum Ada
            </span>
        @endif
    </div>

    <!-- Update Progres & Pembayaran -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm space-y-4">
        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}">
            @csrf
            @method('PATCH')
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Progres Pengerjaan</label>
            <div class="grid grid-cols-3 gap-2">
                @foreach (['antre' => 'Antre', 'proses' => 'Proses', 'selesai' => 'Selesai'] as $value => $label)
                    <button type="submit"
                            name="status"
                            value="{{ $value }}"
                            class="py-2.5 rounded-xl text-xs font-bold border transition {{ $workOrder->status === $value ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </form>

        <form method="POST" action="{{ route('work-orders.payment', $workOrder) }}" class="pt-3 border-t border-slate-100">
            @csrf
            @method('PATCH')
            <input type="hidden" name="is_paid" value="{{ $workOrder->is_paid ? '0' : '1' }}">
            <button type="submit"
                    class="w-full py-3 rounded-xl text-xs font-bold shadow-sm {{ $workOrder->is_paid ? 'bg-amber-100 text-amber-800 hover:bg-amber-200' : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                {{ $workOrder->is_paid ? 'Tandai Belum Lunas' : 'Tandai Sudah Lunas' }}
            </button>
        </form>
    </div>
</x-app-layout>
