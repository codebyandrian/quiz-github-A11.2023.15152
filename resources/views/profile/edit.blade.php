<x-layouts.app title="Profile Pengguna">

    <div class="max-w-3xl mx-auto flex flex-col gap-6">

        {{-- Header --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-800">
                Profile Pengguna
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Informasi akun dan pengaturan keamanan password Anda.
            </p>
        </div>

        {{-- Card Informasi Akun --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">Informasi Akun</h3>
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-indigo-100 text-indigo-700">
                        {{ $user->role }}
                    </span>
                </div>
                <div class="px-6 py-5 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-slate-500 block text-xs uppercase tracking-wider">Nama Lengkap</span>
                        <span class="font-semibold text-slate-800 text-base">{{ $user->nama }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block text-xs uppercase tracking-wider">Email</span>
                        <span class="font-semibold text-slate-800 text-base">{{ $user->email }}</span>
                    </div>
                    @if($user->no_rm)
                    <div>
                        <span class="text-slate-500 block text-xs uppercase tracking-wider">Nomor Rekam Medis</span>
                        <span class="font-semibold text-slate-800">{{ $user->no_rm }}</span>
                    </div>
                    @endif
                    @if($user->no_hp)
                    <div>
                        <span class="text-slate-500 block text-xs uppercase tracking-wider">No. HP</span>
                        <span class="font-semibold text-slate-800">{{ $user->no_hp }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Card Form Ganti Password --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Ganti Password</h3>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST" class="px-6 py-6 space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Password Lama
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" id="current_password"
                                placeholder="Masukkan password lama Anda"
                                class="w-full rounded-xl border {{ $errors->has('current_password') ? 'border-red-500 focus:ring-red-500' : 'border-slate-300 focus:ring-blue-500' }} pl-4 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2">
                            <button type="button" onclick="togglePassword('current_password', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan/Sembunyikan Password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center gap-1">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Password Baru
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password"
                                placeholder="Minimal 6 karakter"
                                class="w-full rounded-xl border {{ $errors->has('password') ? 'border-red-500 focus:ring-red-500' : 'border-slate-300 focus:ring-blue-500' }} pl-4 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2">
                            <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan/Sembunyikan Password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center gap-1">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Ulangi password baru Anda"
                                class="w-full rounded-xl border {{ $errors->has('password_confirmation') ? 'border-red-500 focus:ring-red-500' : 'border-slate-300 focus:ring-blue-500' }} pl-4 pr-11 py-2.5 text-sm focus:outline-none focus:ring-2">
                            <button type="button" onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                                title="Tampilkan/Sembunyikan Password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="mt-1.5 text-xs font-medium text-red-600 flex items-center gap-1">
                                <i class="fas fa-circle-exclamation"></i>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition shadow-sm">
                            <i class="fas fa-key text-xs"></i>
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</x-layouts.app>