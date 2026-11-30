<x-partials.layout.app title="Profil">
    <div class="mb-6 flex items-start gap-3">
        <a href="{{ route(auth()->user()->role . '.dashboard') }}"
           onclick="if (window.history.length > 1) { event.preventDefault(); window.history.back(); }"
           aria-label="Kembali"
           title="Kembali"
           class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500 transition hover:bg-slate-200">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Profil</h2>
            <p class="mt-1 text-sm text-slate-500">Perbarui password akun {{ auth()->user()->nama }}.</p>
        </div>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 max-w-2xl">
        <div class="card-body p-8">
            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">Password Lama</label>
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password"
                           class="w-full px-4 py-2 border-2 rounded-lg @error('current_password') border-red-500 @enderror" required>
                    @error('current_password')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password Baru</label>
                    <input id="password" type="password" name="password" autocomplete="new-password"
                           class="w-full px-4 py-2 border-2 rounded-lg @error('password') border-red-500 @enderror" required>
                    @error('password')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"
                           class="w-full px-4 py-2 border-2 rounded-lg @error('password_confirmation') border-red-500 @enderror" required>
                    @error('password_confirmation')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm">
                    Simpan Password
                </button>
            </form>
        </div>
    </div>
</x-partials.layout.app>
