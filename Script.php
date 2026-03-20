<script>
  // State management
  let currentUser = null;

  // Initialize App
  document.addEventListener("DOMContentLoaded", () => {
    // Simulasi loading screen singkat
    setTimeout(() => {
        checkSession();
        startClock();
        startMenuSlider();
        loadBGNNews();
    }, 800);
  });

  function startClock() {
    function updateClock() {
        const now = new Date();
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        
        const dayName = days[now.getDay()];
        const day = now.getDate();
        const monthName = months[now.getMonth()];
        const year = now.getFullYear();
        
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        
        const timeStr = `${hours}:${minutes}:${seconds}`;
        const dayStr  = dayName;
        const dateStr = `${day} ${monthName} ${year}`;
        
        // Global Header Elements
        const globalClock = document.getElementById('global-clock');
        const globalDay   = document.getElementById('global-day');
        const globalDate  = document.getElementById('global-date');
        
        if (globalClock) globalClock.innerText = timeStr;
        if (globalDay)   globalDay.innerText   = dayStr;
        if (globalDate)  globalDate.innerText  = dateStr;
    }
    
    updateClock();
    setInterval(updateClock, 1000);
  }

  function togglePasswordVisibility(id) {
    const input = document.getElementById(id);
    const icon = document.getElementById('eye-icon-' + id);
    if (!input || !icon) return;
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.053 0 2.062.18 3 .512M7.5 15l.354-.354M15 15l.354.354M12 15l.354.354"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.053 0 2.062.18 3 .512M7.5 15l.354-.354M15 15l.354.354M12 15l.354.354"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3l18 18"></path>`;
    } else {
        input.type = 'password';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>`;
    }
  }

  function startMenuSlider() {
      let currentSlide = 1;
      const totalSlides = 10;
      
      setInterval(() => {
          // Only cycle if we're on the Menu page
          const menuPage = document.getElementById('page-menu');
          if (menuPage && !menuPage.classList.contains('hidden')) {
              const prevSlide = document.getElementById('gizi-slide-' + currentSlide);
              if (prevSlide) {
                  prevSlide.classList.remove('opacity-100', 'z-10');
                  prevSlide.classList.add('opacity-0', 'z-0');
              }
              
              currentSlide = (currentSlide % totalSlides) + 1;
              
              const nextSlide = document.getElementById('gizi-slide-' + currentSlide);
              if (nextSlide) {
                  nextSlide.classList.remove('opacity-0', 'z-0');
                  nextSlide.classList.add('opacity-100', 'z-10');
              }
          }
      }, 15000); // 15 seconds
  }

  // BGN Slider state (global so nav buttons can access)
  let bgnSliderInterval = null;
  let bgnProgressInterval = null;
  let bgnCurrentSlide = 0;
  let bgnTotalSlides = 0;

  function bgnSliderGoTo(index) {
      if (bgnTotalSlides === 0) return;
      
      // Hide current
      const prevEl = document.getElementById('bgn-slide-' + bgnCurrentSlide);
      if (prevEl) {
          prevEl.classList.remove('opacity-100', 'translate-x-0');
          prevEl.classList.add('opacity-0', 'translate-x-8', 'pointer-events-none');
      }
      // Update prev dot
      const prevDot = document.getElementById('bgn-dot-' + bgnCurrentSlide);
      if (prevDot) {
          prevDot.className = 'w-2 h-2 md:w-2.5 md:h-2.5 bg-gray-300 rounded-full transition-all duration-500 shadow-sm';
      }
      
      bgnCurrentSlide = ((index % bgnTotalSlides) + bgnTotalSlides) % bgnTotalSlides;
      
      // Show new
      const nextEl = document.getElementById('bgn-slide-' + bgnCurrentSlide);
      if (nextEl) {
          nextEl.classList.remove('opacity-0', 'translate-x-8', 'pointer-events-none');
          nextEl.classList.add('opacity-100', 'translate-x-0');
      }
      // Update active dot
      const activeDot = document.getElementById('bgn-dot-' + bgnCurrentSlide);
      if (activeDot) {
          activeDot.className = 'w-6 h-2 md:w-8 md:h-2.5 bg-blue-600 rounded-full transition-all duration-500 shadow-sm';
      }
      
      // Update counter
      const counter = document.getElementById('bgn-slide-counter');
      if (counter) counter.textContent = `${bgnCurrentSlide + 1} / ${bgnTotalSlides}`;
      
      // Reset progress bar
      bgnResetProgress();
  }

  function bgnSliderNext() {
      bgnSliderGoTo(bgnCurrentSlide + 1);
      bgnRestartAutoSlide();
  }

  function bgnSliderPrev() {
      bgnSliderGoTo(bgnCurrentSlide - 1);
      bgnRestartAutoSlide();
  }

  function bgnResetProgress() {
      const bar = document.getElementById('bgn-progress-bar');
      if (!bar) return;
      bar.style.transition = 'none';
      bar.style.width = '0%';
      setTimeout(() => {
          bar.style.transition = 'width 15s linear';
          bar.style.width = '100%';
      }, 50);
  }

  function bgnRestartAutoSlide() {
      if (bgnSliderInterval) clearInterval(bgnSliderInterval);
      bgnSliderInterval = setInterval(() => {
          bgnSliderGoTo(bgnCurrentSlide + 1);
      }, 15000);
  }

  function loadBGNNews() {
      const container = document.getElementById('bgn-news-container');
      const loader = document.getElementById('bgn-news-loading');
      if (!container) return;

      console.log('Fetching BGN news...');
      fetch('api.php?action=getBGNNews')
          .then(res => res.json())
          .then(data => {
              console.log('BGN API Response:', data);
              if (loader) loader.remove();
              if (Array.isArray(data) && data.length > 0) {
                  renderBGNNews(data);
              } else {
                  const msg = (data && data.message) ? data.message : 'Belum ada berita terbaru dari BGN.';
                  container.innerHTML = `<div class="p-8 text-center text-gray-400 font-medium">${msg}</div>`;
              }
          })
          .catch(err => {
              console.error('BGN News Error:', err);
              if (loader) loader.remove();
              container.innerHTML = `<div class="p-8 text-center text-red-500 font-medium">Gagal memuat berita dari website BGN.</div>`;
          });
  }

  function renderBGNNews(articles) {
      const container = document.getElementById('bgn-news-container');
      const dotsContainer = document.getElementById('bgn-dots-container');
      if (!container) return;
      
      container.innerHTML = '';
      if(dotsContainer) {
          dotsContainer.innerHTML = '';
          dotsContainer.classList.remove('hidden');
      }

      bgnTotalSlides = articles.length;
      bgnCurrentSlide = 0;

      articles.forEach((article, idx) => {
          const slide = document.createElement('div');
          slide.id = 'bgn-slide-' + idx;
          slide.className = `absolute inset-0 p-4 md:p-6 flex flex-col justify-center transition-all duration-1000 ease-in-out transform ${idx === 0 ? 'opacity-100 translate-x-0' : 'opacity-0 translate-x-8 pointer-events-none'}`;
          
          const titleRaw = article.title ? (article.title.rendered || article.title) : 'Berita BGN';
          const title = typeof titleRaw === 'string' ? titleRaw.replace(/<[^>]+>/g, '') : 'Berita BGN';
          
          const excerptRaw = article.excerpt ? (article.excerpt.rendered || article.excerpt) : '';
          const excerpt = typeof excerptRaw === 'string' ? excerptRaw.replace(/<[^>]+>/g, '').substring(0, 180) + '...' : '...';
          const link = article.link || '#';
          const date = new Date(article.date).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
          
          let imageUrl = '';
          if (article._embedded && article._embedded['wp:featuredmedia'] && article._embedded['wp:featuredmedia'][0]) {
              imageUrl = article._embedded['wp:featuredmedia'][0].source_url;
          }
          if (!imageUrl && article.featured_media_src_url) {
              imageUrl = article.featured_media_src_url;
          }
          if (!imageUrl) {
              // Fallback image if API provides none
              imageUrl = 'https://images.unsplash.com/photo-1543362906-acfc16c67564?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; 
          }

          slide.innerHTML = `
            <div class="absolute top-6 right-6 lg:top-8 lg:right-8 bg-black/60 backdrop-blur-md text-white text-[10px] md:text-xs font-bold px-3 py-1.5 md:px-4 md:py-2 rounded-full z-30 shadow-lg border border-white/10">
                ${idx + 1} / ${bgnTotalSlides}
            </div>
            <div class="flex flex-col md:flex-row h-full relative z-10 w-full bg-gradient-to-br from-indigo-50/50 to-blue-50/50 rounded-[1.5rem] overflow-hidden shadow-sm border border-white/60 backdrop-blur-sm group">
                <div class="w-full md:w-[45%] h-56 md:h-full relative overflow-hidden flex-shrink-0 pointer-events-none">
                    <img src="${imageUrl}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[15s] ease-out transform group-hover:scale-110" alt="News Image">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900/90 via-gray-900/20 to-transparent md:bg-gradient-to-r md:from-transparent md:via-gray-900/10 md:to-indigo-50/50"></div>
                </div>
                <div class="flex-1 p-6 md:p-8 lg:p-12 flex flex-col justify-center relative bg-white/40">
                    <div class="flex items-center gap-3 mb-4 md:mb-5 pointer-events-none">
                        <span class="px-3 py-1 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-[10px] md:text-xs font-bold rounded-lg shadow-sm uppercase tracking-widest">Update BGN</span>
                        <span class="text-[10px] md:text-sm text-gray-500 font-semibold flex items-center gap-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>${date}</span>
                    </div>
                    <h4 class="text-xl md:text-3xl lg:text-4xl font-extrabold text-gray-900 mb-4 md:mb-6 line-clamp-3 leading-tight tracking-tight drop-shadow-sm group-hover:text-blue-700 transition-colors pointer-events-none">${title}</h4>
                    <div class="hidden md:block text-sm md:text-base text-gray-600 mb-8 lg:mb-10 line-clamp-3 leading-relaxed font-medium max-w-2xl pointer-events-none">${excerpt}</div>
                    <div class="mt-auto">
                        <a href="${link}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center text-xs md:text-sm font-bold text-blue-700 bg-blue-100 hover:bg-blue-600 hover:text-white px-5 py-2.5 md:px-8 md:py-3.5 rounded-xl transition-all duration-300 shadow-sm ease-out transform hover:-translate-y-1">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 ml-2 transition-transform duration-300 transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
          `;
          container.appendChild(slide);

          if (dotsContainer) {
              const dot = document.createElement('div');
              dot.id = 'bgn-dot-' + idx;
              dot.className = `w-2 h-2 md:w-2.5 md:h-2.5 rounded-full transition-all duration-500 shadow-sm ${idx === 0 ? 'bg-blue-600 w-6 md:w-8' : 'bg-gray-300'}`;
              dot.style.cursor = 'pointer';
              dot.onclick = () => { bgnRestartAutoSlide(); bgnSliderGoTo(idx); };
              dotsContainer.appendChild(dot);
          }
      });

      bgnRestartAutoSlide();
  }


  function checkSession() {
    const sessionData = localStorage.getItem('sppg_session');
    
    // Hide loading
    const loadingEl = document.getElementById('loading');
    loadingEl.classList.add('fade-out');
    
    setTimeout(() => {
        loadingEl.classList.add('hidden');
        loadingEl.classList.remove('fade-out');
        
        if (sessionData) {
            try {
                currentUser = JSON.parse(sessionData);
                showMainApp();
            } catch(e) {
                localStorage.removeItem('sppg_session');
                showLogin();
            }
        } else {
            showLogin();
        }
    }, 300);
  }


  function showMainApp() {
    document.getElementById('login-section').classList.add('hidden');
    const mainSection = document.getElementById('main-section');
    mainSection.classList.remove('hidden');
    mainSection.classList.add('fade-in');
    
    if (currentUser) {
      const userNameTop = document.getElementById('user-name');
      if(userNameTop) userNameTop.innerText = currentUser.username;
      
      const roleDisplay = document.getElementById('user-role-display');
      if(roleDisplay) roleDisplay.innerText = currentUser.role || 'User';
      
      const nameDisplay = document.getElementById('user-name-display');
      if(nameDisplay) nameDisplay.innerText = currentUser.username;
      
      const avatarDisplay = document.getElementById('user-avatar');
      if(avatarDisplay) avatarDisplay.innerText = currentUser.username.charAt(0).toUpperCase();
    }

    // Load page based on URL hash, or default to dashboard
    const activePage = document.querySelector('.page-content:not(.hidden)');
    if (!activePage) {
        navigateFromHash();
    }
  }


  function showLogin() {
    const loginCont = document.getElementById('login-section');
    const appCont = document.getElementById('main-section');
    const loadingCont = document.getElementById('loading');
    
    if(loadingCont) loadingCont.classList.add('hidden');
    if (appCont) appCont.classList.add('hidden');
    if (loginCont) {
        loginCont.classList.remove('hidden');
        loginCont.classList.add('fade-in');
    }
  }

  function handleLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('btn-login');
    const form = document.getElementById('loginForm');
    const errorDiv = document.getElementById('login-error');
    const errorText = document.getElementById('login-error-text');
    
    const username = form.username.value;
    const password = form.password.value;

    if(!username || !password) return;

    // Set loading state
    const originalBtnText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<div class="flex items-center justify-center">
                        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-white mr-2"></div>
                        Memproses...
                     </div>`;
    errorDiv.classList.add('hidden');

    // Call PHP backend
    fetch('api.php?action=verifyLogin', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, password })
    })
    .then(res => res.json())
    .then(response => {
        btn.disabled = false;
        btn.innerHTML = `Sign In Dashboard`;
        
        if (response.status === 'success') {
          localStorage.setItem('sppg_session', JSON.stringify(response.data.user));
          localStorage.setItem('sppg_token', response.data.token);
          currentUser = response.data.user;
          
          showToast('Login berhasil!', 'success');
          
          // Transition
          const loginCont = document.getElementById('login-section');
          const appCont = document.getElementById('main-section');
          
          if (loginCont) loginCont.classList.add('hidden');
          if (appCont) {
              appCont.classList.remove('hidden');
              showMainApp();
          }
          
        } else {
          errorText.innerText = response.message;
          errorDiv.classList.remove('hidden');
          errorDiv.classList.add('fade-in');
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = `Sign In Dashboard`;
        errorText.innerText = "Terjadi kesalahan koneksi ke server.";
        errorDiv.classList.remove('hidden');
        errorDiv.classList.add('fade-in');
    });
  }

  function logout() {
    localStorage.removeItem('sppg_session');
    localStorage.removeItem('sppg_token');
    currentUser = null;
    
    // Hide main app
    const appCont = document.getElementById('main-section');
    if(appCont) {
        appCont.classList.add('fade-out');
        setTimeout(() => {
            appCont.classList.add('hidden');
            appCont.classList.remove('fade-out');
            showLogin();
            const form = document.getElementById('loginForm');
            if(form) form.reset();
        }, 300);
    } else {
        showLogin();
    }
  }

  function initDB() {
    if(confirm('Anda yakin ingin menginisialisasi ulang database? Pastikan data MySQL sudah siap.')) {
        showToast('Database sekarang dikelola melalui MySQL. Gunakan setup_db.js untuk inisialisasi awal.', 'info');
    }
  }

  // Toast Notification System
  function showToast(message, type = 'info') {
      const container = document.getElementById('toast-container');
      if(!container) return;
      
      const toast = document.createElement('div');
      
      // Determine color
      let baseClass = 'bg-white border text-gray-800';
      let icon = '';
      
      if (type === 'success') {
          baseClass = 'bg-green-50 border-green-200 text-green-800';
          icon = `<svg class="w-5 h-5 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`;
      } else if (type === 'error') {
          baseClass = 'bg-red-50 border-red-200 text-red-800';
          icon = `<svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>`;
      } else {
          baseClass = 'bg-blue-50 border-blue-200 text-blue-800';
          icon = `<svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`;
      }
      
      toast.className = `flex items-center p-4 rounded-lg shadow-md border fade-in-up ${baseClass}`;
      toast.innerHTML = `<div class="flex items-center">${icon}<span class="text-sm font-medium">${message}</span></div>`;
      
      container.appendChild(toast);
      
      // Remove after 3 seconds
      setTimeout(() => {
          toast.classList.remove('fade-in-up');
          toast.classList.add('fade-out');
          setTimeout(() => {
              toast.remove();
          }, 300);
      }, 3000);
  }

  // ==== PAGE NAVIGATION ====
  function loadPage(pageId, linkElement = null) {
      // Update URL hash
      if (history.pushState) {
          history.pushState(null, null, '#' + pageId);
      } else {
          location.hash = '#' + pageId;
      }

      // Sembunyikan semua halaman
      const allPages = document.querySelectorAll('.page-content');
      allPages.forEach(p => {
          p.classList.add('hidden');
          p.classList.remove('fade-in');
      });
      
      // Tampilkan halaman aktif
      const targetPage = document.getElementById('page-' + pageId);
      if(targetPage) {
          targetPage.classList.remove('hidden');
          targetPage.classList.remove('fade-in', 'fade-in-right');
          void targetPage.offsetWidth; // Force reflow
          targetPage.classList.add('fade-in-right');
      }

      // Update active state sidebar
      const allLinks = document.querySelectorAll('.sidebar-link');
      allLinks.forEach(link => {
          link.classList.remove('bg-blue-50', 'text-blue-700', 'active');
          link.classList.add('text-gray-600');
          const icon = link.querySelector('svg');
          if(icon) {
             icon.classList.remove('text-blue-600');
             icon.classList.add('text-gray-400');
          }
      });

      // Activate link - find by data or by passed linkElement
      const activeLink = linkElement || document.querySelector(`[onclick*="loadPage('${pageId}'"]`);
      if(activeLink) {
          activeLink.classList.remove('text-gray-600');
          activeLink.classList.add('bg-blue-50', 'text-blue-700', 'active');
          const activeIcon = activeLink.querySelector('svg');
          if(activeIcon) {
             activeIcon.classList.remove('text-gray-400');
             activeIcon.classList.add('text-blue-600');
          }
      }

      // Fetch dashboard data if loading dashboard
      if (pageId === 'dashboard') {
          fetchDashboardStats();
          loadBGNNews();
      }
      
      // Fetch options for Laporan if loading laporan
      if (pageId === 'laporan') {
          loadDataLaporan();
      }

      // Auto-load data per halaman
      if (pageId === 'sekolah') loadDataSekolah();
      if (pageId === 'menu') loadDataMenu();
      if (pageId === 'karyawan') loadDataKaryawan();
      if (pageId === 'penggajian') loadDataPenggajian();
      if (pageId === 'bahan') loadDataBahan();
      if (pageId === 'distribusi') loadDataDistribusi();
      if (pageId === 'users') {
          // Reset PIN overlay whenever users page is entered
          const pinOverlay = document.getElementById('users-pin-overlay');
          if (pinOverlay) {
              pinOverlay.classList.remove('hidden');
              const pinInput = document.getElementById('pin-input');
              if (pinInput) { pinInput.value = ''; }
              // Reset dots
              for (let i = 0; i < 6; i++) {
                  const dot = document.getElementById('dot-' + i);
                  if (dot) { dot.className = 'w-4 h-4 rounded-full border-2 border-slate-200 transition-all duration-300'; }
              }
          }
          loadDataUsers();
      }

      // Close sidebar mobile if open
      if(window.innerWidth < 1024) {
          const sidebar = document.getElementById('sidebar-container');
          if(!sidebar.classList.contains('-translate-x-full')) {
              toggleSidebar();
          }
      }
  }

  // Navigate from URL hash on page load
  function navigateFromHash() {
      const hash = window.location.hash.replace('#', '');
      const validPages = ['dashboard', 'sekolah', 'menu', 'bahan', 'distribusi', 'karyawan', 'penggajian', 'laporan', 'users'];
      if (hash && validPages.includes(hash)) {
          loadPage(hash);
      } else {
          loadPage('dashboard');
      }
  }


  // Toggle Sidebar Mobile
  function toggleSidebar() {
      const sidebar = document.getElementById('sidebar-container');
      const overlay = document.getElementById('sidebar-overlay');
      
      sidebar.classList.toggle('-translate-x-full');
      
      if(sidebar.classList.contains('-translate-x-full')) {
          overlay.classList.add('hidden');
          overlay.classList.remove('opacity-100');
      } else {
          overlay.classList.remove('hidden');
          // small timeout for transition to trigger
          setTimeout(() => {
              overlay.classList.add('opacity-100');
          }, 10);
      }
  }

  // ==== DASHBOARD & CHARTS ====
  let barChartInst = null;
  let donutChartInst = null;
  let dashboardCache = null; // Cache to avoid re-fetching

  function fetchDashboardStats() {
      // Render charts immediately with cached or empty data (no spinner!)
      const emptyData = {
          sekolah: 0, siswa: 0, menu: 0, distribusiHariIni: 0,
          chartSekolah: { labels: ['Memuat...'], data: [0] },
          chartMenu: { labels: ['Memuat...'], data: [1] }
      };

      // Render instantly: use cache if available, else show empty placeholder
      renderCharts(
          dashboardCache ? dashboardCache.chartSekolah : emptyData.chartSekolah,
          dashboardCache ? dashboardCache.chartMenu : emptyData.chartMenu
      );
      if (dashboardCache) {
          animateValue("stat-sekolah", 0, dashboardCache.sekolah, 800);
          animateValue("stat-siswa", 0, dashboardCache.siswa, 1000);
          animateValue("stat-menu", 0, dashboardCache.menu, 800);
          animateValue("stat-distribusi", 0, dashboardCache.distribusiHariIni, 900);
      }

      // Fetch real data in background
      fetch('api.php?action=getDashboard')
          .then(res => res.json())
          .then(data => {
              if (data && data.status === 'success') {
                  if (!data.chartMenu || data.chartMenu.labels.length === 0) {
                      data.chartMenu = { labels: ['Belum ada distribusi'], data: [1] };
                  }
                  dashboardCache = data; // Save to cache
                  updateDashboardUI(data);
              }
          })
          .catch(err => {
              console.warn('Dashboard API error, using placeholder:', err.message);
              if (!dashboardCache) {
                  updateDashboardUI({
                      sekolah: 0, siswa: 0, menu: 0, distribusiHariIni: 0,
                      chartSekolah: { labels: ['Belum ada data sekolah'], data: [0] },
                      chartMenu: { labels: ['Belum ada distribusi'], data: [1] }
                  });
              }
          });
  }

  function updateDashboardUI(data) {
     animateValue("stat-sekolah", 0, data.sekolah, 1000);
     animateValue("stat-siswa", 0, data.siswa, 1500);
     animateValue("stat-menu", 0, data.menu, 1000);
     animateValue("stat-distribusi", 0, data.distribusiHariIni, 1200);

     // Init charts (update with real data)
     renderCharts(data.chartSekolah, data.chartMenu);
  }

  function animateValue(id, start, end, duration) {
      if (start === end) {
          document.getElementById(id).innerHTML = end;
          return;
      }
      var range = end - start;
      var current = start;
      var increment = end > start? 1 : -1;
      
      // hitung steps agar tidak terlalu berat
      var stepTime = Math.abs(Math.floor(duration / range));
      if(stepTime < 20) stepTime = 20; 
      increment = Math.ceil(range / (duration / stepTime));

      var obj = document.getElementById(id);
      var timer = setInterval(function() {
          current += increment;
          if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
              current = end;
              clearInterval(timer);
          }
          // Format with separator
          obj.innerHTML = current.toLocaleString('id-ID');
      }, stepTime);
  }

  function renderCharts(sekolahData, menuData) {
      // 1. Bar Chart Setup
      const ctxBar = document.getElementById('barChart').getContext('2d');
      if(barChartInst) barChartInst.destroy();

      barChartInst = new Chart(ctxBar, {
          type: 'bar',
          data: {
              labels: sekolahData.labels,
              datasets: [{
                  label: 'Jumlah Siswa',
                  data: sekolahData.data,
                  backgroundColor: 'rgba(59, 130, 246, 0.8)',
                  borderColor: 'rgba(37, 99, 235, 1)',
                  borderWidth: 1,
                  borderRadius: 6,
                  barPercentage: 0.6
              }]
          },
          options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                  legend: { display: false },
                  tooltip: {
                      callbacks: {
                          label: function(context) {
                              return context.parsed.y + ' Siswa';
                          }
                      }
                  }
              },
              scales: {
                  y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6' } },
                  x: { grid: { display: false } }
              }
          }
      });

      // 2. Donut Chart Setup
      const ctxDonut = document.getElementById('donutChart').getContext('2d');
      if(donutChartInst) donutChartInst.destroy();

      donutChartInst = new Chart(ctxDonut, {
          type: 'doughnut',
          data: {
              labels: menuData.labels,
              datasets: [{
                  data: menuData.data,
                  backgroundColor: [
                      'rgba(59, 130, 246, 0.8)', // Blue
                      'rgba(16, 185, 129, 0.8)', // Green
                      'rgba(245, 158, 11, 0.8)', // Yellow
                      'rgba(139, 92, 246, 0.8)', // Purple
                      'rgba(239, 68, 68, 0.8)'   // Red
                  ],
                  borderWidth: 0,
                  hoverOffset: 4
              }]
          },
          options: {
              responsive: true,
              maintainAspectRatio: false,
              cutout: '70%',
              plugins: {
                  legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } }
              }
          }
      });
  }

  // ==========================================
  // GLOBALS & UTILS
  // ==========================================
  let dataSekolah = [];
  let dataMenu = [];
  let dataBahan = [];
  
  // Pagination State Sekolah
  let sekolahCurrentPage = 1;
  const sekolahItemsPerPage = 10;
  let filteredSekolah = [];

  function closeModal(modalId) {
      document.getElementById(modalId).classList.add('hidden');
  }

  function renderEmptyState(tableId, emptyId, hasData) {
      if (hasData) {
          document.getElementById(tableId).classList.remove('hidden');
          document.getElementById(emptyId).classList.add('hidden');
      } else {
          document.getElementById(tableId).classList.add('hidden');
          document.getElementById(emptyId).classList.remove('hidden');
      }
  }

  // ==========================================
  // CRUD SEKOLAH
  // ==========================================
  function loadDataSekolah() {
      document.getElementById('loading-sekolah').classList.remove('hidden');
      
      fetch('api.php?action=getSekolah')
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                dataSekolah = res.data;
                filteredSekolah = [...dataSekolah];
                sekolahCurrentPage = 1;
                renderTableSekolah();
            } else {
                showToast(res.message, 'error');
            }
            document.getElementById('loading-sekolah').classList.add('hidden');
        })
        .catch(err => {
            showToast("Gagal memuat data sekolah", "error");
            document.getElementById('loading-sekolah').classList.add('hidden');
        });
  }

  function renderTableSekolah() {
      const tbody = document.getElementById('tbody-sekolah');
      tbody.innerHTML = '';
      
      if (filteredSekolah.length === 0) {
          renderEmptyState('table-sekolah', 'empty-sekolah', false);
          updatePaginationSekolah();
          return;
      }
      
      renderEmptyState('table-sekolah', 'empty-sekolah', true);

      // Calc Pagination
      const startIndex = (sekolahCurrentPage - 1) * sekolahItemsPerPage;
      const endIndex = Math.min(startIndex + sekolahItemsPerPage, filteredSekolah.length);
      const paginatedData = filteredSekolah.slice(startIndex, endIndex);

      paginatedData.forEach((item, index) => {
          const delayStyle = `style="animation-delay: ${index * 50}ms;"`;
          const tr = document.createElement('tr');
          tr.className = "hover:bg-blue-50/50 transition-colors fade-in-up";
          tr.setAttribute("style", `animation-delay: ${index * 30}ms;`);
          
          tr.innerHTML = `
             <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                   <div class="h-10 w-10 flex-shrink-0 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold">
                       ${item.nama.charAt(0).toUpperCase()}
                   </div>
                   <div class="ml-4">
                      <div class="text-sm font-bold text-gray-900">${item.nama}</div>
                      <div class="text-xs text-gray-500">ID: ${item.id}</div>
                   </div>
                </div>
             </td>
             <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900 max-w-xs truncate" title="${item.alamat}">${item.alamat}</div>
             </td>
             <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-indigo-100 text-indigo-800">
                  ${item.kategori}
                </span>
             </td>
             <td class="px-6 py-4 whitespace-nowrap">
                <span class="px-2 py-1 inline-flex text-xs leading-5 font-bold rounded text-gray-700 bg-gray-100 border border-gray-200">
                  ${item.porsi || '-'}
                </span>
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium text-gray-900">
                ${item.siswa} <span class="text-gray-400 text-xs font-normal">Porsi</span>
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button onclick="editSekolah('${item.id}')" class="text-blue-600 hover:text-blue-900 mr-3 px-2 py-1 bg-blue-50 rounded-md transition-colors">Edit</button>
                <button onclick="hapusSekolah('${item.id}')" class="text-red-600 hover:text-red-900 px-2 py-1 bg-red-50 rounded-md transition-colors">Hapus</button>
             </td>
          `;
          tbody.appendChild(tr);
      });
      
      updatePaginationSekolah();
  }

  function updatePaginationSekolah() {
      const totalItems = filteredSekolah.length;
      const totalPages = Math.ceil(totalItems / sekolahItemsPerPage);
      
      document.getElementById('sekolah-total-data').innerText = totalItems;
      
      if(totalItems === 0) {
          document.getElementById('sekolah-page-start').innerText = 0;
          document.getElementById('sekolah-page-end').innerText = 0;
          document.getElementById('sekolah-pagination').innerHTML = '';
          return;
      }
      
      const startIdx = ((sekolahCurrentPage - 1) * sekolahItemsPerPage) + 1;
      const endIdx = Math.min(sekolahCurrentPage * sekolahItemsPerPage, totalItems);
      
      document.getElementById('sekolah-page-start').innerText = startIdx;
      document.getElementById('sekolah-page-end').innerText = endIdx;

      let paginationHTML = '';
      
      // Prev Button
      paginationHTML += `
          <button onclick="changePageSekolah(${sekolahCurrentPage - 1})" ${sekolahCurrentPage === 1 ? 'disabled' : ''} class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 ${sekolahCurrentPage === 1 ? 'opacity-50 cursor-not-allowed' : ''}">
              <span class="sr-only">Previous</span>
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
          </button>
      `;
      
      // Page Numbers (simplified, max 5 shown)
      let startPage = Math.max(1, sekolahCurrentPage - 2);
      let endPage = Math.min(totalPages, startPage + 4);
      if (endPage - startPage < 4) {
          startPage = Math.max(1, endPage - 4);
      }

      for (let i = startPage; i <= endPage; i++) {
          const isCurrent = (i === sekolahCurrentPage);
          const activeClass = isCurrent ? 'z-10 bg-blue-50 border-blue-500 text-blue-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50';
          paginationHTML += `
              <button onclick="changePageSekolah(${i})" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium ${activeClass}">
                 ${i}
              </button>
          `;
      }
      
      // Next Button
      paginationHTML += `
          <button onclick="changePageSekolah(${sekolahCurrentPage + 1})" ${sekolahCurrentPage === totalPages ? 'disabled' : ''} class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50 ${sekolahCurrentPage === totalPages ? 'opacity-50 cursor-not-allowed' : ''}">
              <span class="sr-only">Next</span>
              <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" /></svg>
          </button>
      `;
      
      document.getElementById('sekolah-pagination').innerHTML = paginationHTML;
  }

  function changePageSekolah(newPage) {
      const totalPages = Math.ceil(filteredSekolah.length / sekolahItemsPerPage);
      if(newPage >= 1 && newPage <= totalPages) {
          sekolahCurrentPage = newPage;
          renderTableSekolah();
      }
  }

  function filterTable(tableId, query) {
      const q = (query || '').toLowerCase();
      if(tableId === 'table-sekolah') {
          filteredSekolah = dataSekolah.filter(item => 
              item.nama.toLowerCase().includes(q) || 
              item.alamat.toLowerCase().includes(q)
          );
          // Re-apply select filters if any
          const cat = document.getElementById('filterKategoriSekolah').value;
          if(cat !== 'all') {
             filteredSekolah = filteredSekolah.filter(item => item.kategori === cat);
          }
          const por = document.getElementById('filterPorsiSekolah') ? document.getElementById('filterPorsiSekolah').value : 'all';
          if(por !== 'all') {
             filteredSekolah = filteredSekolah.filter(item => item.porsi === por);
          }
          sekolahCurrentPage = 1;
          renderTableSekolah();
      } else if (tableId === 'table-menu') {
          // Card format just needs to re-render, passing the query is handled inside renderTableMenu
          renderTableMenu();
      } else if (tableId === 'table-bahan') {
          renderTableBahan();
      } else if (tableId === 'table-karyawan') {
          renderTableKaryawan();
      }
  }

  function filterKategori(tableId) {
      if(tableId === 'table-sekolah') {
          const q = document.getElementById('searchSekolah').value.toLowerCase();
          const kat = document.getElementById('filterKategoriSekolah').value;
          const por = document.getElementById('filterPorsiSekolah') ? document.getElementById('filterPorsiSekolah').value : 'all';
          
          filteredSekolah = dataSekolah.filter(item => {
             const matchSearch = item.nama.toLowerCase().includes(q) || item.alamat.toLowerCase().includes(q);
             const matchCat = (kat === 'all') ? true : (item.kategori === kat);
             const matchPor = (por === 'all') ? true : (item.porsi === por);
             
             return matchSearch && matchCat && matchPor;
          });
          sekolahCurrentPage = 1;
          renderTableSekolah();
      }
  }

  function openModalSekolah() {
      document.getElementById('form-sekolah').reset();
      document.getElementById('sekolah-id').value = '';
      document.getElementById('sekolah-modal-title').innerText = 'Tambah Sekolah Baru';
      document.getElementById('modal-sekolah').classList.remove('hidden');
  }

  function editSekolah(id) {
      const item = dataSekolah.find(d => d.id == id);
      if(!item) return;
      
      document.getElementById('sekolah-id').value = item.id;
      document.getElementById('sekolah-nama').value = item.nama;
      document.getElementById('sekolah-alamat').value = item.alamat;
      document.getElementById('sekolah-kategori').value = item.kategori;
      document.getElementById('sekolah-porsi').value = item.porsi || '';
      document.getElementById('sekolah-siswa').value = item.siswa;
      
      document.getElementById('sekolah-modal-title').innerText = 'Edit Data Sekolah';
      document.getElementById('modal-sekolah').classList.remove('hidden');
  }

  function saveSekolah(e) {
      e.preventDefault();
      const form = document.getElementById('form-sekolah');
      const btn = document.getElementById('btn-save-sekolah');
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Menyimpan...';
      btn.disabled = true;

      const data = {
          id: document.getElementById('sekolah-id').value,
          nama: form.nama.value,
          alamat: form.alamat.value,
          kategori: form.kategori.value,
          porsi: form.porsi.value,
          siswa: form.siswa.value
      };

      fetch('api.php?action=saveSekolah', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(res => {
          btn.innerHTML = originalText;
          btn.disabled = false;
          if(res.status === 'success') {
              showToast(res.message, 'success');
              closeModal('modal-sekolah');
              loadDataSekolah();
          } else {
              showToast(res.message, 'error');
          }
      })
      .catch(err => {
          btn.innerHTML = originalText;
          btn.disabled = false;
          showToast("Terjadi kesalahan koneksi", "error");
      });
  }

  function hapusSekolah(id) {
      if(confirm('Yakin ingin menghapus data sekolah ini? Semua referensi distribusi terkait mungkin terdampak.')) {
          showToast('Menghapus data...', 'info');
          fetch(`api.php?action=deleteSekolah&id=${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') { 
                    showToast(res.message, 'success'); 
                    loadDataSekolah(); 
                } else {
                    showToast(res.message, 'error');
                }
            })
            .catch(err => {
                showToast("Gagal menghapus data", "error");
            });
      }
  }

  // ==========================================
  // CRUD MENU MAKANAN
  // ==========================================
  
  function getHariName(dateString) {
      if(!dateString) return 'Senin';
      const date = new Date(dateString);
      const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
      return days[date.getDay()];
  }
  
  function formatTanggalIndo(dateString) {
      if(!dateString) return '';
      const date = new Date(dateString);
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
  }

  function loadDataMenu() {
      document.getElementById('loading-menu').classList.remove('hidden');
      fetch('api.php?action=getMenu')
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                dataMenu = res.data;
                renderTableMenu();
            } else {
                showToast(res.message, 'error');
            }
            document.getElementById('loading-menu').classList.add('hidden');
        })
        .catch(err => {
            showToast("Gagal memuat menu", "error");
            document.getElementById('loading-menu').classList.add('hidden');
        });
  }

  function renderTableMenu() {
      const tbody = document.getElementById('tbody-menu');
      tbody.innerHTML = '';
      
      const query = document.getElementById('searchMenu') ? document.getElementById('searchMenu').value.toLowerCase() : '';
      const filterDate = document.getElementById('filterTanggalMenu') ? document.getElementById('filterTanggalMenu').value : '';
      
      let filtered = dataMenu.filter(m => {
          const matchName = m.nama ? m.nama.toLowerCase().includes(query) : false;
          const matchTanggal = m.tanggal ? m.tanggal.includes(query) : false;
          const matchBuah = m.buah ? m.buah.toLowerCase().includes(query) : false;
          const matchCombined = matchName || matchTanggal || matchBuah;
          
          const matchDate = filterDate ? (m.tanggal && m.tanggal.substring(0, 10) === filterDate) : true;
          return matchCombined && matchDate;
      });
      
      // Sort by date descending safely
      filtered.sort((a,b) => new Date(b.tanggal||0) - new Date(a.tanggal||0));
      
      if (filtered.length === 0) {
          renderEmptyState('tbody-menu', 'empty-menu', false); return;
      }
      renderEmptyState('tbody-menu', 'empty-menu', true);

      filtered.forEach((item, idx) => {
          const isStandardMet = item.kalori >= 500 && item.protein >= 15;
          const hariName = getHariName(item.tanggal);
          const formattedDate = formatTanggalIndo(item.tanggal);
          const accentColor = getCardAccent(hariName);
          
          const card = document.createElement('div');
          card.className = `bg-white rounded-2xl shadow-md border-t-4 ${accentColor} p-5 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 fade-in-up flex flex-col h-full relative group overflow-hidden`;
          card.setAttribute("style", `animation-delay: ${idx * 30}ms;`);
          
          card.innerHTML = `
             <div class="flex justify-between items-start mb-4 relative z-10">
                 <div>
                     <span class="px-2.5 py-1 inline-flex text-xs font-bold rounded-lg ${getHariColor(hariName)} mb-2 shadow-sm uppercase tracking-wider backdrop-blur-sm bg-opacity-80">
                        ${hariName}, ${formattedDate}
                     </span>
                     <h4 class="text-xl font-extrabold text-gray-900 leading-tight mb-1 group-hover:text-indigo-600 transition-colors drop-shadow-sm">${item.nama}</h4>
                 </div>
                 <!-- Edit/Delete Actions -->
                 <div class="flex space-x-1 opacity-100 md:opacity-0 group-hover:opacity-100 transition-opacity bg-white/90 backdrop-blur-sm rounded-lg p-1 shadow-sm border border-gray-100/50">
                     <button onclick="editMenu('${item.id}')" class="p-1.5 text-indigo-500 hover:text-white hover:bg-indigo-500 rounded-md transition-all" title="Edit Menu">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                     </button>
                     <button onclick="hapusMenu('${item.id}')" class="p-1.5 text-red-500 hover:text-white hover:bg-red-500 rounded-md transition-all" title="Hapus Menu">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                     </button>
                 </div>
             </div>
             
             <!-- Nutritional Stats Minimal with Hover FX & Icons -->
             <div class="grid grid-cols-2 lg:grid-cols-4 gap-2 mb-4 bg-gray-50/50 rounded-xl p-2 md:p-3 border border-gray-100/50 relative z-10 transition-transform duration-300 group-hover:-translate-y-1 group-hover:shadow-md backdrop-blur-sm bg-white/40">
                 <div class="text-center p-2 rounded-lg bg-white bg-opacity-90 shadow-sm border border-orange-100 hover:border-orange-300 transition-all hover:shadow-orange-100/50 hover:shadow-lg">
                     <span class="flex items-center justify-center text-[9px] md:text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-0.5">
                        <svg class="w-3 h-3 mr-1 text-orange-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/></svg>
                        Kalori
                     </span>
                     <span class="text-xs md:text-sm font-black ${item.kalori < 500 ? 'text-red-500' : 'text-orange-600'}">${item.kalori} <span class="text-[9px] font-medium text-gray-400">kcal</span></span>
                 </div>
                 <div class="text-center p-2 rounded-lg bg-white bg-opacity-90 shadow-sm border border-blue-100 hover:border-blue-300 transition-all hover:shadow-blue-100/50 hover:shadow-lg">
                     <span class="flex items-center justify-center text-[9px] md:text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-0.5">
                        <svg class="w-3 h-3 mr-1 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"/></svg>
                        Protein
                     </span>
                     <span class="text-xs md:text-sm font-black ${item.protein < 15 ? 'text-red-500' : 'text-blue-600'}">${item.protein} <span class="text-[9px] font-medium text-gray-400">g</span></span>
                 </div>
                 <div class="text-center p-2 rounded-lg bg-white bg-opacity-90 shadow-sm border border-yellow-100 hover:border-yellow-300 transition-all hover:shadow-yellow-100/50 hover:shadow-lg">
                     <span class="flex items-center justify-center text-[9px] md:text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-0.5">
                        <svg class="w-3 h-3 mr-1 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1.323l3.954 1.582 1.599-.8a1 1 0 01.894 1.79l-1.233.616 1.738 5.42a1 1 0 01-.285 1.05A3.989 3.989 0 0115 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.715-5.349L11 6.477V16h2a1 1 0 110 2H7a1 1 0 110-2h2V6.477L6.237 7.582l1.715 5.349a1 1 0 01-.285 1.05A3.989 3.989 0 015 15a3.989 3.989 0 01-2.667-1.019 1 1 0 01-.285-1.05l1.738-5.42-1.233-.617a1 1 0 01.894-1.788l1.599.799L9 4.323V3a1 1 0 011-1z" clip-rule="evenodd"/></svg>
                        Karbo
                     </span>
                     <span class="text-xs md:text-sm font-black text-amber-600">${item.karbo} <span class="text-[9px] font-medium text-gray-400">g</span></span>
                 </div>
                 <div class="text-center p-2 rounded-lg bg-white bg-opacity-90 shadow-sm border border-purple-100 hover:border-purple-300 transition-all hover:shadow-purple-100/50 hover:shadow-lg">
                     <span class="flex items-center justify-center text-[9px] md:text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-0.5">
                        <svg class="w-3 h-3 mr-1 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                        Lemak
                     </span>
                     <span class="text-xs md:text-sm font-black text-purple-600">${item.lemak} <span class="text-[9px] font-medium text-gray-400">g</span></span>
                 </div>
             </div>
             
             <div class="flex-1 text-sm text-gray-600 relative z-10 mb-2">
                 ${item.buah ? `<p class="mb-3 font-semibold text-teal-800 bg-teal-50/80 backdrop-blur-sm p-2.5 rounded-xl border border-teal-100/50 shadow-sm flex items-center"><svg class="w-4 h-4 mr-2 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg> <span class="tracking-wide">Buah: ${item.buah}</span></p>` : ''}
                 <p class="mb-3 leading-relaxed text-gray-700">${item.keterangan || 'Tidak ada keterangan tambahan.'}</p>
                 ${item.vitamin ? `<div class="inline-flex items-center text-xs font-bold text-rose-600 bg-rose-50 px-3 py-1.5 rounded-full border border-rose-100 shadow-sm mt-1 transition-transform hover:scale-105"><svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg> ${item.vitamin}</div>` : ''}
             </div>
             
             <!-- Decorative animated dynamic background component -->
             <div class="absolute -bottom-10 -right-10 w-40 h-40 ${getBgGlow(hariName)} rounded-full mix-blend-multiply filter blur-3xl opacity-30 z-0 transition-all duration-500 group-hover:scale-150 group-hover:opacity-50 pointer-events-none"></div>
             <div class="absolute -top-10 -left-10 w-32 h-32 ${getBgGlowReverse(hariName)} rounded-full mix-blend-multiply filter blur-3xl opacity-20 z-0 transition-all duration-500 group-hover:scale-150 group-hover:opacity-40 pointer-events-none"></div>
          `;
          tbody.appendChild(card);
      });
  }

  function getCardAccent(hari) {
      const accents = {
          'Senin': 'border-blue-500',
          'Selasa': 'border-emerald-500',
          'Rabu': 'border-amber-500',
          'Kamis': 'border-purple-500',
          'Jumat': 'border-rose-500',
          'Sabtu': 'border-teal-500',
          'Minggu': 'border-orange-500'
      };
      return accents[hari] || 'border-gray-300';
  }

  function getBgGlow(hari) {
      const glows = {
          'Senin': 'bg-blue-400',
          'Selasa': 'bg-emerald-400',
          'Rabu': 'bg-amber-400',
          'Kamis': 'bg-purple-400',
          'Jumat': 'bg-rose-400',
          'Sabtu': 'bg-teal-400',
          'Minggu': 'bg-orange-400'
      };
      return glows[hari] || 'bg-indigo-300';
  }

  function getBgGlowReverse(hari) {
      const glows = {
          'Senin': 'bg-cyan-300',
          'Selasa': 'bg-teal-300',
          'Rabu': 'bg-yellow-300',
          'Kamis': 'bg-fuchsia-300',
          'Jumat': 'bg-pink-300',
          'Sabtu': 'bg-emerald-300',
          'Minggu': 'bg-red-300'
      };
      return glows[hari] || 'bg-purple-300';
  }

  function getHariColor(hari) {
      const colors = {
          'Senin': 'bg-blue-100 text-blue-800 border-blue-200',
          'Selasa': 'bg-emerald-100 text-emerald-800 border-emerald-200',
          'Rabu': 'bg-amber-100 text-amber-800 border-amber-200',
          'Kamis': 'bg-purple-100 text-purple-800 border-purple-200',
          'Jumat': 'bg-rose-100 text-rose-800 border-rose-200',
          'Sabtu': 'bg-teal-100 text-teal-800 border-teal-200',
          'Minggu': 'bg-orange-100 text-orange-800 border-orange-200'
      };
      return colors[hari] || 'bg-gray-100 text-gray-800 border-gray-200';
  }

  function openModalMenu() {
      document.getElementById('form-menu').reset();
      document.getElementById('menu-id').value = '';
      
      // Select today by default
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('menu-tanggal').value = today;
      
      document.getElementById('modal-menu').classList.remove('hidden');
  }

  function editMenu(id) {
      const item = dataMenu.find(d => d.id == id);
      if(!item) return;
      document.getElementById('menu-id').value = item.id;
      
      // Format to YYYY-MM-DD for date input
      let tgl = '';
      if(item.tanggal) {
          try {
              tgl = new Date(item.tanggal).toISOString().split('T')[0];
          } catch(e) { tgl = item.tanggal; } // fallback jika string sudah format itu
      }
      
      document.getElementById('menu-tanggal').value = tgl;
      document.getElementById('menu-nama').value = item.nama;
      document.getElementById('menu-buah').value = item.buah || '';
      document.getElementById('menu-kalori').value = item.kalori;
      document.getElementById('menu-protein').value = item.protein;
      document.getElementById('menu-karbo').value = item.karbo;
      document.getElementById('menu-lemak').value = item.lemak;
      document.getElementById('menu-vitamin').value = item.vitamin;
      document.getElementById('menu-keterangan').value = item.keterangan;
      document.getElementById('modal-menu').classList.remove('hidden');
  }

  function saveMenu(e) {
      e.preventDefault();
      const form = document.getElementById('form-menu');
      const btn = document.getElementById('btn-save-menu');
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Menyimpan...';
      btn.disabled = true;

      const data = {
          id: document.getElementById('menu-id').value,
          tanggal: form.tanggal.value,
          nama: form.nama.value,
          buah: form.buah.value,
          kalori: form.kalori.value,
          protein: form.protein.value,
          karbo: form.karbo.value,
          lemak: form.lemak.value,
          vitamin: form.vitamin.value,
          keterangan: form.keterangan.value
      };

      fetch('api.php?action=saveMenu', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(res => {
          btn.innerHTML = originalText;
          btn.disabled = false;
          if(res.status === 'success') {
              showToast(res.message, 'success');
              closeModal('modal-menu');
              loadDataMenu();
          } else {
              showToast(res.message, 'error');
          }
      })
      .catch(err => {
          btn.innerHTML = originalText;
          btn.disabled = false;
          showToast("Terjadi kesalahan koneksi", "error");
      });
  }

  function hapusMenu(id) {
      if(confirm('Yakin ingin menghapus menu ini?')) {
          showToast('Menghapus menu...', 'info');
          fetch(`api.php?action=deleteMenu&id=${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') { 
                    showToast(res.message, 'success'); 
                    loadDataMenu(); 
                } else {
                    showToast(res.message, 'error');
                }
            })
            .catch(err => {
                showToast("Gagal menghapus menu", "error");
            });
      }
  }

  function exportMenuPDF() {
      const filterDate = document.getElementById('filterTanggalMenu') ? document.getElementById('filterTanggalMenu').value : '';
      const searchQ   = (document.getElementById('searchMenu') ? document.getElementById('searchMenu').value : '').toLowerCase();

      if (!dataMenu || dataMenu.length === 0) {
          showToast('Tidak ada data menu untuk diekspor', 'warning');
          return;
      }

      // Apply same filter as what's currently visible
      let filtered = dataMenu.filter(m => {
          const matchName    = m.nama    ? m.nama.toLowerCase().includes(searchQ)   : false;
          const matchTanggal = m.tanggal ? m.tanggal.includes(searchQ)              : false;
          const matchBuah    = m.buah    ? m.buah.toLowerCase().includes(searchQ)   : false;
          const matchSearch  = searchQ   ? (matchName || matchTanggal || matchBuah) : true;
          const matchDate    = filterDate ? (m.tanggal && m.tanggal.substring(0,10) === filterDate) : true;
          return matchSearch && matchDate;
      });
      filtered.sort((a,b) => new Date(b.tanggal||0) - new Date(a.tanggal||0));

      if (filtered.length === 0) {
          showToast('Tidak ada data menu untuk diekspor', 'warning');
          return;
      }

      showToast('Membuka jendela cetak...', 'info');

      const titleStr  = filterDate ? 'Katalog Menu — ' + formatTanggalIndo(filterDate) : 'Katalog Menu Makanan';
      const printDate = formatTanggalIndo(new Date().toISOString().split('T')[0]);

      // ── Color per day ─────────────────────────────────────────────────────
      const accentMap = {
          'Senin':'#3b82f6','Selasa':'#10b981','Rabu':'#f59e0b',
          'Kamis':'#8b5cf6','Jumat':'#f43f5e','Sabtu':'#14b8a6','Minggu':'#f97316'
      };

      // ── Build one card TD (compact, TABLE-based for 1-page print) ──────────
      function buildCardTD(item) {
          if (!item) {
              return `<td style="width:50%;padding:4px;vertical-align:top;"></td>`;
          }
          const hari   = getHariName(item.tanggal);
          const tgl    = formatTanggalIndo(item.tanggal);
          const accent = accentMap[hari] || '#6366f1';
          const kalOK  = Number(item.kalori)  >= 500;
          const proOK  = Number(item.protein) >= 15;

          return `
          <td style="width:50%;padding:4px;vertical-align:top;">
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;border:1px solid #e5e7eb;border-top:3px solid ${accent};border-radius:8px;background:#fff;font-family:Arial,sans-serif;">
              <tr>
                <td style="padding:8px 10px 4px 10px;">
                  <div style="background:${accent}18;color:${accent};border:1px solid ${accent}38;border-radius:5px;padding:1px 6px;font-size:8px;font-weight:bold;text-transform:uppercase;display:inline-block;margin-bottom:3px;">${hari}, ${tgl}</div><br>
                  <span style="font-size:11px;font-weight:900;color:#111827;line-height:1.2;">${item.nama || '-'}</span>
                </td>
              </tr>
              <tr>
                <td style="padding:0 6px 5px 6px;">
                  <table width="100%" cellpadding="2" cellspacing="2" style="border-collapse:separate;background:#f9fafb;border-radius:6px;">
                    <tr>
                      <td style="text-align:center;background:#fff;border:1px solid #fed7aa;border-radius:5px;padding:3px 2px;">
                        <div style="font-size:7px;font-weight:bold;color:#6b7280;text-transform:uppercase;">Kalori</div>
                        <div style="font-size:11px;font-weight:900;color:${kalOK?'#ea580c':'#ef4444'};">${item.kalori||0}</div>
                        <div style="font-size:7px;color:#9ca3af;">kkal</div>
                      </td>
                      <td style="text-align:center;background:#fff;border:1px solid #bfdbfe;border-radius:5px;padding:3px 2px;">
                        <div style="font-size:7px;font-weight:bold;color:#6b7280;text-transform:uppercase;">Protein</div>
                        <div style="font-size:11px;font-weight:900;color:${proOK?'#2563eb':'#ef4444'};">${item.protein||0}</div>
                        <div style="font-size:7px;color:#9ca3af;">gram</div>
                      </td>
                      <td style="text-align:center;background:#fff;border:1px solid #fef08a;border-radius:5px;padding:3px 2px;">
                        <div style="font-size:7px;font-weight:bold;color:#6b7280;text-transform:uppercase;">Karbo</div>
                        <div style="font-size:11px;font-weight:900;color:#d97706;">${item.karbo||0}</div>
                        <div style="font-size:7px;color:#9ca3af;">gram</div>
                      </td>
                      <td style="text-align:center;background:#fff;border:1px solid #e9d5ff;border-radius:5px;padding:3px 2px;">
                        <div style="font-size:7px;font-weight:bold;color:#6b7280;text-transform:uppercase;">Lemak</div>
                        <div style="font-size:11px;font-weight:900;color:#7c3aed;">${item.lemak||0}</div>
                        <div style="font-size:7px;color:#9ca3af;">gram</div>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
              ${item.buah ? `<tr><td style="padding:0 10px 3px 10px;font-size:8px;color:#0f766e;font-weight:bold;">Buah: ${item.buah}</td></tr>` : ''}
              ${item.keterangan ? `<tr><td style="padding:2px 10px 3px 10px;font-size:8px;color:#374151;line-height:1.4;">${item.keterangan}</td></tr>` : ''}
              ${item.vitamin ? `<tr><td style="padding:0 10px 6px 10px;font-size:8px;color:#be123c;font-weight:bold;">Vitamin: ${item.vitamin}</td></tr>` : ''}
            </table>
          </td>`;
      }

      // ── Build ALL menus in ONE page (2-column rows) ──────────────────────
      // Pair items into rows of 2
      const rows = [];
      for (let i = 0; i < filtered.length; i += 2) {
          rows.push([filtered[i], filtered[i+1] || null]);
      }

      const bodyHTML = `
      <div id="page-wrap" class="page-wrap" style="padding:14px 16px;background:#fff;box-sizing:border-box;">
        <!-- Header -->
        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:12px;border-bottom:2px solid #e5e7eb;">
          <tr>
            <td style="text-align:center;padding-bottom:10px;">
              <div style="font-size:9px;font-weight:bold;color:#6366f1;letter-spacing:2px;text-transform:uppercase;">SPPG MUTIH KULON</div>
              <div style="font-size:15px;font-weight:900;color:#111827;margin-top:2px;">${titleStr}</div>
            </td>
          </tr>
        </table>
        <!-- All rows -->
        ${rows.map(([a,b]) => `
        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-bottom:8px;">
          <tr>${buildCardTD(a)}${buildCardTD(b)}</tr>
        </table>`).join('')}
        <!-- Footer -->
        <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin-top:8px;border-top:1px solid #f3f4f6;">
          <tr>
            <td style="padding-top:5px;text-align:right;font-size:8px;color:#9ca3af;">
              Dicetak: ${printDate} &nbsp;|&nbsp; Total menu: ${filtered.length}
            </td>
          </tr>
        </table>
      </div>`;

      // ── Open print window ─────────────────────────────────────────────────
      const printWin = window.open('', '_blank', 'width=900,height=700');
      if (!printWin) {
          showToast('Popup diblokir browser. Izinkan popup dan coba lagi.', 'error');
          return;
      }

      printWin.document.write(`<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Menu Makanan - SPPG Mutih Kulon</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: Arial, sans-serif; background: #f3f4f6; color: #111; margin: 0; padding: 0; }
    /* Fit everything on ONE A4 page */
    @page { size: A4 portrait; margin: 5mm; }
    @media print {
      .no-print { display: none !important; }
      body { background:#fff; margin: 0; padding: 0; }
    }
    .no-print {
      position: fixed; top: 12px; right: 12px; z-index: 9999;
      display: flex; gap: 8px;
      background: rgba(255,255,255,0.95);
      border-radius: 12px; padding: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .btn-print {
      background: #6366f1; color: #fff; border: none; border-radius: 8px;
      padding: 10px 22px; font-size: 14px; font-weight: bold; cursor: pointer;
    }
    .btn-hint {
      background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;
      border-radius: 8px; padding: 10px 14px; font-size: 12px; font-weight: 600;
    }
    .btn-close {
      background: #e5e7eb; color: #374151; border: none; border-radius: 8px;
      padding: 10px 16px; font-size: 14px; cursor: pointer;
    }
    .page-wrap { background: #fff; width: 100%; transform-origin: top left; }
  </style>
</head>
<body>
  <div class="no-print">
    <button class="btn-print" onclick="window.print()">&#128438; Cetak / Simpan PDF</button>
    <button class="btn-close" onclick="window.close()">Tutup</button>
  </div>
  ${bodyHTML}
</body>
</html>`);

      printWin.document.close();
      // Auto-trigger print after fonts/content loads
      printWin.onload = () => {
          setTimeout(() => {
              const doc = printWin.document;
              const wrap = doc.getElementById('page-wrap');
              if (wrap) {
                  const contentHeight = wrap.offsetHeight;
                  // A4 height in px at 96dpi is ~1122px. With 5mm margin top/bottom it's ~1084px.
                  const pageHeight = 1050; 
                  if (contentHeight > pageHeight) {
                      const scale = pageHeight / contentHeight;
                      wrap.style.transform = `scale(${scale})`;
                      wrap.style.width = `${100 / scale}%`;
                  }
              }
              printWin.print();
          }, 300);
      };
  }

  // ==========================================
  // CRUD BAHAN & TABS
  // ==========================================
  let currentTabBahan = 'basah';

  function switchTabBahan(tab) {
      currentTabBahan = tab;
      
      const tabB = document.getElementById('tab-basah');
      const tabK = document.getElementById('tab-kering');
      
      if(tab === 'basah') {
         tabB.className = "tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-amber-500 text-amber-600 transition-colors flex items-center";
         tabK.className = "tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors flex items-center";
      } else {
         tabK.className = "tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-amber-500 text-amber-600 transition-colors flex items-center";
         tabB.className = "tab-btn whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 transition-colors flex items-center";
      }
      
      renderTableBahan();
  }

  function loadDataBahan() {
      document.getElementById('loading-bahan').classList.remove('hidden');
      if(typeof google !== 'undefined') {
          google.script.run
            .withSuccessHandler(data => {
                dataBahan = data.data ? data.data.map(item => ({
                    id: item.ID || item.id,
                    nama: item.NamaBahan || item.nama_bahan || item.nama,
                    kategori: item.Kategori || item.kategori,
                    stok: item.Stok || item.stok,
                    satuan: item.Satuan || item.satuan,
                    updated_at: item.UpdatedAt || item.updated_at
                })) : [];
                renderTableBahan();
                document.getElementById('loading-bahan').classList.add('hidden');
            }).getBahan();
      } else {
          // Local Node API fetching
          fetch('api.php?action=getBahan')
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    // Parse exact payload response
                    dataBahan = res.data;
                } else {
                    dataBahan = [];
                    showToast('Gagal memuat bahan: ' + res.message, 'error');
                }
                renderTableBahan();
                document.getElementById('loading-bahan').classList.add('hidden');
            })
            .catch(err => {
                console.error("Fetch Bahan Error:", err);
                showToast('Error parsing bahan: ' + err.message, 'error');
                dataBahan = [];
                renderTableBahan();
                document.getElementById('loading-bahan').classList.add('hidden');
            });
      }
  }

  function renderTableBahan() {
      const tbody = document.getElementById('tbody-bahan');
      if(!tbody) return;
      tbody.innerHTML = '';
      
      const q = document.getElementById('searchBahan') ? document.getElementById('searchBahan').value.toLowerCase() : '';
      const filterStart = document.getElementById('filterStartDateBahan') ? document.getElementById('filterStartDateBahan').value : '';
      const filterEnd = document.getElementById('filterEndDateBahan') ? document.getElementById('filterEndDateBahan').value : '';
      
      const categoryMatch = currentTabBahan === 'basah' ? 'Bahan Basah' : 'Bahan Kering';
      
      if (!Array.isArray(dataBahan)) dataBahan = [];
      const filtered = dataBahan.filter(b => {
          // Robust checking in case data mapping casing changes
          const kat = b.kategori ? b.kategori.trim().toLowerCase() : '';
          const matchCat = kat === categoryMatch.toLowerCase();
          
          const matchQuery = (b.nama||'').toLowerCase().includes(q) || (b.id||'').toString().toLowerCase().includes(q);
          
          let matchDate = true;
          if (b.updated_at) { // Use updated_at since it matches DB response
              if (filterStart && b.updated_at < filterStart) matchDate = false;
              if (filterEnd && b.updated_at > filterEnd) matchDate = false;
          } else if (filterStart || filterEnd) {
              matchDate = false; 
          }
          
          return matchCat && matchQuery && matchDate;
      });
      
      if (filtered.length === 0) {
          renderEmptyState('table-bahan', 'empty-bahan', false); return;
      }
      renderEmptyState('table-bahan', 'empty-bahan', true);

      filtered.forEach((item, idx) => {
          const stokNum = parseFloat(item.stok) || 0;
          const isLowStock = stokNum < 10;
          const trClass = isLowStock ? 'bg-red-50/70 hover:bg-red-50 transition-colors' : 'hover:bg-amber-50/50 transition-colors';
          const textClass = isLowStock ? 'text-red-700 font-bold' : 'text-gray-900';
          
          const tr = document.createElement('tr');
          tr.className = `${trClass} fade-in-up`;
          tr.setAttribute("style", `animation-delay: ${idx * 30}ms;`);
          
          tr.innerHTML = `
             <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-bold ${textClass}">${item.nama}</div>
                <div class="text-xs text-gray-500">${item.id}</div>
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="inline-flex items-center justify-center px-4 py-1.5 rounded-full ${isLowStock ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800'} font-bold text-sm">
                   ${item.stok} <span class="ml-1 opacity-70 border-l ${isLowStock ? 'border-red-300' : 'border-amber-300'} pl-1 font-normal text-xs uppercase">${item.satuan}</span>
                </div>
                ${isLowStock ? '<div class="text-[10px] text-red-500 mt-1 uppercase tracking-wider font-bold animate-pulse">Low Stock!</div>' : ''}
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-500">
                 ${item.updated_at ? formatTanggalIndo(item.updated_at) : 'Belum Tersedia'}
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button onclick="editBahan('${item.id}')" class="text-amber-600 hover:text-amber-900 mr-2 px-2 py-1 bg-amber-50 rounded-md">Update Stok</button>
                <button onclick="hapusBahan('${item.id}')" class="text-red-600 hover:text-red-900 px-2 py-1 bg-red-50 rounded-md">Hapus</button>
             </td>
          `;
          tbody.appendChild(tr);
      });
  }

  function openModalBahan() {
      document.getElementById('form-bahan').reset();
      document.getElementById('bahan-id').value = '';
      // Default to current tab
      document.getElementById('bahan-kategori').value = currentTabBahan === 'basah' ? 'Bahan Basah' : 'Bahan Kering';
      document.getElementById('modal-bahan').classList.remove('hidden');
  }

  function editBahan(id) {
      if (!Array.isArray(dataBahan)) return;
      const item = dataBahan.find(d => d.id == id);
      if(!item) return;
      document.getElementById('bahan-id').value = item.id;
      document.getElementById('bahan-nama').value = item.nama;
      document.getElementById('bahan-kategori').value = item.kategori;
      document.getElementById('bahan-satuan').value = item.satuan;
      document.getElementById('bahan-stok').value = item.stok;
      document.getElementById('modal-bahan').classList.remove('hidden');
  }

  function saveBahan(e) {
      e.preventDefault();
      const form = document.getElementById('form-bahan');
      const data = {
          id: document.getElementById('bahan-id').value, nama: form.nama.value, 
          kategori: form.kategori.value, satuan: form.satuan.value,
          stok: form.stok.value
      };
      
      const btn = document.getElementById('btn-save-bahan');
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Menyimpan...'; btn.disabled = true;

      fetch('api.php?action=saveBahan', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(res => {
          btn.innerHTML = originalText; btn.disabled = false;
          if(res.status === 'success') {
              showToast(res.message, 'success');
              closeModal('modal-bahan');
              loadDataBahan();
          } else {
              showToast(res.message, 'error');
          }
      })
      .catch(err => {
          btn.innerHTML = originalText; btn.disabled = false;
          showToast('Terjadi kesalahan koneksi', 'error');
      });
  }

  function hapusBahan(id) {
      if(confirm('Keluarkan bahan ini dari sistem?')) {
          fetch(`api.php?action=deleteBahan&id=${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') { 
                    showToast(res.message, 'success'); 
                    loadDataBahan(); 
                } else {
                    showToast(res.message, 'error');
                }
            })
            .catch(err => {
                showToast("Gagal menghapus data", "error");
            });
      }
  }

  function exportBahanXLSX() {
      if(typeof XLSX === 'undefined') {
          showToast('Library XLSX belum termuat. Silahkan cek koneksi internet.', 'error');
          return;
      }
      
      const q = document.getElementById('searchBahan') ? document.getElementById('searchBahan').value.toLowerCase() : '';
      const filterStart = document.getElementById('filterStartDateBahan') ? document.getElementById('filterStartDateBahan').value : '';
      const filterEnd = document.getElementById('filterEndDateBahan') ? document.getElementById('filterEndDateBahan').value : '';
      
      // Filter list based on current active searches and date range but export BOTH categories
      const exportList = dataBahan.filter(b => {
          const matchQuery = (b.nama||'').toLowerCase().includes(q) || (b.id||'').toLowerCase().includes(q);
          
          let matchDate = true;
          if (b.updatedAt) {
              if (filterStart && b.updatedAt < filterStart) matchDate = false;
              if (filterEnd && b.updatedAt > filterEnd) matchDate = false;
          } else if (filterStart || filterEnd) {
              matchDate = false;
          }
          
          return matchQuery && matchDate;
      });

      if(exportList.length === 0) {
          showToast('Tidak ada data bahan untuk direkap sesuai kriteria/rentang tanggal ini.', 'warning');
          return;
      }
      
      const exportData = exportList.map(b => ({
          'ID Bahan': b.id,
          'Nama Bahan': b.nama,
          'Kategori': b.kategori,
          'Total Stok': b.stok,
          'Satuan': b.satuan,
          'Terakhir Update': b.updatedAt || '-'
      }));
      
      let titleRange = 'Semua_Waktu';
      if (filterStart && filterEnd) titleRange = `${filterStart}_sd_${filterEnd}`;
      else if (filterStart) titleRange = `Mulai_${filterStart}`;
      else if (filterEnd) titleRange = `Hingga_${filterEnd}`;
      
      const ws = XLSX.utils.json_to_sheet(exportData);
      
      // Setup widths
      ws['!cols'] = [ {wch: 10}, {wch: 30}, {wch: 15}, {wch: 15}, {wch: 10}, {wch: 20} ];
      
      const wb = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(wb, ws, "Rekap Bahan");
      
      XLSX.writeFile(wb, `Rekap_Bahan_SPPG_${titleRange}.xlsx`);
  }

  // ==========================================
  // CRUD DISTRIBUSI
  // ==========================================
  
  let dataDistribusi = [];
  
  function loadDataDistribusi() {
      document.getElementById('loading-distribusi').classList.remove('hidden');
      if(typeof google !== 'undefined') {
          google.script.run
            .withSuccessHandler(res => {
                if(res.status === 'success') {
                    dataDistribusi = res.data.distribusi;
                    renderTableDistribusi();
                    populateDistribusiDropdowns({ sekolah: res.data.options.sekolah, menu: res.data.options.menu });
                } else {
                    showToast(res.message, 'error');
                }
                document.getElementById('loading-distribusi').classList.add('hidden');
            }).getDistribusi();
      } else {
          fetch('api.php?action=getDistribusi')
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') {
                    dataDistribusi = res.data.distribusi;
                    renderTableDistribusi();
                    populateDistribusiDropdowns({ sekolah: res.data.options.sekolah, menu: res.data.options.menu });
                } else {
                    showToast(res.message, 'error');
                }
                document.getElementById('loading-distribusi').classList.add('hidden');
            })
            .catch(err => {
                showToast('Gagal memuat distribusi', 'error');
                document.getElementById('loading-distribusi').classList.add('hidden');
            });
      }
  }

  function renderTableDistribusi() {
      const tbody = document.getElementById('tbody-distribusi');
      tbody.innerHTML = '';
      
      const filterTgl = document.getElementById('filterTglDistribusi').value;
      let filtered = dataDistribusi;
      
      if(filterTgl) {
         filtered = dataDistribusi.filter(d => d.TanggalTampil === filterTgl);
      }
      
      if (filtered.length === 0) {
          renderEmptyState('table-distribusi', 'empty-distribusi', false); return;
      }
      renderEmptyState('table-distribusi', 'empty-distribusi', true);

      filtered.forEach((item, idx) => {
          // Store the full item index in dataDistribusi for reliable lookup
          const dataIdx = dataDistribusi.indexOf(item);
          const itemId = (item.id || item.ID || '').toString();
          
          const tr = document.createElement('tr');
          tr.className = "hover:bg-blue-50/50 transition-colors fade-in-up";
          tr.setAttribute("style", `animation-delay: ${idx * 30}ms;`);
          
          tr.innerHTML = `
             <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.TanggalTampil}</td>
             <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">${item.NamaSekolah || '-'}</td>
             <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600">${item.NamaMenu || '-'}</td>
             <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-bold text-gray-900">${item.JumlahPorsi} <span class="text-xs font-normal text-gray-500">Porsi</span></td>
             <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button data-id="${itemId}" data-idx="${dataIdx}" class="btn-edit-distribusi text-blue-600 hover:text-blue-900 px-2 py-1 bg-blue-50 rounded-md mr-2">Edit</button>
                <button data-id="${itemId}" data-idx="${dataIdx}" class="btn-hapus-distribusi text-red-600 hover:text-red-900 px-2 py-1 bg-red-50 rounded-md">Hapus</button>
             </td>
          `;
          
          // Attach event listeners directly to the buttons
          const editBtn = tr.querySelector('.btn-edit-distribusi');
          const hapusBtn = tr.querySelector('.btn-hapus-distribusi');
          
          editBtn.addEventListener('click', function() {
              editDistribusi(itemId, dataIdx);
          });
          hapusBtn.addEventListener('click', function() {
              hapusDistribusi(itemId, dataIdx);
          });
          
          tbody.appendChild(tr);
      });
  }

  function populateDistribusiDropdowns(options) {
      if(!options) return;
      
      const sSelect = document.getElementById('distribusi-sekolahId');
      const mSelect = document.getElementById('distribusi-menuId');
      const lSelect = document.getElementById('lap-sekolah');
      const lMenu = document.getElementById('lap-menu');
      
      // Preserve first option
      sSelect.innerHTML = '<option value="">-- Pilih Sekolah --</option>';
      mSelect.innerHTML = '<option value="">-- Pilih Menu --</option>';
      if(lSelect) lSelect.innerHTML = '<option value="">-- Pilih Sekolah --</option>';
      if(lMenu) lMenu.innerHTML = '<option value="">-- Pilih Menu --</option>';
      
      options.sekolah.forEach(s => {
         const id = s.ID || s.id || '';
         const nama = s.NamaSekolah || s.nama || '';
         const kat = s.Kategori || s.kategori || '';
         const siswa = s.JumlahSiswa || s.siswa || 0;
         
         // store stringified object as data attr to easily retrieve siswa count later
         const optStr = `<option value="${id}" data-siswa="${siswa}">${nama} ${kat ? '('+kat+')' : ''}</option>`;
         sSelect.insertAdjacentHTML('beforeend', optStr);
         if(lSelect) lSelect.insertAdjacentHTML('beforeend', `<option value="${id}" data-nama="${nama}">${nama}</option>`);
      });
      
      options.menu.forEach(m => {
         const id = m.ID || m.id || '';
         const nama = m.NamaMenu || m.nama || '';
         
         // In server API, m.tanggal holds YYYY-MM-DD. In local apps script it's m.Hari. We use formatting logic from formatTanggalIndo and getHariName
         let dateStr = m.tanggal || m.Tanggal || m.Hari || m.hari || '';
         let displayDate = '';
         if (dateStr && dateStr !== 'undefined') {
             const hari = getHariName(dateStr);
             const tglIndo = formatTanggalIndo(dateStr);
             displayDate = `${hari}, ${tglIndo} - `;
         }
         
         const mStr = `<option value="${id}">${displayDate}${nama}</option>`;
         
         mSelect.insertAdjacentHTML('beforeend', mStr);
         if(lMenu) lMenu.insertAdjacentHTML('beforeend', mStr);
      });
  }

  function autoFillPorsiSiswa() {
      const select = document.getElementById('distribusi-sekolahId');
      const selectedOpt = select.options[select.selectedIndex];
      if(selectedOpt && selectedOpt.value) {
          const targetSiswa = selectedOpt.getAttribute('data-siswa');
          document.getElementById('distribusi-porsi').value = targetSiswa;
      } else {
          document.getElementById('distribusi-porsi').value = '';
      }
  }

  function openModalDistribusi() {
      document.getElementById('form-distribusi').reset();
      document.getElementById('distribusi-id').value = '';
      // Set default date today
      document.getElementById('distribusi-tanggal').valueAsDate = new Date();
      document.getElementById('modal-distribusi').classList.remove('hidden');
  }

  function editDistribusi(id, fallbackIdx) {
      let item = dataDistribusi.find(d => (d.id != null && d.id.toString() === id) || (d.ID != null && d.ID.toString() === id));
      // Fallback: use index if ID lookup failed
      if (!item && fallbackIdx !== undefined && dataDistribusi[fallbackIdx]) {
          item = dataDistribusi[fallbackIdx];
      }
      if(!item) {
          showToast('Data distribusi tidak ditemukan.', 'error');
          return;
      }
      document.getElementById('distribusi-id').value = item.id || item.ID || '';
      
      // Ensure date format is YYYY-MM-DD for the input type="date"
      let rawDate = item.tanggal || item.Tanggal || item.TanggalTampil || '';
      if(rawDate && rawDate.includes('T')) {
          rawDate = rawDate.split('T')[0];
      }
      document.getElementById('distribusi-tanggal').value = rawDate;
      
      const sSelect = document.getElementById('distribusi-sekolahId');
      const mSelect = document.getElementById('distribusi-menuId');
      
      const safeSekolahId = (item.sekolah_id || item.SekolahID || '').toString();
      const safeMenuId = (item.menu_id || item.MenuID || '').toString();

      // Set sekolah dropdown
      let matchedS = false;
      for(let opt of sSelect.options) {
          if(opt.value === safeSekolahId || opt.text.trim().includes(safeSekolahId)) {
              opt.selected = true;
              matchedS = true;
              break;
          }
      }
      if(!matchedS) sSelect.selectedIndex = 0;
      
      // Set menu dropdown
      let matchedM = false;
      for(let opt of mSelect.options) {
          if(opt.value === safeMenuId || opt.text.trim().includes(safeMenuId)) {
              opt.selected = true;
              matchedM = true;
              break;
          }
      }
      if(!matchedM) mSelect.selectedIndex = 0;

      document.getElementById('distribusi-porsi').value = item.JumlahPorsi || item.porsi || '';
      document.getElementById('distribusi-modal-title').innerText = 'Edit Distribusi';
      document.getElementById('modal-distribusi').classList.remove('hidden');
  }


  function saveDistribusi(e) {
      e.preventDefault();
      const form = document.getElementById('form-distribusi');
      
      const data = {
          id: document.getElementById('distribusi-id').value,
          tanggal: form.tanggal.value,
          sekolahId: form.sekolahId.value,
          menuId: form.menuId.value,
          porsi: form.porsi.value
      };
      
      const btn = document.getElementById('btn-save-distribusi');
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Menyimpan...'; btn.disabled = true;

      fetch('api.php?action=saveDistribusi', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(res => {
          btn.innerHTML = originalText; btn.disabled = false;
          if(res.status === 'success') {
              showToast(res.message, 'success');
              closeModal('modal-distribusi');
              loadDataDistribusi();
          } else {
              showToast(res.message, 'error');
          }
      })
      .catch(err => {
          btn.innerHTML = originalText; btn.disabled = false;
          showToast('Terjadi kesalahan koneksi', 'error');
      });
  }

  function hapusDistribusi(id) {
      if(confirm('Hapus log distribusi ini?')) {
          fetch(`api.php?action=deleteDistribusi&id=${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') { 
                    showToast(res.message, 'success'); 
                    loadDataDistribusi(); 
                } else {
                    showToast(res.message, 'error');
                }
            })
            .catch(err => {
                showToast("Gagal menghapus data", "error");
            });
      }
  }

  function loadDataLaporan() {
      const btn = document.getElementById('btn-generate-lap');
      if(btn) { btn.innerHTML = 'Memuat Data...'; btn.disabled = true; }
      
      fetch('api.php?action=getDistribusi')
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                populateDistribusiDropdowns({ sekolah: res.data.options.sekolah, menu: res.data.options.menu });
            }
            if(btn) {
                btn.disabled = false;
                btn.innerHTML = `<svg class="w-5 h-5 mr-3 group-hover:animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg> Pratinjau & Cetak Laporan Resmi`;
            }
        })
        .catch(err => {
            if(btn) {
                btn.disabled = false;
                btn.innerHTML = `Gagal Memuat. Coba Lagi`;
            }
        });
  }

  function generateLaporan(e) {
      e.preventDefault();
      const tgl = document.getElementById('lap-tanggal').value;
      const sekId = document.getElementById('lap-sekolah').value;
      const menId = document.getElementById('lap-menu').value;
      const sppg = document.getElementById('lap-sppg').value || '.........................';
      const gizi = document.getElementById('lap-gizi').value || '.........................';
      const penerima = document.getElementById('lap-penerima').value || '.........................';
      const porsi = document.getElementById('lap-porsi').value || '-';
      
      const sekSelect = document.getElementById('lap-sekolah');
      const selectedSekOption = sekSelect.options[sekSelect.selectedIndex];
      const manualSekNama = selectedSekOption ? selectedSekOption.text : sekId;
      
      if (!tgl || !sekId || !menId) {
          showToast('Silahkan lengkapi data penyaluran Laporan', 'error');
          return;
      }
      
      const s = dataSekolah.find(x => x.id === sekId || x.ID === sekId);
      const m = dataMenu.find(x => x.id === menId || x.ID === menId);
      
      const pData = {
          tanggal: tgl,
          sekolah: s ? (s.nama || s.nama_sekolah || s.NamaSekolah) : manualSekNama,
          menu: m ? (m.nama || m.nama_menu || m.NamaMenu) : menId,
          buah: m ? (m.buah || m.Buah || '-') : '-',
          karbohidrat: m ? (m.karbo || m.karbohidrat || m.Karbohidrat || '0') : '0',
          protein: m ? (m.protein || m.Protein || '0') : '0',
          lemak: m ? (m.lemak || m.Lemak || '0') : '0',
          kalori: m ? (m.kalori || m.Kalori || '0') : '0',
          vitamin: m ? (m.vitamin || m.Vitamin || '-') : '-',
          porsi: porsi,
          sppg: sppg,
          gizi: gizi,
          penerima: penerima
      };
      
      const query = new URLSearchParams(pData).toString();
      const url = `Print.php?${query}`;
      window.open(url, '_blank');
  }

  // ==========================================
  // CRUD KARYAWAN
  // ==========================================
  
  let dataKaryawan = [];
  
  function loadDataKaryawan() {
      document.getElementById('loading-karyawan').classList.remove('hidden');
      fetch('api.php?action=getKaryawan')
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                dataKaryawan = res.data;
                renderTableKaryawan();
            } else {
                showToast(res.message, 'error');
            }
            document.getElementById('loading-karyawan').classList.add('hidden');
        })
        .catch(err => {
            showToast("Gagal memuat karyawan", "error");
            document.getElementById('loading-karyawan').classList.add('hidden');
        });
  }

  function renderTableKaryawan() {
      const tbody = document.getElementById('tbody-karyawan');
      tbody.innerHTML = '';
      
      const query = document.getElementById('searchKaryawan').value.toLowerCase();
      const filtered = dataKaryawan.filter(k => 
         k.nama.toLowerCase().includes(query) || k.jabatan.toLowerCase().includes(query)
      );
      
      if (filtered.length === 0) {
          renderEmptyState('table-karyawan', 'empty-karyawan', false); return;
      }
      renderEmptyState('table-karyawan', 'empty-karyawan', true);

      filtered.forEach((item, idx) => {
          const jkDisplay = item.jam_kerja || '-';

          const tr = document.createElement('tr');
          tr.className = "hover:bg-teal-50/50 transition-colors fade-in-up";
          tr.setAttribute("style", `animation-delay: ${idx * 30}ms;`);
          
          tr.innerHTML = `
             <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                   <div class="h-10 w-10 flex-shrink-0 rounded-full bg-teal-100 flex items-center justify-center text-teal-600 font-bold">
                       ${item.nama.charAt(0).toUpperCase()}
                   </div>
                   <div class="ml-4">
                      <div class="text-sm font-bold text-gray-900">${item.nama}</div>
                      <div class="text-xs text-gray-500">ID: ${item.id}</div>
                   </div>
                </div>
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${item.jabatan}</td>
             <td class="px-6 py-4 whitespace-nowrap text-sm text-center text-gray-900 font-mono">${item.nohp}</td>
             <td class="px-6 py-4 whitespace-nowrap text-center">
                 <div class="text-sm text-gray-900 font-semibold">${item.shift || 'Pagi'}</div>
                 <div class="text-xs text-gray-500">${jkDisplay}</div>
             </td>
             <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button onclick="editKaryawan('${item.id}')" class="text-teal-600 hover:text-teal-900 mr-2 px-2 py-1 bg-teal-50 rounded-md">Edit</button>
                <button onclick="hapusKaryawan('${item.id}')" class="text-red-600 hover:text-red-900 px-2 py-1 bg-red-50 rounded-md">Hapus</button>
             </td>
          `;
          tbody.appendChild(tr);
      });
  }

  function openModalKaryawan() {
      document.getElementById('form-karyawan').reset();
      document.getElementById('karyawan-id').value = '';
      document.getElementById('modal-karyawan').classList.remove('hidden');
  }

  function editKaryawan(id) {
      const item = dataKaryawan.find(d => d.id == id);
      if(!item) return;
      document.getElementById('karyawan-id').value = item.id;
      document.getElementById('karyawan-nama').value = item.nama;
      document.getElementById('karyawan-jabatan').value = item.jabatan;
      document.getElementById('karyawan-nohp').value = item.nohp;
      document.getElementById('karyawan-shift').value = item.shift || 'Pagi';
      document.getElementById('karyawan-jamkerja').value = item.jam_kerja || '';
      document.getElementById('modal-karyawan').classList.remove('hidden');
  }

  function saveKaryawan(e) {
      e.preventDefault();
      const form = document.getElementById('form-karyawan');
      const data = {
          id: document.getElementById('karyawan-id').value,
          nama: form.nama.value,
          jabatan: form.jabatan.value,
          nohp: form.nohp.value,
          shift: form.shift.value,
          jam_kerja: form.jam_kerja.value
      };
      
      const btn = document.getElementById('btn-save-karyawan');
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Menyimpan...'; btn.disabled = true;

      fetch('api.php?action=saveKaryawan', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
      })
      .then(res => res.json())
      .then(res => {
          btn.innerHTML = originalText; btn.disabled = false;
          if(res.status === 'success') {
              showToast(res.message, 'success');
              closeModal('modal-karyawan');
              loadDataKaryawan();
          } else {
              showToast(res.message, 'error');
          }
      })
      .catch(err => {
          btn.innerHTML = originalText; btn.disabled = false;
          showToast('Terjadi kesalahan koneksi', 'error');
      });
  }

  function hapusKaryawan(id) {
      if(confirm('Hapus log karyawan ini?')) {
          fetch(`api.php?action=deleteKaryawan&id=${id}`)
            .then(res => res.json())
            .then(res => {
                if(res.status === 'success') { 
                    showToast(res.message, 'success'); 
                    loadDataKaryawan(); 
                } else {
                    showToast(res.message, 'error');
                }
            })
            .catch(err => {
                showToast("Gagal menghapus data", "error");
            });
      }
  }

  function exportKaryawanExcel() {
      if (!dataKaryawan || dataKaryawan.length === 0) {
          showToast('Tidak ada data karyawan untuk diekspor', 'warning');
          return;
      }
      
      showToast('Menyiapkan file Excel...', 'info');
      
      try {
          // Siapkan data untuk SheetJS
          const worksheetData = [];
          
          // Header
          worksheetData.push(['ID Karyawan', 'Nama Lengkap', 'Jabatan / Peran', 'No. HP', 'Shift', 'Jam Kerja']);
          
          // Row data
          dataKaryawan.forEach(item => {
              worksheetData.push([
                  item.id,
                  item.nama,
                  item.jabatan,
                  item.nohp,
                  item.shift || 'Pagi',
                  item.jam_kerja || '07:00 - 15:00'
              ]);
          });
          
          // Buat Worksheet
          const ws = XLSX.utils.aoa_to_sheet(worksheetData);
          
          // Atur lebar kolom (rapi)
          const wscols = [
              {wch: 15}, // ID Karyawan
              {wch: 30}, // Nama
              {wch: 25}, // Jabatan
              {wch: 20}, // No HP
              {wch: 15}, // Shift
              {wch: 20}  // Jam Kerja
          ];
          ws['!cols'] = wscols;
          
          // Styling dasar (Header bold dll di SheetJS CE/Free butuh plugin tambahan, tapi setidaknya data rapi).
          // Buat Workbook
          const wb = XLSX.utils.book_new();
          XLSX.utils.book_append_sheet(wb, ws, "Data Karyawan");
          
          // Konversi dan Unduh
          const fileName = `Data_Karyawan_SPPG_${new Date().getTime()}.xlsx`;
          XLSX.writeFile(wb, fileName);
          
          showToast('File Excel berhasil didownload', 'success');
      } catch (err) {
          console.error(err);
          showToast('Gagal memproses file Excel.', 'error');
      }
  }

  // ==========================================
  // PENGGAJIAN RELAWAN
  // ==========================================
  let gajiState = {};

  function formatRupiah(value) {
      return new Intl.NumberFormat('id-ID').format(value);
  }

  function resetGajiData() {
      if(confirm('Reset semua data kalkulasi gaji ke nilai awal?')) {
          gajiState = {};
          loadDataPenggajian();
      }
  }

  function loadDataPenggajian() {
      const loadingEl = document.getElementById('loading-penggajian');
      if(loadingEl) loadingEl.classList.remove('hidden');
      
      // We fetch Karyawan data for volunteers
      fetch('api.php?action=getKaryawan')
        .then(res => res.json())
        .then(res => {
            if(res.status === 'success') {
                let dataRelawan = res.data;
                
                const tbody = document.getElementById('tbody-penggajian');
                if(!tbody) return;
                tbody.innerHTML = '';
                
                if (!dataRelawan || dataRelawan.length === 0) {
                    renderEmptyState('table-penggajian', 'empty-penggajian', false);
                } else {
                    renderEmptyState('table-penggajian', 'empty-penggajian', true);
                    
                    dataRelawan.forEach(relawan => {
                        // default rate / calculation state
                        if(!gajiState[relawan.id]) {
                            gajiState[relawan.id] = { rate: 50000, days: 6, total: 300000 };
                        }
                        
                        const tr = document.createElement('tr');
                        tr.className = 'hover:bg-emerald-50/50 transition-colors fade-in-up';
                        tr.innerHTML = `
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 flex-shrink-0 rounded-xl bg-gradient-to-br from-emerald-100 to-emerald-200 flex items-center justify-center text-emerald-700 font-black text-sm shadow-sm">
                                        ${relawan.nama.charAt(0).toUpperCase()}
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-900">${relawan.nama}</div>
                                        <div class="text-[10px] text-gray-500 font-medium tracking-tight">ID: ${relawan.id}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-[10px] font-black rounded-lg border bg-slate-50 text-slate-600 border-slate-100 uppercase tracking-wider">
                                    ${relawan.jabatan}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <input type="number" id="rate-${relawan.id}" value="${gajiState[relawan.id].rate}" oninput="updateCalcGaji('${relawan.id}')" class="w-28 text-center border border-gray-200 rounded-lg py-1.5 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 transition-all font-mono font-bold text-emerald-700">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <input type="number" id="days-${relawan.id}" value="${gajiState[relawan.id].days}" oninput="updateCalcGaji('${relawan.id}')" class="w-16 text-center border border-gray-200 rounded-lg py-1.5 text-sm bg-gray-50 focus:bg-white focus:ring-2 focus:ring-emerald-500 transition-all font-bold">
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-gray-900">
                                <div class="text-xs text-gray-500 mb-0.5 font-medium">Total</div>
                                <div class="font-black text-lg text-emerald-600" id="total-${relawan.id}">
                                    Rp ${formatRupiah(gajiState[relawan.id].total)}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button onclick="previewSlip('${relawan.id}', '${relawan.nama.replace(/'/g, "\\'")}', '${relawan.jabatan.replace(/'/g, "\\'")}')" class="text-white hover:text-white bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-xl text-xs font-bold transition-all shadow-sm shadow-emerald-200 hover:shadow-md hover:-translate-y-0.5 inline-flex items-center">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                    Cetak Slip
                                </button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    });
                }
            }
            if(loadingEl) loadingEl.classList.add('hidden');
        })
        .catch(err => {
            console.error(err);
            if(loadingEl) loadingEl.classList.add('hidden');
            showToast('Gagal memuat data relawan', 'error');
        });
  }

  function updateCalcGaji(id) {
      const rate = parseInt(document.getElementById('rate-'+id).value) || 0;
      const days = parseInt(document.getElementById('days-'+id).value) || 0;
      const total = rate * days;
      
      gajiState[id] = { rate, days, total };
      document.getElementById('total-'+id).innerText = 'Rp ' + formatRupiah(total);
  }

  function filterPenggajian() {
      const search = (document.getElementById('searchPenggajian').value || '').toLowerCase();
      const table = document.getElementById('table-penggajian');
      if(!table) return;
      
      const trs = table.getElementsByTagName('tr');
      // start from 1 to skip header
      for (let i = 1; i < trs.length; i++) {
          const tdNama = trs[i].getElementsByTagName('td')[0];
          const tdJab = trs[i].getElementsByTagName('td')[1];
          if (tdNama && tdJab) {
              const txtValue = (tdNama.textContent || tdNama.innerText) + ' ' + (tdJab.textContent || tdJab.innerText);
              if (txtValue.toLowerCase().indexOf(search) > -1) {
                  trs[i].style.display = '';
              } else {
                  trs[i].style.display = 'none';
              }
          }
      }
  }

  function previewSlip(id, nama, jabatan) {
      const state = gajiState[id];
      const d = new Date();
      const dateStr = d.toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'});
      const period = document.getElementById('filterPeriodePenggajian') ? document.getElementById('filterPeriodePenggajian').value : 'Mingguan';
      
      document.getElementById('slip-nama').innerText = nama;
      document.getElementById('slip-jabatan').innerText = jabatan;
      document.getElementById('slip-date').innerText = 'Tanggal: ' + dateStr;
      document.getElementById('slip-periode').innerText = period;
      
      document.getElementById('slip-rate').innerText = 'Rp ' + formatRupiah(state.rate);
      document.getElementById('slip-hari').innerText = state.days;
      document.getElementById('slip-total').innerText = 'Rp ' + formatRupiah(state.total);
      
      document.getElementById('modal-print-slip').classList.remove('hidden');
  }

  function printSlipDirectly() {
      const printContents = document.getElementById('slip-print-area').innerHTML;
      
      const printWindow = window.open('', '_blank', 'width=450,height=600');
      printWindow.document.write('<html><head><title>Cetak Slip Gaji</title>');
      printWindow.document.write('<style>');
      printWindow.document.write('body { font-family: "Courier New", Courier, monospace; margin: 0; padding: 20px; color: #000; display:flex; justify-content:center; align-items:flex-start; }');
      printWindow.document.write('.slip-wrapper { border: 1px dashed #333; padding: 15px; width: 100%; max-width: 320px; background: #fff; }');
      printWindow.document.write('.slip-header { text-align: center; border-bottom: 2px solid #222; padding-bottom: 8px; margin-bottom: 12px; }');
      printWindow.document.write('.slip-header h4 { font-size: 14px; font-weight: bold; margin: 0 0 4px 0; letter-spacing: 0.5px; }');
      printWindow.document.write('.slip-header p { font-size: 10px; margin: 0; }');
      printWindow.document.write('.slip-row { display: flex; justify-content: space-between; margin-bottom: 6px; font-size: 11px; }');
      printWindow.document.write('.slip-row-label { font-weight: 500; }');
      printWindow.document.write('.slip-row-value { font-weight: bold; text-align: right; }');
      printWindow.document.write('.slip-divider { border-top: 1px dashed #666; margin: 8px 0; }');
      printWindow.document.write('.slip-total { font-size: 13px; font-weight: 900; background: #f0f0f0; padding: 4px; display: flex; justify-content: space-between; }');
      printWindow.document.write('.slip-footer { text-align: center; font-size: 9px; margin-top: 15px; font-style: italic; color: #555; }');
      printWindow.document.write('.slip-signature { display: flex; justify-content: space-between; margin-top: 30px; font-size: 10px; text-align: center;}');
      printWindow.document.write('.slip-signature div { width: 45%; }');
      printWindow.document.write('.slip-signature .sign-line { border-bottom: 1px solid #000; margin-top: 40px; }');
      printWindow.document.write('.uppercase { text-transform: uppercase; } .capitalize { text-transform: capitalize; } .mt-2 { margin-top: 10px; } .mb-2 { margin-bottom: 10px; }');
      printWindow.document.write('</style></head><body>');
      
      printWindow.document.write('<div class="slip-wrapper">');
      printWindow.document.write(printContents);
      printWindow.document.write('</div>');
      printWindow.document.write('</body></html>');
      
      printWindow.document.close();
      printWindow.onload = function() {
          printWindow.focus();
          // print on small delay for rendering
          setTimeout(function() { 
              printWindow.print(); 
          }, 300);
      };
  }

  // Hook load data ke navigation
  const originalLoadPage = loadPage;
  loadPage = function(pageId, linkEl) {
      originalLoadPage(pageId, linkEl);
      
      // Force reload to ensure data is always fresh from database
      if(pageId === 'sekolah') loadDataSekolah();
      if(pageId === 'menu') loadDataMenu();
      if(pageId === 'bahan') loadDataBahan();
      if(pageId === 'distribusi') loadDataDistribusi();
      if(pageId === 'karyawan') loadDataKaryawan();
      if(pageId === 'users') {
          // Reset tiap kali buka halaman users: sembunyikan konten, tampilkan PIN
          const overlay = document.getElementById('users-pin-overlay');
          if(overlay) {
              overlay.classList.remove('opacity-0');
              overlay.classList.remove('hidden');
              overlay.style.display = '';
          }
          // Sembunyikan content area dan warning, PIN overlay yg akan tampil
          const contentArea = document.getElementById('users-content-area');
          const lockedWarning = document.getElementById('users-locked-warning');
          if (contentArea) contentArea.classList.add('hidden');
          if (lockedWarning) lockedWarning.classList.add('hidden');
          currentPin = '';
          const pinInput = document.getElementById('pin-input');
          if(pinInput) pinInput.value = '';
          if(typeof updatePinDots === 'function') updatePinDots();
          const err = document.getElementById('pin-error');
          if(err) err.classList.add('hidden');
      }
      if(pageId === 'laporan') loadDataLaporan();
  }

  // ==========================================
  // PIN LOCK LOGIC
  // ==========================================
  const CORRECT_PIN = '122345';
  let currentPin = '';

  function updatePinDots() {
      for(let i=0; i<6; i++) {
          const dot = document.getElementById('dot-'+i);
          if(!dot) continue;
          if(i < currentPin.length) {
              dot.className = 'w-3 h-3 rounded-full border-2 filled transition-all duration-200';
          } else {
              dot.className = 'w-3 h-3 rounded-full border-2 border-gray-300 transition-all duration-200';
          }
      }
  }

  function pinKey(num) {
      if(currentPin.length < 6) {
          currentPin += num;
          const pinInput = document.getElementById('pin-input');
          if (pinInput) pinInput.value = currentPin;
          updatePinDots();
          const err = document.getElementById('pin-error');
          if(err) err.classList.add('hidden');
          if(currentPin.length === 6) {
              submitPin();
          }
      }
  }

  function pinBackspace() {
      if(currentPin.length > 0) {
          currentPin = currentPin.slice(0, -1);
          const pinInput = document.getElementById('pin-input');
          if (pinInput) pinInput.value = currentPin;
          updatePinDots();
          const err = document.getElementById('pin-error');
          if(err) err.classList.add('hidden');
      }
  }

  function onPinInput(el) {
      currentPin = el.value.replace(/[^0-9]/g, '').slice(0,6);
      el.value = currentPin;
      updatePinDots();
      document.getElementById('pin-error').classList.add('hidden');
      if(currentPin.length === 6) {
          submitPin();
      }
  }

  function submitPin() {
      if(currentPin === CORRECT_PIN) {
          const overlay = document.getElementById('users-pin-overlay');
          if (overlay) {
              overlay.classList.add('opacity-0');
              setTimeout(() => {
                  overlay.classList.add('hidden');
                  overlay.style.display = '';
                  // Show users content area, hide locked warning
                  const contentArea = document.getElementById('users-content-area');
                  const lockedWarning = document.getElementById('users-locked-warning');
                  if (contentArea) contentArea.classList.remove('hidden');
                  if (lockedWarning) lockedWarning.classList.add('hidden');
                  loadDataUsers();
              }, 300);
          } else {
              const contentArea = document.getElementById('users-content-area');
              const lockedWarning = document.getElementById('users-locked-warning');
              if (contentArea) contentArea.classList.remove('hidden');
              if (lockedWarning) lockedWarning.classList.add('hidden');
              loadDataUsers();
          }
          currentPin = '';
          if (document.getElementById('pin-input')) document.getElementById('pin-input').value = '';
          updatePinDots();
      } else {
          document.getElementById('pin-error').classList.remove('hidden');
          const overlay = document.getElementById('users-pin-overlay');
          const box = overlay ? overlay.querySelector('.bg-white') : null;
          if(box) {
              box.classList.add('animate-shake');
              setTimeout(() => { box.classList.remove('animate-shake'); }, 500);
          }
          currentPin = '';
          if (document.getElementById('pin-input')) document.getElementById('pin-input').value = '';
          updatePinDots();
      }
  }

  function closePinOverlay() {
      const overlay = document.getElementById('users-pin-overlay');
      if (overlay) {
          overlay.classList.add('opacity-0');
          setTimeout(() => {
              overlay.classList.add('hidden');
              overlay.style.display = '';
          }, 300);
      }
      // Show locked warning, hide content area
      const contentArea = document.getElementById('users-content-area');
      const lockedWarning = document.getElementById('users-locked-warning');
      if (contentArea) contentArea.classList.add('hidden');
      if (lockedWarning) lockedWarning.classList.remove('hidden');
      currentPin = '';
      if (document.getElementById('pin-input')) document.getElementById('pin-input').value = '';
      updatePinDots();
  }

  function showPinOverlay() {
      const overlay = document.getElementById('users-pin-overlay');
      if (overlay) {
          overlay.classList.remove('hidden');
          overlay.classList.remove('opacity-0');
          overlay.style.display = '';
      }
      currentPin = '';
      if (document.getElementById('pin-input')) document.getElementById('pin-input').value = '';
      updatePinDots();
      const err = document.getElementById('pin-error');
      if (err) err.classList.add('hidden');
  }


  // Also add CSS for shake
  const style = document.createElement('style');
  style.innerHTML = `
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      25% { transform: translateX(-5px); }
      75% { transform: translateX(5px); }
    }
    .animate-shake { animation: shake 0.2s ease-in-out 0s 2; }
  `;
  document.head.appendChild(style);
  
  // ==========================================
  // DARK MODE TOGGLE
  // ==========================================
  function initTheme() {
      // Default is LIGHT — only go dark if explicitly saved as dark
      const isDark = localStorage.theme === 'dark';
      if (isDark) {
          document.documentElement.classList.add('dark');
      } else {
          document.documentElement.classList.remove('dark');
          if (!localStorage.theme) localStorage.theme = 'light';
      }
      updateDarkModeIcons();
  }

  function toggleDarkMode() {
      const html = document.documentElement;
      if (html.classList.contains('dark')) {
          html.classList.remove('dark');
          localStorage.theme = 'light';
      } else {
          html.classList.add('dark');
          localStorage.theme = 'dark';
      }
      updateDarkModeIcons();
  }

  function updateDarkModeIcons() {
      const isDark = document.documentElement.classList.contains('dark');
      const sunIcon = document.getElementById('icon-sun');
      const moonIcon = document.getElementById('icon-moon');
      const btn = document.getElementById('dark-mode-toggle');
      if (sunIcon) sunIcon.classList.toggle('hidden', !isDark);
      if (moonIcon) moonIcon.classList.toggle('hidden', isDark);
      if (btn) {
          btn.title = isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode';
          btn.className = btn.className.replace(/bg-\w+-\d+/g, '');
          if (isDark) {
              btn.classList.add('bg-slate-700');
          } else {
              btn.classList.add('bg-gray-100');
          }
      }
  }

  // Initialize Theme on startup
  initTheme();


  // ==========================================
  // USER MANAGEMENT
  // ==========================================
  let dataUsers = [];

  function loadDataUsers() {
      const loader = document.getElementById('loading-users');
      if (loader) {
          loader.classList.remove('hidden');
          loader.style.display = 'flex';
      }
      document.getElementById('table-users').classList.add('hidden');
      document.getElementById('empty-users').classList.add('hidden');

      fetch('api.php?action=getUsers&_t=' + new Date().getTime())
        .then(r => r.text())
        .then(text => {
            if (loader) { loader.classList.add('hidden'); loader.style.display='none'; }
            try {
                const res = JSON.parse(text);
                if (res.status === 'success') {
                    dataUsers = res.data || [];
                    renderTableUsers();
                } else {
                    showToast(res.message || 'Error API User', 'error');
                    renderEmptyState('table-users', 'empty-users', false);
                }
            } catch(e) {
                console.error("Error API response:", text);
                showToast('Gagal memuat data user (Server Error)', 'error');
                renderEmptyState('table-users', 'empty-users', false);
            }
        })
        .catch(() => {
            showToast('Gagal koneksi ke server', 'error');
            if (loader) { loader.classList.add('hidden'); loader.style.display='none'; }
            renderEmptyState('table-users', 'empty-users', false);
        });
  }

  function renderTableUsers() {
      const tbody = document.getElementById('tbody-users');
      tbody.innerHTML = '';
      if (!dataUsers || dataUsers.length === 0) {
          renderEmptyState('table-users', 'empty-users', false); 
          return;
      }
      renderEmptyState('table-users', 'empty-users', true);
      dataUsers.forEach((item, idx) => {
          const tr = document.createElement('tr');
          tr.className = 'hover:bg-slate-50 transition-colors';
          
          const roleColor = item.role === 'Admin' ? 'bg-indigo-50 text-indigo-700 border-indigo-100' : 'bg-slate-50 text-slate-600 border-slate-100';
          
          tr.innerHTML = `
            <td class="px-6 py-4 whitespace-nowrap">
               <div class="flex items-center gap-4">
                  <div class="h-10 w-10 flex-shrink-0 rounded-2xl bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-600 font-black text-sm shadow-sm">
                      ${item.username ? item.username.charAt(0).toUpperCase() : '?'}
                  </div>
                  <div>
                      <div class="text-sm font-bold text-slate-900">${item.username || '-'}</div>
                      <div class="text-[10px] text-slate-400 font-medium tracking-tight">Terdaftar di Sistem</div>
                  </div>
               </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
               <span class="px-3 py-1 inline-flex text-[10px] font-black rounded-lg border ${roleColor} uppercase tracking-wider">
                   ${item.role || 'ADMIN'}
               </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
               <span class="text-xs text-slate-400 font-mono bg-slate-50 px-2 py-1 rounded-md border border-slate-100">${item.id || '-'}</span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
               <div class="flex justify-end gap-2">
                   <button onclick="editUser('${item.id}')" class="p-2 text-indigo-600 hover:text-white hover:bg-indigo-600 border border-indigo-100 hover:border-indigo-600 rounded-xl transition-all shadow-sm" title="Ubah User">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                   </button>
                   <button onclick="hapusUser('${item.id}')" class="p-2 text-red-500 hover:text-white hover:bg-red-500 border border-red-100 hover:border-red-500 rounded-xl transition-all shadow-sm" title="Hapus User">
                       <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                   </button>
               </div>
            </td>
          `;
          tbody.appendChild(tr);
      });
  }

  function openModalUser() {
      document.getElementById('form-user').reset();
      document.getElementById('user-id').value = '';
      document.getElementById('modal-user-title').textContent = 'Tambah User Baru';
      document.getElementById('user-pw-hint').classList.add('hidden');
      document.getElementById('modal-user').classList.remove('hidden');
  }

  function editUser(id) {
      const item = dataUsers.find(u => String(u.id) === String(id));
      if (!item) return;
      document.getElementById('user-id').value = item.id;
      document.getElementById('user-username').value = item.username;
      document.getElementById('user-password').value = '';
      document.getElementById('user-role').value = item.role || 'Admin';
      document.getElementById('modal-user-title').textContent = 'Edit User';
      document.getElementById('user-pw-hint').classList.remove('hidden');
      document.getElementById('modal-user').classList.remove('hidden');
  }

  function saveUser(e) {
      e.preventDefault();
      const data = {
          id: document.getElementById('user-id').value,
          username: document.getElementById('user-username').value.trim(),
          password: document.getElementById('user-password').value,
          role: document.getElementById('user-role').value,
      };
      if (!data.username) { showToast('Username tidak boleh kosong.', 'error'); return; }
      if (!data.id && !data.password) { showToast('Password wajib diisi untuk user baru.', 'error'); return; }

      const btn = document.getElementById('btn-save-user');
      const originalText = btn.innerHTML;
      btn.innerHTML = 'Menyimpan...'; btn.disabled = true;

      fetch('api.php?action=saveUser', {
          method: 'POST',
          headers: {'Content-Type':'application/json'},
          body: JSON.stringify(data)
      })
      .then(r => r.json())
      .then(res => {
          btn.innerHTML = originalText; btn.disabled = false;
          if (res.status === 'success') {
              showToast(res.message, 'success');
              closeModal('modal-user');
              loadDataUsers();
          } else {
              showToast(res.message, 'error');
          }
      })
      .catch(() => {
          btn.innerHTML = originalText; btn.disabled = false;
          showToast('Terjadi kesalahan koneksi', 'error');
      });
  }

  function hapusUser(id) {
      const item = dataUsers.find(u => String(u.id) === String(id));
      if (!confirm(`Hapus user "${item ? item.username : id}"?`)) return;
      
      fetch(`api.php?action=deleteUser&id=${id}`)
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') { 
                showToast(res.message, 'success'); 
                loadDataUsers(); 
            } else {
                showToast(res.message, 'error');
            }
        })
        .catch(() => showToast('Gagal menghapus user.', 'error'));
  }

</script>
