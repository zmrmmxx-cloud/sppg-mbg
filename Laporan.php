<div class="fade-in">
    <!-- Header Page -->
    <div class="mb-6 flex flex-col justify-between items-start gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 tracking-tight dark:text-gray-100">Buku Laporan Cetak</h2>
            <p class="text-sm text-gray-500 mt-1 dark:text-gray-400">Pilih rentang tanggal dan filter untuk menghasilkan laporan fisik Distribusi Makanan Bergizi.</p>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 max-w-4xl mx-auto">
        <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 border-b pb-4 dark:border-gray-700">Generator Laporan PDF / Cetak</h3>
        <div class="fade-in-right">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Cetak Dokumentasi Laporan</h2>
        <p class="text-sm font-medium text-gray-500 mt-1">Generate laporan penyaluran harian dengan format resmi Badan Gizi Nasional.</p>
    </div>

    <div class="laporan-card p-8">
        <form id="form-laporan" onsubmit="generateLaporan(event)" class="space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Data Penyaluran -->
                <div class="laporan-section-blue shadow-sm p-6 rounded-xl border transition-all">
                    <label class="laporan-label-blue font-bold text-xs uppercase flex items-center mb-4 pb-2">
                        <div class="bg-blue-100 p-1.5 rounded-md mr-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        Informasi Penyaluran
                    </label>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Pilih Tanggal</label>
                            <input type="date" id="lap-tanggal" required class="w-full px-4 py-2 border border-blue-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Institusi / Sekolah</label>
                            <select id="lap-sekolah" required class="w-full px-4 py-2 border border-blue-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 transition-all outline-none">
                                <option value="">-- Pilih Sekolah --</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Menu Makanan</label>
                            <select id="lap-menu" required class="w-full px-4 py-2 border border-blue-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 transition-all outline-none">
                                <option value="">-- Pilih Menu --</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jumlah Porsi Riil</label>
                            <input type="number" id="lap-porsi" placeholder="Contoh: 150" class="w-full px-4 py-2 border border-blue-200 rounded-lg text-sm font-bold text-blue-900 bg-white focus:ring-2 focus:ring-blue-500 transition-all outline-none">
                        </div>
                    </div>
                </div>

                <!-- Signatures -->
                <div class="laporan-section-emerald shadow-sm p-6 rounded-xl border transition-all">
                    <label class="laporan-label-emerald font-bold text-xs uppercase flex items-center mb-4 pb-2">
                        <div class="bg-emerald-100 p-1.5 rounded-md mr-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                        </div>
                        Otorisasi & Pengesahan
                    </label>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-emerald-700 uppercase mb-1">Nama Ahli Gizi</label>
                            <input type="text" id="lap-gizi" placeholder="Nama Lengkap" class="w-full px-4 py-2 border border-emerald-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-emerald-500 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-emerald-700 uppercase mb-1">Kepala SPPG / Koordinator</label>
                            <input type="text" id="lap-sppg" placeholder="Nama Lengkap" class="w-full px-4 py-2 border border-emerald-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-emerald-500 transition-all outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-emerald-700 uppercase mb-1">Nama Penerima (di Sekolah)</label>
                            <input type="text" id="lap-penerima" placeholder="Nama Lengkap / Jabatan" class="w-full px-4 py-2 border border-emerald-200 rounded-lg text-sm bg-white focus:ring-2 focus:ring-emerald-500 transition-all outline-none">
                        </div>
                    </div>
                    
                    <div class="mt-8 pt-4 border-t border-emerald-200/50">
                        <p class="text-[11px] text-emerald-600 italic leading-relaxed font-medium">Pastikan data di atas valid karena akan dicetak pada Lembar Distribusi BGN.</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-6">
                <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-10 rounded-2xl shadow-lg shadow-indigo-100 transition-all hover:-translate-y-1 flex items-center justify-center group">
                    <svg class="w-5 h-5 mr-3 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Pratinjau & Cetak Laporan Resmi
                </button>
            </div>
        </form>
    </div>
</div>
    </div>
</div>
