<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('items.index') }}" class="text-slate-500 hover:text-slate-800 text-sm font-semibold">
                &larr; Kembali
            </a>
            <h1 class="text-base font-bold text-slate-800">Edit Item</h1>
        </div>
    </x-slot>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form method="POST" action="{{ route('items.update', $item) }}">
            @csrf
            @method('PUT')
            @include('items._form', ['item' => $item, 'submitLabel' => 'Perbarui Data'])
        </form>
    </div>
</x-app-layout>
