<div class="fade-in">
    <!-- Header Page -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Sistem Gaji Relawan</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola dan cetak slip gaji relawan SPPG Mutih Kulon.</p>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4 items-center justify-between">
        <div class="relative w-full md:w-80">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" id="searchPenggajian" onkeyup="filterPenggajian()" class="block w-full pl-10 pr-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition-all" placeholder="Cari nama relawan atau jabatan...">
        </div>
        
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4 w-full md:w-auto">
            <select id="filterPeriodePenggajian" onchange="filterPenggajian()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="Mingguan">Mingguan</option>
                <option value="Bulanan">Bulanan</option>
            </select>
            <!-- Optional default reset button here -->
            <button onclick="resetGajiData()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold rounded-lg transition-colors border border-gray-200">Reset Kalkulasi</button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden mb-6">
        <div class="overflow-x-auto min-h-[400px] relative">
            <div id="loading-penggajian" class="absolute inset-0 bg-white/80 z-10 flex flex-col items-center justify-center">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-emerald-600 mb-2"></div>
                <span class="text-sm font-medium text-gray-500">Memuat Data Karyawan/Relawan...</span>
            </div>

            <table id="table-penggajian" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Relawan</th>
                        <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jabatan</th>
                        <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Gaji/Hari (Rp)</th>
                        <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Hari Kerja</th>
                        <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Total Gaji (Rp)</th>
                        <th scope="col" class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-penggajian" class="bg-white divide-y divide-gray-100">
                    <!-- Rows injected by JS -->
                </tbody>
            </table>
            
            <div id="empty-penggajian" class="hidden py-16 text-center text-gray-500">
                 <svg class="mx-auto h-12 w-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                 <span class="block text-sm font-medium text-gray-900">Tidak ada relawan ditemukan</span>
                 <span class="block text-sm mt-1">Gunakan kata kunci pencarian yang lain.</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Print Slip (Hidden inside container initially) -->
<div id="modal-print-slip" class="fixed inset-0 z-[70] hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden flex flex-col max-h-[90vh]">
        
        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
            <h3 class="text-sm font-bold text-gray-800">Preview Slip Gaji</h3>
            <button onclick="document.getElementById('modal-print-slip').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 rounded-lg p-1 hover:bg-white transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Print Preview Container -->
        <div id="slip-preview-container" class="p-6 bg-gray-200 flex-1 overflow-y-auto w-full text-black font-sans text-[11px] leading-tight">
            
            <div class="bg-white border border-gray-300 shadow-sm p-5 mx-auto w-full max-w-[320px] relative" id="slip-print-area">
                <div class="text-center border-b-2 border-black pb-2 mb-3">
                    <h4 class="text-[14px] font-bold m-0 tracking-wide">SPPG MUTIH KULON</h4>
                    <p class="text-[10px] m-0 text-gray-800 font-semibold mt-1 uppercase">Slip Gaji Relawan</p>
                    <p class="text-[9px] m-0 text-gray-500 mt-0.5" id="slip-date">Tanggal: -</p>
                </div>
                
                <div class="flex justify-between mb-1.5 text-[11px]">
                    <span class="font-medium text-gray-700">Nama:</span>
                    <span class="font-bold text-gray-900 uppercase" id="slip-nama">-</span>
                </div>
                <div class="flex justify-between mb-1.5 text-[11px]">
                    <span class="font-medium text-gray-700">Jabatan:</span>
                    <span class="font-bold text-gray-900" id="slip-jabatan">-</span>
                </div>
                <div class="flex justify-between mb-1.5 text-[11px]">
                    <span class="font-medium text-gray-700">Periode:</span>
                    <span class="font-bold text-gray-900 capitalize" id="slip-periode">-</span>
                </div>
                
                <div class="border-t border-dashed border-gray-400 my-2"></div>
                
                <div class="flex justify-between mb-1.5 text-[11px]">
                    <span class="font-medium text-gray-700">Gaji / Hari:</span>
                    <span class="font-bold text-gray-900" id="slip-rate">Rp 0</span>
                </div>
                <div class="flex justify-between mb-1.5 text-[11px]">
                    <span class="font-medium text-gray-700">Kehadiran:</span>
                    <span class="font-bold text-gray-900"><span id="slip-hari">0</span> Hari</span>
                </div>
                
                <div class="border-t border-dashed border-gray-400 my-2"></div>
                
                <div class="flex justify-between bg-gray-100 p-1.5 text-[13px] mt-2 border border-gray-200">
                    <span class="font-black text-gray-800">TOTAL DITERIMA:</span>
                    <span class="font-black text-gray-900" id="slip-total">Rp 0</span>
                </div>
                
                <div class="flex justify-between mt-6 text-[10px] text-center text-gray-800">
                    <div class="w-[45%]">
                        <p class="mb-8">Penerima,</p>
                        <div class="border-b border-gray-900"></div>
                    </div>
                    <div class="w-[45%]">
                        <p class="mb-8">Keuangan,</p>
                        <div class="border-b border-gray-900"></div>
                    </div>
                </div>
                
                <div class="text-center text-[9px] mt-4 italic text-gray-500">
                    Terima kasih atas dedikasi dan kontribusi Anda.
                </div>
            </div>
        </div>
        
        <!-- Modal Actions -->
        <div class="p-4 bg-white border-t border-gray-100 flex gap-3 rounded-b-2xl">
            <button onclick="document.getElementById('modal-print-slip').classList.add('hidden')" class="flex-1 py-2.5 text-sm font-semibold text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">Batal</button>
            <button onclick="printSlipDirectly()" class="flex-1 py-2.5 text-sm font-semibold text-white bg-emerald-600 rounded-xl hover:bg-emerald-700 shadow-sm flex items-center justify-center transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Slip
            </button>
        </div>
    </div>
</div>
