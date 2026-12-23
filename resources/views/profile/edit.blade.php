<x-partials.layout.app title="Profil & Ganti Password">
    @php
        $activeTab = request('tab') === 'password' ? 'password' : 'profile';
    @endphp

    <div class="card mx-auto my-4 w-full max-w-2xl rounded-2xl border border-slate-200 bg-base-100 shadow-md">
        <div class="card-body p-7 sm:p-10">
            <div class="mb-7 text-center">
                <img src="{{ asset('images/logo-bengkot.png') }}"
                     alt="Logo Poliklinik"
                     class="mx-auto mb-3 block h-[60px] w-[60px] rounded-2xl object-cover">
                <h1 class="mb-1.5 text-2xl font-extrabold text-[#1e2d6b]">Profil & Ganti Password</h1>
                <p class="text-sm text-slate-400">Kelola informasi dan keamanan akun Anda.</p>
            </div>

            <nav class="mb-6 grid grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1" aria-label="Pengaturan profil">
                <a href="{{ route('profile.edit', ['tab' => 'profile']) }}"
                   @class([
                       'flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                       'bg-white text-[#1e2d6b] shadow-sm' => $activeTab === 'profile',
                       'text-slate-500 hover:text-slate-800' => $activeTab !== 'profile',
                   ])
                   @if($activeTab === 'profile') aria-current="page" @endif>
                    <i class="fas fa-user"></i>
                    Profil
                </a>
                <a href="{{ route('profile.edit', ['tab' => 'password']) }}"
                   @class([
                       'flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold transition',
                       'bg-white text-[#1e2d6b] shadow-sm' => $activeTab === 'password',
                       'text-slate-500 hover:text-slate-800' => $activeTab !== 'password',
                   ])
                   @if($activeTab === 'password') aria-current="page" @endif>
                    <i class="fas fa-lock"></i>
                    Ganti Password
                </a>
            </nav>

            @if ($activeTab === 'profile')
            <section>
                <div class="mb-4 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#1e2d6b]/10 text-[#1e2d6b]">
                        <i class="fas fa-user"></i>
                    </span>
                    <div>
                        <h2 class="font-bold text-slate-800">Informasi Profil</h2>
                        <p class="text-xs text-slate-400">Perbarui data akun Anda.</p>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-control mb-4">
                        <label for="nama" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Nama Lengkap</span>
                        </label>
                        <label class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('nama') border-red-500 @enderror">
                            <i class="fas fa-user text-[0.82rem] text-slate-400"></i>
                            <input id="nama" type="text" name="nama" value="{{ old('nama', auth()->user()->nama) }}"
                                   autocomplete="name" placeholder="Masukkan nama lengkap..."
                                   class="grow bg-transparent text-sm text-slate-800">
                        </label>
                        @error('nama')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-control mb-4">
                        <label for="no_ktp" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">No. KTP <span class="font-normal text-slate-400">(opsional)</span></span>
                        </label>
                        <label class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('no_ktp') border-red-500 @enderror">
                            <i class="fas fa-id-card text-[0.82rem] text-slate-400"></i>
                            <input id="no_ktp" type="text" name="no_ktp"
                                   value="{{ old('no_ktp', auth()->user()->no_ktp) }}"
                                   inputmode="numeric" maxlength="16" autocomplete="off"
                                   placeholder="Masukkan No. KTP..."
                                   class="grow bg-transparent text-sm text-slate-800">
                        </label>
                        @error('no_ktp')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-control mb-4">
                        <label for="email" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Email</span>
                        </label>
                        <label class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('email') border-red-500 @enderror">
                            <i class="fas fa-envelope text-[0.82rem] text-slate-400"></i>
                            <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                   autocomplete="email" placeholder="Masukkan email..."
                                   class="grow bg-transparent text-sm text-slate-800">
                        </label>
                        @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-control mb-4">
                        <label for="no_hp" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Nomor HP <span class="font-normal text-slate-400">(opsional)</span></span>
                        </label>
                        <label class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('no_hp') border-red-500 @enderror">
                            <i class="fas fa-phone text-[0.82rem] text-slate-400"></i>
                            <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp', auth()->user()->no_hp) }}"
                                   autocomplete="tel" placeholder="Masukkan nomor HP..."
                                   class="grow bg-transparent text-sm text-slate-800">
                        </label>
                        @error('no_hp')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-control mb-5">
                        <label for="alamat" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Alamat <span class="font-normal text-slate-400">(opsional)</span></span>
                        </label>
                        <textarea id="alamat" name="alamat" rows="3" autocomplete="street-address"
                                  placeholder="Masukkan alamat..."
                                  class="textarea textarea-bordered w-full resize-y rounded-[10px] border-slate-200 bg-slate-50 text-sm text-slate-800 @error('alamat') border-red-500 @enderror">{{ old('alamat', auth()->user()->alamat) }}</textarea>
                        @error('alamat')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary-gradient">
                        <i class="fas fa-floppy-disk"></i>
                        Simpan Profil
                    </button>
                </form>
            </section>
            @else
            <section>
                <div class="mb-4 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#1e2d6b]/10 text-[#1e2d6b]">
                        <i class="fas fa-lock"></i>
                    </span>
                    <div>
                        <h2 class="font-bold text-slate-800">Ganti Password</h2>
                        <p class="text-xs text-slate-400">Password baru minimal 8 karakter.</p>
                    </div>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-control mb-4">
                        <label for="current_password" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Password Lama</span>
                        </label>
                        <div class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('current_password') border-red-500 @enderror">
                            <i class="fas fa-lock text-[0.82rem] text-slate-400"></i>
                            <input id="current_password" type="password" name="current_password"
                                   autocomplete="current-password" placeholder="Masukkan password lama..."
                                   class="grow bg-transparent text-sm text-slate-800">
                            <button type="button" aria-label="Tampilkan password lama"
                                    class="text-slate-400 transition hover:text-[#1e2d6b]"
                                    onclick="togglePassword('current_password', 'toggle_current_password')">
                                <i id="toggle_current_password" class="fas fa-eye text-[0.82rem]"></i>
                            </button>
                        </div>
                        @error('current_password')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-control mb-4">
                        <label for="password" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Password Baru</span>
                        </label>
                        <div class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('password') border-red-500 @enderror">
                            <i class="fas fa-lock text-[0.82rem] text-slate-400"></i>
                            <input id="password" type="password" name="password"
                                   autocomplete="new-password" placeholder="Minimal 8 karakter..."
                                   class="grow bg-transparent text-sm text-slate-800">
                            <button type="button" aria-label="Tampilkan password baru"
                                    class="text-slate-400 transition hover:text-[#1e2d6b]"
                                    onclick="togglePassword('password', 'toggle_new_password')">
                                <i id="toggle_new_password" class="fas fa-eye text-[0.82rem]"></i>
                            </button>
                        </div>
                        @error('password')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="form-control mb-5">
                        <label for="password_confirmation" class="label pb-1">
                            <span class="text-sm font-semibold text-slate-700">Konfirmasi Password Baru</span>
                        </label>
                        <div class="input input-bordered flex w-full items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 @error('password_confirmation') border-red-500 @enderror">
                            <i class="fas fa-lock text-[0.82rem] text-slate-400"></i>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                   autocomplete="new-password" placeholder="Ulangi password baru..."
                                   class="grow bg-transparent text-sm text-slate-800">
                            <button type="button" aria-label="Tampilkan konfirmasi password"
                                    class="text-slate-400 transition hover:text-[#1e2d6b]"
                                    onclick="togglePassword('password_confirmation', 'toggle_password_confirmation')">
                                <i id="toggle_password_confirmation" class="fas fa-eye text-[0.82rem]"></i>
                            </button>
                        </div>
                        @error('password_confirmation')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary-gradient">
                        <i class="fas fa-floppy-disk"></i>
                        Simpan Password
                    </button>
                </form>
            </section>
            @endif

            <a href="{{ route(auth()->user()->role . '.dashboard') }}"
               class="mt-6 block text-center text-sm font-medium text-slate-400 transition hover:text-[#1e2d6b]">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali ke dashboard
            </a>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword(inputId, iconId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(iconId);

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fa-eye', 'fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fa-eye-slash', 'fa-eye');
                }
            }
        </script>
    @endpush
</x-partials.layout.guest>
