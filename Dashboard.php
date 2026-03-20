<div class="fade-in">
    
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-800 rounded-2xl shadow-lg px-6 py-4 mb-6 text-white relative overflow-hidden">
        <!-- Abstract Decoration -->
        <div class="absolute top-0 right-0 w-48 h-48 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/3 blur-2xl"></div>
        <div class="absolute bottom-0 left-10 w-32 h-32 bg-indigo-400 opacity-20 rounded-full translate-y-1/2 blur-xl"></div>
        
        <div class="relative z-10 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight leading-tight">SPPG <span class="text-blue-200">MUTIH KULON</span></h2>
                <p class="text-blue-200 text-xs sm:text-sm font-medium mt-0.5">Badan Gizi Nasional — Sistem distribusi makan bergizi gratis real-time</p>
            </div>
            
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-xl px-4 py-2 flex items-center gap-2 shadow hover:bg-white/20 transition duration-300 flex-shrink-0">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path></svg>
                <span class="text-white font-bold text-xs uppercase tracking-widest">Sistem Aktif</span>
            </div>
        </div>
    </div>

    
    <!-- BGN News Slider - Full Card Design -->
    <div class="mb-8">
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-sm animate-pulse">
                    <span class="w-1.5 h-1.5 bg-white rounded-full inline-block"></span>
                    LIVE
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2.5 2.5 0 00-2.5-2.5H14"></path></svg>
                        Berita & Artikel BGN Terbaru
                    </h3>
                    <p class="text-xs text-gray-500">Sumber: Badan Gizi Nasional — bgn.go.id</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span id="bgn-slide-counter" class="text-xs font-semibold text-gray-500 bg-gray-100 px-3 py-1 rounded-full hidden">1 / 13</span>
                <button id="bgn-prev-btn" onclick="bgnSliderPrev()" class="hidden w-8 h-8 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <button id="bgn-next-btn" onclick="bgnSliderNext()" class="hidden w-8 h-8 bg-white border border-gray-200 rounded-full flex items-center justify-center text-gray-600 hover:bg-blue-50 hover:border-blue-300 hover:text-blue-600 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>

        <!-- Slider Card Container -->
        <div class="relative overflow-hidden rounded-3xl shadow-lg bg-gray-50 border border-gray-100 h-[450px] lg:h-[500px]">
            <div id="bgn-news-container" class="relative w-full h-full">
                <!-- Loading State -->
                <div id="bgn-news-loading" class="absolute inset-0 flex flex-col items-center justify-center gap-3 bg-gradient-to-br from-blue-50 to-indigo-50">
                    <div class="flex gap-2">
                        <div class="w-2.5 h-2.5 bg-blue-400 rounded-full animate-bounce" style="animation-delay:0ms"></div>
                        <div class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-bounce" style="animation-delay:150ms"></div>
                        <div class="w-2.5 h-2.5 bg-blue-600 rounded-full animate-bounce" style="animation-delay:300ms"></div>
                    </div>
                    <p class="text-sm text-blue-600 font-medium">Memuat artikel BGN...</p>
                </div>
            </div>

            <!-- Dots Navigation -->
            <div id="bgn-dots-container" class="hidden absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-1.5 z-20">
            </div>
        </div>

        <!-- Progress Bar -->
        <div id="bgn-progress-wrap" class="hidden mt-2">
            <div class="w-full bg-gray-100 rounded-full h-1 overflow-hidden">
                <div id="bgn-progress-bar" class="h-1 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full" style="width:0%"></div>
            </div>
            <p class="text-[10px] text-gray-400 mt-1 text-right">Slide berikutnya dalam 15 detik</p>
        </div>
    </div>
    
    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Stat Total Sekolah -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-500 text-xs uppercase tracking-widest mb-1">Total Sekolah</h3>
                    <p class="text-4xl font-black text-gray-800" id="stat-sekolah">0</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg shadow-blue-500/30 text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5"><div class="bg-blue-500 h-1.5 rounded-full" style="width: 70%"></div></div>
        </div>

        <!-- Stat Penerima Manfaat -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-500 text-xs uppercase tracking-widest mb-1">Siswa Penerima</h3>
                    <p class="text-4xl font-black text-gray-800" id="stat-siswa">0</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-green-400 to-green-600 rounded-xl shadow-lg shadow-green-500/30 text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5"><div class="bg-green-500 h-1.5 rounded-full" style="width: 85%"></div></div>
        </div>

        <!-- Stat Total Menu -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-500 text-xs uppercase tracking-widest mb-1">Total Menu</h3>
                    <p class="text-4xl font-black text-gray-800" id="stat-menu">0</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-orange-400 to-orange-600 rounded-xl shadow-lg shadow-orange-500/30 text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5"><div class="bg-orange-500 h-1.5 rounded-full" style="width: 50%"></div></div>
        </div>

        <!-- Stat Distribusi Hari Ini -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-500 text-xs uppercase tracking-widest mb-1">Distribusi Hari Ini</h3>
                    <p class="text-4xl font-black text-gray-800" id="stat-distribusi">0</p>
                </div>
                <div class="p-3 bg-gradient-to-br from-purple-500 to-indigo-600 rounded-xl shadow-lg shadow-purple-500/30 text-white">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
            <div class="w-full bg-gray-100 rounded-full h-1.5"><div class="bg-purple-500 h-1.5 rounded-full" style="width: 30%"></div></div>
        </div>
        
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        
        <!-- Bar Chart Container -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Penerima Manfaat per Sekolah</h3>
                    <p class="text-sm text-gray-500">Distribusi jumlah siswa penerima</p>
                </div>
                <button class="p-2 bg-gray-50 text-gray-500 rounded-lg hover:bg-gray-100 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg></button>
            </div>
            <div class="flex-1 relative min-h-[300px] w-full items-center justify-center flex">
                 <canvas id="barChart"></canvas>
            </div>
        </div>

        <!-- Donut Chart Container -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-sm flex flex-col">
            <div class="mb-4">
                <h3 class="text-lg font-bold text-gray-800">Distribusi Menu Makanan</h3>
                <p class="text-sm text-gray-500">Menu paling sering didistribusikan</p>
            </div>
            <div class="flex-1 relative min-h-[300px] w-full items-center justify-center flex">
                 <canvas id="donutChart"></canvas>
            </div>
        </div>

    </div>
</div>


