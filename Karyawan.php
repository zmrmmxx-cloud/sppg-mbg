<div class="fade-in">

    <!-- Header Page -->
    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Data Karyawan & Jabatan</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola informasi staff dan tim pelaksana SPPG.</p>
        </div>
        <div class="flex space-x-3 w-full sm:w-auto">
            <button onclick="exportKaryawanExcel()" class="flex-1 sm:flex-none justify-center bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:shadow-md transition-all flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export XLSX
            </button>
            <button onclick="openModalKaryawan()" class="flex-1 sm:flex-none justify-center bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-sm hover:shadow-md transition-all flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Tambah Karyawan
            </button>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 focus-within:ring-2 ring-teal-500/20 transition-all flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" id="searchKaryawan" onkeyup="filterTable('table-karyawan', this.value)" class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500 focus:bg-white transition-all" placeholder="Cari nama karyawan atau jabatan...">
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto min-h-[400px] relative">
            <div id="loading-karyawan" class="absolute inset-0 bg-white/80 z-10 flex flex-col items-center justify-center">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-teal-600 mb-2"></div>
                <span class="text-sm font-medium text-gray-500">Memuat Data Karyawan...</span>
            </div>

            <table id="table-karyawan" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama & ID</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jabatan & Peran</th>
                        <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">No HP / Kontak</th>
                        <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Shift & Jam</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-karyawan" class="bg-white divide-y divide-gray-100">
                    <!-- Rows injected by JS -->
                </tbody>
            </table>
            
            <div id="empty-karyawan" class="hidden py-16 text-center text-gray-500">
                 <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                 <span class="block text-sm font-medium text-gray-900">Tidak ada karyawan ditemukan</span>
                 <span class="block text-sm mt-1">Gunakan kata kunci pencarian yang lain atau tambahkan karyawan baru.</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Karyawan -->
<div id="modal-karyawan" class="fixed inset-0 z-[60] hidden overflow-y-auto bg-black/[0.06] backdrop-blur-sm" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex min-h-full items-center justify-center p-4" onclick="if(event.target===this)closeModal('modal-karyawan')">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-2xl my-8">
            <div class="px-6 pt-6 pb-4 border-b border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xl font-bold text-gray-900" id="karyawan-modal-title">Biodata Karyawan</h3>
                    <button onclick="closeModal('modal-karyawan')" class="text-gray-400 hover:text-gray-600 rounded-lg p-1 hover:bg-gray-100 transition-colors">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                <form id="form-karyawan" onsubmit="saveKaryawan(event)" class="space-y-4">
                    <input type="hidden" id="karyawan-id" name="id">

                    <div>
                        <label for="karyawan-nama" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" id="karyawan-nama" name="nama" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500 text-sm bg-gray-50 focus:bg-white" placeholder="Contoh: Budi Santoso">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="karyawan-jabatan" class="block text-sm font-semibold text-gray-700 mb-1">Jabatan <span class="text-red-500">*</span></label>
                            <input type="text" id="karyawan-jabatan" name="jabatan" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-50 focus:bg-white" placeholder="Cth: Juru Masak">
                        </div>
                        <div>
                            <label for="karyawan-nohp" class="block text-sm font-semibold text-gray-700 mb-1">No. HP <span class="text-red-500">*</span></label>
                            <input type="text" id="karyawan-nohp" name="nohp" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-50 focus:bg-white" placeholder="0812xxxxxx">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="karyawan-shift" class="block text-sm font-semibold text-gray-700 mb-1">Shift Kerja</label>
                            <select id="karyawan-shift" name="shift" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-50 focus:bg-white">
                                <option value="Pagi">Pagi</option>
                                <option value="Siang">Siang</option>
                                <option value="Malam">Malam</option>
                            </select>
                        </div>
                        <div>
                            <label for="karyawan-jamkerja" class="block text-sm font-semibold text-gray-700 mb-1">Jam Kerja</label>
                            <input type="text" id="karyawan-jamkerja" name="jam_kerja" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-gray-50 focus:bg-white" placeholder="Contoh: 08:00 - 17:00 / Flexible 24 Jam">
                        </div>
                    </div>

                </form>
            </div>
            <div class="px-6 py-4 bg-gray-50 flex gap-3 rounded-b-2xl">
                <button type="button" onclick="closeModal('modal-karyawan')" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-100 transition-colors">Batal</button>
                <button type="submit" form="form-karyawan" id="btn-save-karyawan" class="flex-1 py-2.5 bg-teal-600 hover:bg-teal-700 text-white rounded-xl text-sm font-semibold shadow-sm transition-colors">Simpan Data</button>
            </div>
        </div>
    </div>
</div>

