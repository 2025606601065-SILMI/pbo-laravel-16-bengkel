<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base font-bold text-slate-800">Profil Akun</h1>
    </x-slot>

    <section class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama</label>
                <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <hr>
            <p class="text-sm text-slate-500">Kosongkan bagian kata sandi jika tidak ingin menggantinya.</p>
            <div>
                <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">Kata sandi saat ini</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5">
                @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata sandi baru</label>
                <input id="password" name="password" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5">
                @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Ulangi kata sandi baru</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                       class="w-full rounded-xl border-slate-300 px-3 py-2.5">
            </div>
            <button class="rounded-xl bg-blue-600 px-4 py-3 font-bold text-white hover:bg-blue-700">Simpan perubahan</button>
        </form>
    </section>
</x-app-layout>
