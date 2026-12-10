<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('work-orders.index') }}" class="text-sm font-semibold text-slate-500">&larr; Kembali</a>
            <h1 class="text-base font-bold text-slate-800">Buat Nota Servis</h1>
        </div>
    </x-slot>

    @if ($errors->any())
        <div class="mb-3 rounded-xl bg-red-50 p-3 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($customers->isEmpty() || ! $hasVehicles || $items->isEmpty())
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-bold">Data belum siap untuk membuat nota.</p>
            <p class="mt-1">Tambahkan minimal satu pelanggan dengan kendaraan dan satu item (jasa atau sparepart) terlebih dahulu.</p>
            <div class="mt-3 flex flex-wrap gap-2">
                @if ($customers->isEmpty())
                    <a href="{{ route('customers.create') }}" class="rounded-lg bg-white px-3 py-2 font-semibold">Tambah pelanggan</a>
                @elseif (! $hasVehicles)
                    <a href="{{ route('customers.index') }}" class="rounded-lg bg-white px-3 py-2 font-semibold">Tambah kendaraan pada pelanggan</a>
                @endif
                @if ($items->isEmpty())
                    <a href="{{ route('items.create') }}" class="rounded-lg bg-white px-3 py-2 font-semibold">Tambah item</a>
                @endif
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('work-orders.store') }}" class="space-y-4">
            @csrf
            <section class="space-y-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="font-bold text-slate-800">Pelanggan & kendaraan</h2>
                <div>
                    <label for="customer_id" class="mb-1 block text-sm font-semibold text-slate-700">Pelanggan *</label>
                    <select id="customer_id" name="customer_id" required class="w-full rounded-xl border-slate-300">
                        <option value="">Pilih pelanggan</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>{{ $customer->name }} · {{ $customer->phone }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="vehicle_id" class="mb-1 block text-sm font-semibold text-slate-700">Kendaraan *</label>
                    <select id="vehicle_id" name="vehicle_id" required class="w-full rounded-xl border-slate-300">
                        <option value="">Pilih kendaraan</option>
                        @foreach ($customers as $customer)
                            @foreach ($customer->vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" data-customer="{{ $customer->id }}"
                                        @selected(old('vehicle_id') == $vehicle->id)>
                                    {{ $vehicle->plate_number }} · {{ $vehicle->brand }} {{ $vehicle->model }}
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    @error('vehicle_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="odometer" class="mb-1 block text-sm font-semibold text-slate-700">Kilometer kendaraan</label>
                    <input id="odometer" name="odometer" type="number" min="0" value="{{ old('odometer') }}"
                           class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label for="complaint" class="mb-1 block text-sm font-semibold text-slate-700">Keluhan pelanggan</label>
                    <textarea id="complaint" name="complaint" rows="2" class="w-full rounded-xl border-slate-300">{{ old('complaint') }}</textarea>
                </div>
            </section>

            <section class="space-y-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <h2 class="font-bold text-slate-800">Jasa & sparepart</h2>
                @for ($i = 0; $i < 3; $i++)
                    <div class="grid grid-cols-[1fr_5rem] gap-2">
                        <select name="items[{{ $i }}][item_id]" class="item-select min-w-0 rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih jasa / sparepart</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" @selected(old("items.$i.item_id") == $item->id)>
                                    {{ $item->name }} · {{ $item->isPart() ? "stok {$item->stock}" : 'jasa' }} · Rp {{ number_format($item->sell_price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        <input name="items[{{ $i }}][qty]" type="number" min="1" max="10000"
                               value="{{ old("items.$i.qty", $i === 0 ? 1 : '') }}" placeholder="Qty"
                               class="rounded-xl border-slate-300 text-sm" aria-label="Jumlah item {{ $i + 1 }}">
                    </div>
                @endfor
                @error('items') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </section>

            <button class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white hover:bg-blue-700">
                Simpan nota dan kurangi stok
            </button>
            <p class="text-center text-xs text-slate-500">Stok sparepart dikurangi saat nota berhasil dibuat.</p>
        </form>
    @endif

    <script>
        const customerSelect = document.getElementById('customer_id');
        const vehicleSelect = document.getElementById('vehicle_id');
        if (customerSelect && vehicleSelect) {
            const filterVehicles = () => {
                for (const option of vehicleSelect.options) {
                    if (option.value) {
                        option.hidden = option.dataset.customer !== customerSelect.value;
                    }
                }
                if (vehicleSelect.selectedOptions[0]?.hidden) vehicleSelect.value = '';
            };
            customerSelect.addEventListener('change', filterVehicles);
            filterVehicles();
        }
    </script>
</x-app-layout>
