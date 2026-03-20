<div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-blue-900 via-indigo-800 to-purple-900 py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden" style="background-size: 400% 400%; animation: gradientBG 15s ease infinite;">
  
  <style>
     @keyframes gradientBG {
         0% { background-position: 0% 50%; }
         50% { background-position: 100% 50%; }
         100% { background-position: 0% 50%; }
     }
     @keyframes float-around {
         0% { transform: translateY(0) rotate(0deg) scale(1); }
         25% { transform: translateY(-30px) translateX(20px) rotate(15deg) scale(1.1); }
         50% { transform: translateY(-10px) translateX(-20px) rotate(-10deg) scale(0.9); }
         75% { transform: translateY(-40px) translateX(10px) rotate(5deg) scale(1.05); }
         100% { transform: translateY(0) rotate(0deg) scale(1); }
     }
     @keyframes pulse-glow {
         0%, 100% { transform: scale(1); opacity: 0.3; }
         50% { transform: scale(1.2); opacity: 0.5; }
     }
     @keyframes login-pop {
         0% { opacity: 0; transform: translateY(50px) scale(0.9) rotateX(10deg); }
         100% { opacity: 1; transform: translateY(0) scale(1) rotateX(0deg); }
     }

     .gizi-doodle { 
         position: absolute; 
         color: white; 
         filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
         z-index: 5;
     }

     /* Glassmorphism styling for the card */
     .glass-card {
         background: rgba(255, 255, 255, 0.15);
         backdrop-filter: blur(20px);
         -webkit-backdrop-filter: blur(20px);
         border: 1px solid rgba(255, 255, 255, 0.3);
         box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
     }
     .glass-input {
         background: rgba(255, 255, 255, 0.85);
         border: 2px solid transparent;
     }
     .glass-input:focus {
         background: #ffffff;
         border-color: rgba(99, 102, 241, 0.8);
     }
  </style>

  <!-- Animated Glowing Orbs -->
  <div class="absolute w-full h-full overflow-hidden z-0 pointer-events-none mix-blend-screen">
     <div class="absolute -top-[10%] -left-[10%] w-[60%] h-[60%] rounded-full bg-cyan-400 blur-[120px]" style="animation: pulse-glow 8s ease-in-out infinite;"></div>
     <div class="absolute top-[50%] -right-[20%] w-[50%] h-[60%] rounded-full bg-fuchsia-500 blur-[120px]" style="animation: pulse-glow 10s ease-in-out infinite reverse; animation-delay: 2s;"></div>
     <div class="absolute -bottom-[20%] left-[20%] w-[40%] h-[40%] rounded-full bg-amber-400 blur-[100px]" style="animation: pulse-glow 12s ease-in-out infinite; animation-delay: 4s;"></div>
  </div>

  <!-- Colorful Floating Doodles (Food & Nutrition Theme) -->
  <!-- Apple -->
  <svg class="gizi-doodle text-red-300 opacity-60" style="top: 15%; left: 10%; width: 90px; height: 90px; animation: float-around 14s ease-in-out infinite;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C7.589 2 4 5.589 4 9.995 3.971 16.44 11.696 22.15 12 22.15c.304 0 8.029-5.71 8.005-12.15C20 5.589 16.411 2 12 2zm0 0v3m0 0a2 2 0 100 4 2 2 0 000-4z"></path></svg>
  
  <!-- Carrot -->
  <svg class="gizi-doodle text-orange-400 opacity-70" style="top: 25%; right: 12%; width: 110px; height: 110px; animation: float-around 18s ease-in-out infinite reverse; animation-delay: -3s;" fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 3c-1.5 0-3.5.5-5 2l-8 8c-1.5 1.5-2 3.5-1.5 4.5.5 1 2.5.5 4-1l8-8c1.5-1.5 2-3.5 2-4.5 0-1-1-1.5-2-1.5z M12 7l5 5"></path></svg>
  
  <!-- Milk/Calcium -->
  <svg class="gizi-doodle text-blue-200 opacity-60" style="bottom: 12%; left: 15%; width: 100px; height: 100px; animation: float-around 22s ease-in-out infinite; animation-delay: -7s;" fill="currentColor" viewBox="0 0 24 24"><path d="M21 5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5zm-4 12H7v-2h10v2zm0-4H7v-2h10v2zm0-4H7V7h10v2z"></path></svg>
  
  <!-- Fish -->
  <svg class="gizi-doodle text-cyan-300 opacity-70" style="bottom: 25%; right: 15%; width: 95px; height: 95px; animation: float-around 16s ease-in-out infinite reverse; animation-delay: -5s;" fill="currentColor" viewBox="0 0 24 24"><path d="M12 4C7.58 4 4 7.58 4 12s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm-2 10c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm6-3h-2v2h2v-2z"></path></svg>
  
  <!-- Leaf/Vegetable -->
  <svg class="gizi-doodle text-emerald-400 opacity-60" style="top: 60%; left: 5%; width: 85px; height: 85px; animation: float-around 20s ease-in-out infinite; animation-delay: -11s;" fill="currentColor" viewBox="0 0 24 24"><path d="M17 8C8 10 5.9 16.19 5.06 20.84a1 1 0 0 0 1.11 1.1C10.8 21.1 17 19 19 10a1 1 0 0 0-2-2zM4 3a1 1 0 0 0-1 1v5.5a1 1 0 1 0 2 0V5h4.5a1 1 0 1 0 0-2z" stroke-width="0"/></svg>

  <!-- Login Main Container -->
  <div class="max-w-md w-full space-y-8 glass-card p-10 rounded-3xl z-10" style="animation: login-pop 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; perspective: 1000px;">
    <div>
      <!-- Elegant Logo Badge -->
      <div class="mx-auto h-28 w-28 bg-white/90 backdrop-blur-md rounded-[2rem] flex items-center justify-center shadow-2xl p-3 mb-6 border-2 border-white transform transition hover:scale-105 duration-500 hover:rotate-3">
         <img class="h-full w-full object-contain drop-shadow-md" src="https://i.ibb.co.com/8gDNvQZV/download-removebg-preview.png" alt="Logo SPPG">
      </div>
      <h2 class="mt-2 text-center text-4xl font-extrabold text-white tracking-tight drop-shadow-md">
        SPPG Mutih Kulon
      </h2>
      <p class="mt-2 text-center text-sm text-indigo-100 font-medium tracking-wide flex items-center justify-center filter drop-shadow">
        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        Sistem Manajemen Badan Gizi Nasional
      </p>
    </div>

    <form id="loginForm" class="mt-8 space-y-6" onsubmit="handleLogin(event)">
      <div class="space-y-5">
        <div>
          <label for="username" class="block text-sm font-semibold text-white/90 mb-1 ml-1 drop-shadow-md">Username</label>
          <div class="relative shadow-lg rounded-xl">
             <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
             </div>
             <input id="username" name="username" type="text" required class="glass-input appearance-none block w-full pl-11 pr-4 py-3.5 rounded-xl placeholder-gray-400 text-gray-900 font-medium tracking-wide text-sm transition-all duration-300" placeholder="Masukkan username">
          </div>
        </div>
        <div>
          <label for="password" class="block text-sm font-semibold text-white/90 mb-1 ml-1 drop-shadow-md">Password</label>
          <div class="relative shadow-lg rounded-xl">
             <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
             </div>
             <input id="password" name="password" type="password" required class="glass-input appearance-none block w-full pl-11 pr-12 py-3.5 rounded-xl placeholder-gray-400 text-gray-900 font-medium tracking-wide text-sm transition-all duration-300" placeholder="••••••••">
             <button type="button" onclick="togglePasswordVisibility('password')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-indigo-600 transition-colors">
                <svg id="eye-icon-password" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
             </button>
          </div>
        </div>
      </div>

      <div id="login-error" class="hidden bg-red-500/80 backdrop-blur-md border border-red-400 p-4 rounded-xl shadow-lg">
         <div class="flex items-center">
            <svg class="h-5 w-5 text-white flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <p class="ml-3 text-sm font-bold text-white tracking-wide" id="login-error-text"></p>
         </div>
      </div>

      <div class="pt-2">
        <button type="submit" id="btn-login" class="group relative w-full flex justify-center py-4 px-4 border border-transparent text-sm font-extrabold tracking-wider uppercase rounded-xl text-indigo-900 bg-white hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-4 focus:ring-offset-2 focus:ring-indigo-400 shadow-[0_10px_20px_rgba(0,0,0,0.2)] hover:shadow-[0_15px_30px_rgba(0,0,0,0.3)] transition-all duration-300 transform hover:-translate-y-1">
          <span class="absolute inset-y-0 left-0 flex items-center pl-4">
             <svg class="h-5 w-5 text-indigo-400 group-hover:text-indigo-500 transition duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
          </span>
          Akses Dashboard
        </button>
      </div>
    </form>
    
    <div class="mt-8 pt-6 border-t border-white/20">
      <p class="text-center text-xs text-white/70 font-medium uppercase tracking-widest">
         &copy; 2026 Badan Gizi Nasional<br>
         Hak Cipta Dilindungi Undang-Undang
      </p>
    </div>
  </div>
</div>
