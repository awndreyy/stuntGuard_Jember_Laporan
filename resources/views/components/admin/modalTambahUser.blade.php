<!-- Modal Tambah / Edit User Baru -->
<div id="userModal" class="fixed inset-0 bg-stone-900/40 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
    <!-- Menutup saat background diklik -->
    <div id="modalContainer" class="bg-white rounded-2xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden transition-all duration-200">

        <!-- Modal Header -->
        <div class="px-5 py-4 bg-stone-50/80 border-b border-stone-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-pink-100 text-pink-700 flex items-center justify-center">
                    <i id="modalUserIcon" data-lucide="{{ old('_method') === 'PUT' ? 'user-cog' : 'user-plus' }}" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 id="modalTitle" class="text-sm font-bold text-stone-900">
                        {{ old('_method') === 'PUT' ? 'Edit Data User' : 'Tambah User Baru' }}
                    </h3>
                    <p id="modalSubtitle" class="text-xs text-stone-500">
                        {{ old('_method') === 'PUT' ? 'Perbarui data akun pengguna yang sudah terdaftar' : 'Isi data akun pengguna untuk mendaftarkan akun baru' }}
                    </p>
                </div>
            </div>
            <!-- Tombol Tutup Modal -->
            <button type="button" onclick="closeUserModal()" class="w-7 h-7 rounded-lg text-stone-400 hover:text-stone-600 hover:bg-stone-200/50 flex items-center justify-center transition-colors cursor-pointer">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Modal Form Body -->
        <form id="userFormElement" action="{{ old('_method') === 'PUT' && old('user_id') ? route('users.update', old('user_id')) : route('users.store') }}" method="POST" class="p-5 space-y-3.5">
            @csrf
            <input type="hidden" name="_method" id="formMethodInput" value="{{ old('_method', 'POST') }}">
            <input type="hidden" name="user_id" id="userIdInput" value="{{ old('user_id') }}">

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap <span class="text-pink-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </span>
                    <input type="text" id="inputName" name="name" value="{{ old('name') }}" oninput="this.value = this.value.replace(/[^a-zA-Z\s'.]/g, '')" required placeholder="Masukkan nama lengkap" class="w-full pl-9 pr-3 py-2 text-xs bg-stone-50 border {{ $errors->has('name') ? 'border-red-400 ring-1 ring-red-400' : 'border-stone-200' }} rounded-lg text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-pink-700/20 focus:border-pink-700 focus:bg-white transition-all">
                </div>
                @error('name')
                    <p class="text-[11px] text-red-600 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- NIK -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-1 mb-1">
                    <label class="block text-xs font-semibold text-stone-700">
                        Nomor Induk Kependudukan (NIK) <span class="text-pink-500">*</span>
                    </label>
                    <span id="nikCounterModal" class="text-[11px] font-medium text-stone-400">0/16 Digit</span>
                </div>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        id="inputNik" 
                        name="nik" 
                        value="{{ old('nik') }}"
                        maxlength="16" 
                        inputmode="numeric"
                        pattern="[0-9]{16}"
                        required 
                        placeholder="3509xxxxxxxxxxxx (16 Digit)" 
                        class="w-full pl-9 pr-3 py-2 text-xs bg-stone-50 border {{ $errors->has('nik') ? 'border-red-400 ring-1 ring-red-400' : 'border-stone-200' }} rounded-lg text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-pink-700/20 focus:border-pink-700 focus:bg-white transition-all tracking-wide"
                    >
                </div>
                @error('nik')
                    <p class="text-[11px] text-red-600 mt-1 flex items-center gap-1 font-semibold">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                        <span>{{ $message }}</span>
                    </p>
                @else
                    <p id="nikHelpModal" class="text-sm text-stone-600 mt-1">Harus berupa 16 digit angka sesuai KTP</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Email <span class="text-pink-500">*</span></label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-stone-400">
                        <i data-lucide="mail" class="w-4 h-4"></i>
                    </span>
                    <input type="email" id="inputEmail" name="email" value="{{ old('email') }}" required placeholder="contoh@email.com" class="w-full pl-9 pr-3 py-2 text-xs bg-stone-50 border {{ $errors->has('email') ? 'border-red-400 ring-1 ring-red-400' : 'border-stone-200' }} rounded-lg text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-pink-700/20 focus:border-pink-700 focus:bg-white transition-all">
                </div>
                @error('email')
                    <p class="text-[10px] text-red-600 mt-1 flex items-center gap-1 font-semibold">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i>
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <!-- Grid 2 Kolom: Peran & Password -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Peran / Role <span class="text-pink-500">*</span></label>
                    <select id="selectRole" name="role" required class="w-full px-3 py-2 text-xs bg-stone-50 border {{ $errors->has('role') ? 'border-red-400 ring-1 ring-red-400' : 'border-stone-200' }} rounded-lg text-stone-800 focus:outline-none focus:ring-2 focus:ring-pink-700/20 focus:border-pink-700 focus:bg-white transition-all">
                        <option value="" disabled selected>Pilih Peran</option>
                        <option value="Orang Tua" {{ old('role') === 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                        <option value="Admin" {{ old('role') === 'Admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                    @error('role')
                        <p class="text-[10px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Password <span id="passwordRequiredStar" class="text-pink-500 {{ old('_method') === 'PUT' ? 'hidden' : '' }}">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-stone-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="inputPassword" name="password" {{ old('_method') === 'PUT' ? '' : 'required' }} placeholder="minimal 6 karakter" class="w-full pl-9 pr-3 py-2 text-xs bg-stone-50 border {{ $errors->has('password') ? 'border-red-400 ring-1 ring-red-400' : 'border-stone-200' }} rounded-lg text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-pink-700/20 focus:border-pink-700 focus:bg-white transition-all">
                    </div>
                    @error('password')
                        <p class="text-[10px] text-red-600 mt-1">{{ $message }}</p>
                    @else
                        <p id="passwordHint" class="text-[10px] text-stone-400 mt-1 {{ old('_method') === 'PUT' ? '' : 'hidden' }}">Kosongkan jika tidak ingin mengganti password.</p>
                    @enderror
                </div>
            </div>

            <!-- Modal Footer Actions -->
            <div class="pt-3 border-t border-stone-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeUserModal()" class="px-3.5 py-2 text-xs font-semibold text-stone-600 hover:text-stone-800 hover:bg-stone-100 rounded-lg transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-brand hover:bg-brand/80 text-white text-xs font-semibold rounded-lg transition-colors shadow-xs cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span id="submitBtnText">{{ old('_method') === 'PUT' ? 'Update User' : 'Simpan User' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Live validation & counter untuk NIK pada Modal
    function updateModalNikCounter() {
        const nikInput = document.getElementById('inputNik');
        const nikCounter = document.getElementById('nikCounterModal');
        const nikHelp = document.getElementById('nikHelpModal');

        if (!nikInput || !nikCounter) return;

        // Filter hanya angka
        nikInput.value = nikInput.value.replace(/[^0-9]/g, '');
        const length = nikInput.value.length;

        nikCounter.textContent = `${length}/16 Digit`;

        if (length === 16) {
            nikCounter.className = 'text-[10px] font-semibold text-emerald-700';
            if (nikHelp) {
                nikHelp.textContent = '✓ Format NIK valid (16 digit)';
                nikHelp.className = 'text-[10px] text-emerald-700 mt-1';
            }
        } else if (length > 0) {
            nikCounter.className = 'text-[10px] font-medium text-amber-600';
            if (nikHelp) {
                nikHelp.textContent = `Kurang ${16 - length} digit lagi`;
                nikHelp.className = 'text-[10px] text-amber-600 mt-1';
            }
        } else {
            nikCounter.className = 'text-[10px] font-medium text-stone-400';
            if (nikHelp) {
                nikHelp.textContent = 'Harus berupa 16 digit angka sesuai KTP';
                nikHelp.className = 'text-[10px] text-stone-400 mt-1';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        const nikInput = document.getElementById('inputNik');
        if (nikInput) {
            nikInput.addEventListener('input', updateModalNikCounter);
            if (nikInput.value.length > 0) {
                updateModalNikCounter();
            }
        }

        const userForm = document.getElementById('userFormElement');
        if (userForm && nikInput) {
            userForm.addEventListener('submit', function(e) {
                if (nikInput.value.length !== 16) {
                    e.preventDefault();
                    alert('NIK harus berjumlah tepat 16 digit angka!');
                    nikInput.focus();
                    return false;
                }
            });
        }

        @php
            $isUserError = $errors->has('name') || $errors->has('email') || $errors->has('role') || $errors->has('password') || ($errors->has('nik') && !old('nama_balita'));
        @endphp

        @if ($isUserError)
            // Otomatis buka modal kembali jika ada kesalahan input dari server
            openUserModal();
        @endif
    });
</script>
