<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('items.index') }}" class="text-slate-500 hover:text-slate-800 text-sm font-semibold">
                &larr; Kembali
            </a>
            <h1 class="text-base font-bold text-slate-800">Tambah Sparepart / Jasa</h1>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form method="POST" action="{{ route('items.store') }}">
            @csrf
            @include('items._form', ['submitLabel' => 'Simpan Data'])
        </form>
    </div>
</x-app-layout>
