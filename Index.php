<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPPG Mutih Kulon</title>
    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <?php include 'Style.php'; ?>
</head>
<body class="bg-light">

    <!-- Global Loading Overlay -->
    <div id="loading" class="fixed inset-0 z-[9999] bg-white flex flex-col items-center justify-center transition-opacity duration-300">
        <div class="relative w-24 h-24 mb-4">
            <div class="absolute inset-0 border-4 border-blue-100 rounded-full"></div>
            <div class="absolute inset-0 border-4 border-blue-600 rounded-full border-t-transparent animate-spin"></div>
            <img src="https://i.ibb.co.com/8gDNvQZV/download-removebg-preview.png" class="absolute inset-4 w-16 h-16 object-contain" alt="Logo">
        </div>
        <h2 class="text-xl font-bold text-gray-800 tracking-tight">SPPG MUTIH KULON</h2>
        <p class="text-sm text-gray-500 mt-2 font-medium">Menyiapkan sistem gizi nasional...</p>
    </div>

    <!-- Login Overlay -->
    <div id="login-section" class="hidden fixed inset-0 z-[100] overflow-y-auto">
        <?php include 'Login.php'; ?>
    </div>

    <!-- Main App Wrap (Hidden until Login) -->
    <div id="main-section" class="hidden min-h-screen">
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <div class="flex-1 flex overflow-y-auto">
            <!-- Sidebar -->
            <?php include 'Sidebar.php'; ?>

            <!-- Content Area -->
            <main class="content-area flex-grow-1 flex flex-col relative">
                <!-- Global Floating Header (Clock & Date) -->
                <header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-gray-100 px-6 py-3 flex justify-between items-center shadow-sm">
                    <div class="flex flex-col">
                        <span id="global-day" class="text-xs font-bold text-indigo-600 uppercase tracking-widest leading-none mb-1">Memuat Hari...</span>
                        <span id="global-date" class="text-sm font-semibold text-gray-800 leading-none">Memuat Tanggal...</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="flex flex-col items-end">
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mb-0.5">Waktu Server (Live)</span>
                            <span id="global-clock" class="text-2xl font-black text-gray-900 tabular-nums tracking-tighter leading-none">00:00:00</span>
                        </div>
                        <button id="dark-mode-toggle" onclick="toggleDarkMode()" title="Toggle Dark/Light Mode"
                            class="w-10 h-10 ml-2 rounded-xl flex items-center justify-center bg-gray-100 hover:bg-gray-200 dark-mode-btn transition-all duration-300 shadow-sm border border-gray-200">
                            <!-- Sun Icon (light mode) -->
                            <svg id="icon-sun" class="w-5 h-5 text-amber-500 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                            </svg>
                            <!-- Moon Icon (dark mode) -->
                            <svg id="icon-moon" class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </button>
                    </div>
                </header>

                <div id="page-content-wrapper" class="container-fluid py-6">
                    <div id="page-dashboard" class="page-content hidden"><?php include 'Dashboard.php'; ?></div>
                    <div id="page-sekolah" class="page-content hidden"><?php include 'Sekolah.php'; ?></div>
                    <div id="page-menu" class="page-content hidden"><?php include 'Menu.php'; ?></div>
                    <div id="page-bahan" class="page-content hidden"><?php include 'Bahan.php'; ?></div>
                    <div id="page-distribusi" class="page-content hidden"><?php include 'Distribusi.php'; ?></div>
                    <div id="page-karyawan" class="page-content hidden"><?php include 'Karyawan.php'; ?></div>
                    <div id="page-penggajian" class="page-content hidden"><?php include 'Penggajian.php'; ?></div>
                    <div id="page-laporan" class="page-content hidden"><?php include 'Laporan.php'; ?></div>
                    <div id="page-users" class="page-content hidden"><?php include 'Users.php'; ?></div>
                </div>
            </main>
            </div>
        </div>
    </div>

    <!-- PIN Lock Overlay (Global Level to prevent transform issues) -->
    <div id="users-pin-overlay" class="hidden fixed inset-0 z-[70] bg-slate-700/50 backdrop-blur-sm overflow-y-auto transition-all duration-300">
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="bg-white rounded-[2.5rem] shadow-2xl p-6 sm:p-10 w-full max-w-sm relative overflow-hidden border border-white/20 text-center my-8 inline-block align-middle">
                <!-- Close button -->
                <button onclick="closePinOverlay()" class="absolute top-4 right-4 w-9 h-9 flex items-center justify-center rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-all z-10" title="Batalkan Akses">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
                <!-- Glass effect accent -->
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-blue-500/10 rounded-full blur-3xl"></div>

                <!-- Lock Icon -->
                <div class="mx-auto mb-6 w-20 h-20 rounded-3xl flex items-center justify-center bg-gradient-to-br from-indigo-50 to-blue-50 border border-indigo-100 shadow-inner">
                    <svg class="w-10 h-10 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <h2 class="text-2xl font-black text-slate-900 mb-2 tracking-tight">Akses Terbatas</h2>
                <p class="text-sm text-slate-500 mb-8 leading-relaxed">Masukkan PIN rahasia untuk mengakses<br><span class="font-bold text-indigo-600">Manajemen Pengguna</span></p>

                <!-- PIN dots preview -->
                <div id="pin-dots" class="flex justify-center gap-4 mb-8">
                    <span class="w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300" id="dot-0"></span>
                    <span class="w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300" id="dot-1"></span>
                    <span class="w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300" id="dot-2"></span>
                    <span class="w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300" id="dot-3"></span>
                    <span class="w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300" id="dot-4"></span>
                    <span class="w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300" id="dot-5"></span>
                </div>

                <!-- Hidden input -->
                <input type="password" id="pin-input" maxlength="6" inputmode="numeric" pattern="[0-9]*"
                       oninput="onPinInput(this)" class="sr-only">

                <!-- Numpad -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <button onclick="pinKey('1')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">1</button>
                    <button onclick="pinKey('2')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">2</button>
                    <button onclick="pinKey('3')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">3</button>
                    <button onclick="pinKey('4')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">4</button>
                    <button onclick="pinKey('5')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">5</button>
                    <button onclick="pinKey('6')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">6</button>
                    <button onclick="pinKey('7')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">7</button>
                    <button onclick="pinKey('8')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">8</button>
                    <button onclick="pinKey('9')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">9</button>
                    <button onclick="pinBackspace()" class="pin-key-btn h-14 rounded-2xl flex items-center justify-center bg-red-50 border border-red-100 text-red-500 hover:bg-red-500 hover:text-white transition-all active:scale-95">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2M3 12l6.414 6.414a2 2 0 001.414.586H19a2 2 0 002-2V7a2 2 0 00-2-2h-8.172a2 2 0 00-1.414.586L3 12z"/></svg>
                    </button>
                    <button onclick="pinKey('0')" class="pin-key-btn h-14 rounded-2xl text-xl font-bold bg-slate-50 border border-slate-100 hover:bg-white hover:border-indigo-400 hover:text-indigo-600 transition-all active:scale-95">0</button>
                    <button onclick="submitPin()" class="pin-key-btn h-14 rounded-2xl flex items-center justify-center text-white border-0 transition-all active:scale-95 shadow-lg shadow-indigo-500/20" style="background:linear-gradient(135deg,#6366f1,#4f46e5);">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </button>
                </div>

                <!-- Error message -->
                <p id="pin-error" class="text-sm text-red-500 font-bold hidden animate-shake">PIN Salah! Coba lagi.</p>
                <p class="mt-4 text-[10px] text-slate-400 font-medium uppercase tracking-widest">Hubungi Admin jika lupa PIN</p>
            </div>
        </div>
    </div>

    <!-- Modals & Global UI -->
    <div id="toast-container" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <!-- JS Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- App Scripts -->
    <?php include 'Script.php'; ?>
</body>
</html>
