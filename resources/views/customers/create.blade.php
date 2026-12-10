<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('customers.index') }}" class="text-sm font-semibold text-slate-500">&larr; Kembali</a>
            <h1 class="text-base font-bold text-slate-800">Tambah Pelanggan</h1>
        </div>
    </x-slot>
    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf
            @include('customers._form')
        </form>
    </section>
</x-app-layout>
