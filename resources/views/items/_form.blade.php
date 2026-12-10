@php
    $selectedCategory = old('category', $item->category ?? 'part');
@endphp

<div class="space-y-4">
    <!-- Pilihan Kategori -->
    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
        <div class="grid grid-cols-2 gap-2">
            <label class="cursor-pointer">
                <input type="radio" name="category" value="part" @checked($selectedCategory === 'part') class="sr-only">
                <div id="category-part-choice"
                     class="text-center py-3 rounded-xl border text-sm font-semibold transition {{ $selectedCategory === 'part' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300' }}">
                    Sparepart
                </div>
            </label>

            <label class="cursor-pointer">
                <input type="radio" name="category" value="service" @checked($selectedCategory === 'service') class="sr-only">
                <div id="category-service-choice"
                     class="text-center py-3 rounded-xl border text-sm font-semibold transition {{ $selectedCategory === 'service' ? 'bg-teal-600 text-white border-teal-600' : 'bg-white text-slate-700 border-slate-300' }}">
                    Jasa Servis
                </div>
            </label>
        </div>
        @error('category')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Nama -->
    <div>
        <label for="name" class="block text-xs font-bold text-slate-700 mb-1">
            Nama <span class="text-red-500">*</span>
        </label>
        <input id="name"
               type="text"
               name="name"
               value="{{ old('name', $item->name ?? '') }}"
               required
               placeholder="Contoh: Oli MPX2 0.8L atau Ganti Oli"
               class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
        @error('name')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Kode Barang (Opsional) -->
    <div>
        <label for="code" class="block text-xs font-bold text-slate-700 mb-1">
            Kode / SKU <span class="text-slate-400 font-normal">(opsional)</span>
        </label>
        <input id="code"
               type="text"
               name="code"
               value="{{ old('code', $item->code ?? '') }}"
               placeholder="Contoh: OLI-MPX2"
               class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 uppercase focus:border-blue-500 focus:ring-blue-500">
        @error('code')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Harga Jual -->
    <div>
        <label for="sell_price" class="block text-xs font-bold text-slate-700 mb-1">
            Harga Jual / Tarif (Rp) <span class="text-red-500">*</span>
        </label>
        <input id="sell_price"
               type="number"
               inputmode="numeric"
               min="0"
               max="999999999999"
               name="sell_price"
               value="{{ old('sell_price', $item->sell_price ?? '') }}"
               required
               placeholder="55000"
               class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
        @error('sell_price')
            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <!-- Harga Modal & Stok (Khusus Sparepart) -->
    <div id="part-fields" @class(['grid grid-cols-2 gap-3', 'hidden' => $selectedCategory !== 'part'])>
        <div>
            <label for="buy_price" class="block text-xs font-bold text-slate-700 mb-1">
                Harga Modal (Rp)
            </label>
            <input id="buy_price"
                   type="number"
                   inputmode="numeric"
                   min="0"
                   max="999999999999"
                   name="buy_price"
                   value="{{ old('buy_price', $item->buy_price ?? 0) }}"
                   placeholder="42000"
                   class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
            @error('buy_price')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="stock" class="block text-xs font-bold text-slate-700 mb-1">
                Stok Saat Ini
            </label>
            <input id="stock"
                   type="number"
                   inputmode="numeric"
                   min="0"
                   max="4294967295"
                   name="stock"
                   value="{{ old('stock', $item->stock ?? 0) }}"
                   placeholder="10"
                   class="w-full rounded-xl border-slate-300 text-sm py-3 px-3.5 focus:border-blue-500 focus:ring-blue-500">
            @error('stock')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Tombol Simpan & Batal -->
    <div class="pt-2 flex gap-2">
        <a href="{{ route('items.index') }}"
           class="w-1/3 text-center py-3 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-sm font-semibold">
            Batal
        </a>
        <button type="submit"
                class="w-2/3 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow">
            {{ $submitLabel }}
        </button>
    </div>
</div>

<script>
    const categoryInputs = document.querySelectorAll('input[name="category"]');
    const partFields = document.getElementById('part-fields');
    const partChoice = document.getElementById('category-part-choice');
    const serviceChoice = document.getElementById('category-service-choice');
    const setCategory = () => {
        const isPart = document.querySelector('input[name="category"]:checked')?.value === 'part';
        partFields.classList.toggle('hidden', !isPart);
        partChoice.className = `text-center py-3 rounded-xl border text-sm font-semibold transition ${isPart ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-700 border-slate-300'}`;
        serviceChoice.className = `text-center py-3 rounded-xl border text-sm font-semibold transition ${isPart ? 'bg-white text-slate-700 border-slate-300' : 'bg-teal-600 text-white border-teal-600'}`;
    };
    categoryInputs.forEach((input) => input.addEventListener('change', setCategory));
</script>
