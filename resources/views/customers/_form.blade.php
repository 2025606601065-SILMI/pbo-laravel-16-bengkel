@php
    $selectedVehicleType = old('vehicle.vehicle_type', 'motor');
@endphp

<div class="space-y-4">
    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">
            Nama Pelanggan <span class="text-red-500">*</span>
        </label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $customer->name ?? '') }}"
               required
               placeholder="Contoh: Budi Santoso"
               class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
        @error('name')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone" class="block text-xs font-bold text-slate-700 mb-1">
            No. HP / WhatsApp <span class="text-slate-400 font-normal">(untuk kirim nota WA)</span>
        </label>
        <input id="phone"
               type="tel"
               name="phone"
               value="{{ old('phone', $customer->phone ?? '') }}"
               placeholder="081234567890"
               class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
        @error('phone')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="address" class="block text-xs font-bold text-slate-700 mb-1">
            Alamat <span class="text-slate-400 font-normal">(opsional)</span>
        </label>
        <textarea id="address"
                  name="address"
                  rows="2"
                  placeholder="Alamat singkat pelanggan"
                  class="w-full rounded-xl border-slate-300 text-sm py-2.5 px-3.5 focus:border-blue-500 focus:ring-blue-500">{{ old('address', $customer->address ?? '') }}</textarea>
        @error('address')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Tambah Kendaraan (Motor / Mobil) -->
    <div class="pt-3 border-t border-slate-200 space-y-3" x-data="{ vehicleType: '{{ $selectedVehicleType }}' }">
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">
            {{ isset($customer) ? 'Tambah Kendaraan Baru (Opsional)' : 'Data Kendaraan (Motor / Mobil)' }}
        </p>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kendaraan</label>
            <div class="grid grid-cols-2 gap-2">
                <label class="cursor-pointer">
                    <input type="radio" name="vehicle[vehicle_type]" value="motor" x-model="vehicleType" class="sr-only">
                    <div :class="vehicleType === 'motor' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300'"
                         class="text-center py-2.5 rounded-xl border text-xs font-bold transition">
                        Motor (+2.000 KM)
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="vehicle[vehicle_type]" value="mobil" x-model="vehicleType" class="sr-only">
                    <div :class="vehicleType === 'mobil' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-slate-700 border-slate-300'"
                         class="text-center py-2.5 rounded-xl border text-xs font-bold transition">
                        Mobil (+5.000 KM)
                    </div>
                </label>
            </div>
            @error('vehicle.vehicle_type')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="plate_number" class="block text-xs font-bold text-slate-700 mb-1">Nomor Polisi (Plat)</label>
            <input id="plate_number"
                   type="text"
                   name="vehicle[plate_number]"
                   value="{{ old('vehicle.plate_number') }}"
                   placeholder="Contoh: BE1234AB"
                   class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 uppercase font-mono focus:border-blue-500 focus:ring-blue-500">
            @error('vehicle.plate_number')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-2.5">
            <div>
                <label for="brand" class="block text-xs font-bold text-slate-700 mb-1">Merk</label>
                <input id="brand"
                       type="text"
                       name="vehicle[brand]"
                       value="{{ old('vehicle.brand') }}"
                       placeholder="Honda / Toyota"
                       class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
                @error('vehicle.brand')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="model" class="block text-xs font-bold text-slate-700 mb-1">Tipe / Model</label>
                <input id="model"
                       type="text"
                       name="vehicle[model]"
                       value="{{ old('vehicle.model') }}"
                       placeholder="Vario / Avanza"
                       class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
                @error('vehicle.model')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    <div class="pt-2 flex gap-2">
        <a href="{{ route('customers.index') }}"
           class="w-1/3 text-center py-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-semibold">
            Batal
        </a>
        <button type="submit"
                class="w-2/3 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow">
            {{ $submitLabel ?? 'Simpan' }}
        </button>
    </div>
</div>
