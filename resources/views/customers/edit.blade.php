<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('customers.index') }}" class="text-slate-500 hover:text-slate-800 text-sm font-semibold">
                &larr; Kembali
            </a>
            <h1 class="text-base font-bold text-slate-800">Edit Pelanggan & Kendaraan</h1>
        </div>
    </x-slot>

    @if ($customer->vehicles->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm mb-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Kendaraan Terdaftar</h2>
            <div class="space-y-2">
                @foreach ($customer->vehicles as $vehicle)
                    <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                        <div>
                            <span class="font-mono font-bold text-sm text-slate-800">{{ $vehicle->plate_number }}</span>
                            <p class="text-xs text-slate-500">{{ $vehicle->brand }} {{ $vehicle->model }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold uppercase {{ $vehicle->isCar() ? 'bg-indigo-100 text-indigo-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ $vehicle->vehicle_type ?? 'motor' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form method="POST" action="{{ route('customers.update', $customer) }}">
            @csrf
            @method('PUT')
            @include('customers._form', ['customer' => $customer, 'submitLabel' => 'Simpan Perubahan'])
        </form>
    </div>
</x-app-layout>
