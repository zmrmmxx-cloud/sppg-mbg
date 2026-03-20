<div class="fade-in">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-black text-gray-900 tracking-tight">Manajemen User</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola akun pengguna yang dapat login ke sistem</p>
        </div>
        <button onclick="openModalUser()" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-sm hover:shadow-md transition-all duration-200 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah User Baru
        </button>
    </div>

    <!-- Akses Dibatasi Warning (tampil saat PIN dibatalkan) -->
    <div id="users-locked-warning" class="hidden flex flex-col items-center justify-center py-24 text-center">
        <div class="w-20 h-20 rounded-3xl bg-amber-50 border-2 border-amber-200 flex items-center justify-center mb-5 shadow-inner">
            <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h3 class="text-xl font-black text-slate-800 mb-2">Akses Dibatasi</h3>
        <p class="text-sm text-slate-500 mb-6 max-w-xs leading-relaxed">Anda perlu memasukkan PIN untuk mengakses Manajemen Pengguna. Hubungi Admin jika lupa PIN.</p>
        <button onclick="showPinOverlay()" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-xl shadow-sm transition-all text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            Masukkan PIN
        </button>
    </div>

    <!-- Content (tersembunyi sampai PIN benar) -->
    <div id="users-content-area" class="hidden">

    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-4 mb-6 flex items-start gap-3">
        <svg class="w-5 h-5 text-blue-500 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        <p class="text-sm text-blue-700">User yang ditambahkan di sini dapat login ke sistem SPPG Mutih Kulon menggunakan username dan password yang ditetapkan.</p>
    </div>

    <!-- Loading -->
    <div id="loading-users" class="hidden" style="justify-content:center; padding: 48px 0; display:none;">
        <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-blue-600"></div>
    </div>

    <!-- Table -->
    <div id="table-users" class="hidden laporan-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 premium-table">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Informasi Pengguna</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">Hak Akses</th>
                        <th class="px-6 py-4 text-left text-[10px] font-bold text-slate-400 uppercase tracking-widest">ID Sistem</th>
                        <th class="px-6 py-4 text-right text-[10px] font-bold text-slate-400 uppercase tracking-widest">Opsi Kelola</th>
                    </tr>
                </thead>
                <tbody id="tbody-users" class="divide-y divide-slate-50 bg-white"></tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div id="empty-users" class="hidden text-center py-16">
        <div class="mx-auto w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
            <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h3 class="text-lg font-bold text-gray-700 mb-1">Belum ada user</h3>
        <p class="text-sm text-gray-400">Tambahkan user baru agar dapat login ke sistem.</p>
    </div>

    <!-- Modal Tambah/Edit User -->
    <div id="modal-user" class="hidden fixed inset-0 z-[60] overflow-y-auto bg-black/[0.06] backdrop-blur-sm" aria-labelledby="modal-user-title" role="dialog" aria-modal="true">
        <div class="flex min-h-full items-center justify-center p-4" onclick="if(event.target===this)closeModal('modal-user')">
            <div class="w-full max-w-md bg-white rounded-2xl shadow-2xl p-8 my-8 text-left">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900" id="modal-user-title">Tambah User Baru</h3>
                    <button onclick="closeModal('modal-user')" class="text-gray-400 hover:text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg p-1.5 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form id="form-user" onsubmit="saveUser(event)" novalidate>
                    <input type="hidden" id="user-id">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Username <span class="text-red-500">*</span></label>
                            <input type="text" id="user-username" name="username" required autocomplete="off" placeholder="Masukkan username unik..."
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Password <span class="text-red-500">*</span>
                                <span id="user-pw-hint" class="text-gray-400 font-normal text-xs ml-1">(kosongkan jika tidak ingin mengubah)</span>
                            </label>
                            <input type="password" id="user-password" name="password" autocomplete="new-password" placeholder="Masukkan password..."
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Role</label>
                            <select id="user-role" name="role" class="w-full px-4 py-2.5 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white">
                                <option value="Admin">Admin</option>
                                <option value="Viewer">Viewer</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-7 flex gap-3">
                        <button type="button" onclick="closeModal('modal-user')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">Batal</button>
                        <button type="submit" id="btn-save-user" class="flex-1 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-sm transition-colors">Simpan User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div><!-- end users-content-area -->
</div><!-- end fade-in -->

