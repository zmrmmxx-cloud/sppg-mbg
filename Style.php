<!-- Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SheetJS (XLSX) -->
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>

<!-- html2pdf.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    --primary-color: #2563eb;
    --bg-main: #f9fafb;
    --bg-card: #ffffff;
    --text-main: #111827;
    --text-muted: #6b7280;
    --border-color: #e5e7eb;
    --sidebar-bg: #ffffff;
  }

  html.dark {
    --bg-main: #0f172a;
    --bg-card: #1e293b;
    --text-main: #f1f5f9;
    --text-muted: #94a3b8;
    --border-color: #334155;
    --sidebar-bg: #1e293b;
  }

  html.dark body { background-color: var(--bg-main) !important; }
  html.dark .bg-white { background-color: var(--bg-card) !important; }
  html.dark .bg-gray-50, html.dark .bg-gray-50\/30 { background-color: #162032 !important; }
  html.dark .bg-gray-100 { background-color: #1e2d3d !important; }
  html.dark .text-gray-900 { color: #f1f5f9 !important; }
  html.dark .text-gray-800 { color: #e2e8f0 !important; }
  html.dark .text-gray-700 { color: #cbd5e1 !important; }
  html.dark .text-gray-600 { color: #94a3b8 !important; }
  html.dark .text-gray-500 { color: #64748b !important; }
  html.dark .border-gray-100 { border-color: #1e3a5f !important; }
  html.dark .border-gray-200 { border-color: #1e3a5f !important; }
  html.dark .shadow-sm, html.dark .shadow { box-shadow: 0 1px 4px #000a !important; }
  html.dark header.sticky { background-color: rgba(15,23,42,0.9) !important; border-bottom-color: #1e3a5f !important; }
  html.dark aside { background-color: var(--sidebar-bg) !important; }
  html.dark .bg-blue-50 { background-color: #172554 !important; }
  html.dark input, html.dark select, html.dark textarea {
    background-color: #0f2235 !important;
    border-color: #1e3a5f !important;
    color: #f1f5f9 !important;
  }
  html.dark .bg-gray-50\/50 { background-color: #0d1f2d !important; }
  html.dark table thead th { background-color: #162032 !important; color: #94a3b8 !important; }
  html.dark tr.hover\:bg-white\/5:hover, html.dark tr:hover { background-color: #1a2d3f !important; }
  html.dark .premium-table tbody tr:nth-child(even) { background-color: #162032 !important; }

  * { transition: background-color 0.3s, border-color 0.3s, color 0.2s; }

  html, body {
    height: 100%;
    margin: 0;
    padding: 0;
  }
  
  body {
    font-family: 'Inter', sans-serif;
    display: flex;
    flex-direction: column;
  }
  
  /* Animations */
  .fade-in {
    animation: fadeIn 0.4s ease-out forwards;
  }
  
  .fade-out {
    animation: fadeOut 0.3s ease-in forwards;
  }
  
  .fade-in-up {
    animation: fadeInUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
  }
  
  @keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
  }
  
  @keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
  }
  
  @keyframes fadeInUp {
    from { 
      opacity: 0;
      transform: translateY(20px);
    }
    to { 
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes fadeInRight {
    from { 
      opacity: 0;
      transform: translateX(20px);
    }
    to { 
      opacity: 1;
      transform: translateX(0);
    }
  }

  .fade-in-right {
      animation: fadeInRight 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
  }

  /* Custom Scrollbar */
  ::-webkit-scrollbar {
    width: 6px;
    height: 6px;
  }
  ::-webkit-scrollbar-track {
    background: transparent; 
  }
  ::-webkit-scrollbar-thumb {
    background: #cbd5e1; 
    border-radius: 10px;
  }
  ::-webkit-scrollbar-thumb:hover {
    background: #94a3b8; 
  }
    /* Custom Transitions for Page Changes */
    .page-content {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Global Header Fix */
    header.sticky {
        margin-left: 0;
        transition: margin-left 0.3s ease;
    }

    /* Premium Laporan Styles */
    .laporan-card {
        background: #ffffff;
        border: 1px solid #f1f5f9;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
        border-radius: 1.5rem;
    }

    .laporan-section-clean {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 1.5rem;
        border-radius: 1rem;
        transition: all 0.2s ease;
    }

    .laporan-section-clean:hover {
        border-color: #cbd5e1;
        background: #f1f5f9;
    }

    .laporan-label-clean {
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    .laporan-input-clean {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        padding: 0.625rem 1rem !important;
        font-size: 0.875rem !important;
        transition: all 0.2s ease !important;
    }

    .laporan-input-clean:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.2) !important;
        background: #ffffff !important;
    }

    /* Table Adjustments */
    .premium-table th {
        letter-spacing: 0.1em;
        font-weight: 800;
        color: #64748b;
    }

    .premium-table tr:hover td {
        background-color: #f8fafc;
    }

    /* Sidebar Active Item Glow */
    .sidebar-link.active {
        box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.15);
        background: linear-gradient(to right, #eff6ff, #f8fafc) !important;
    }

    /* Sidebar Premium Fixes */
    .sidebar-link.active {
        background-color: #eff6ff !important;
        color: #2563eb !important;
        box-shadow: inset -4px 0 0 #2563eb, 0 4px 12px -2px rgba(37, 99, 235, 0.15) !important;
        border-radius: 0 0.75rem 0.75rem 0;
    }

    .sidebar-link:hover:not(.active) {
        background-color: #f8fafc;
        transform: translateX(4px);
    }

    /* Prevent Sidebar Layout Shift */
    #sidebar-container {
        flex-shrink: 0;
        transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @media (min-width: 1024px) {
        .content-area {
            width: calc(100vw - 16rem);
            max-width: calc(100vw - 16rem);
        }
    }

    /* User Management PIN dots */
    #pin-dots span.filled {
        background: #6366f1;
        border-color: #6366f1;
        transform: scale(1.15);
        box-shadow: 0 0 10px rgba(99, 102, 241, 0.3);
    }

    /* Fix Sidebar Layout */
    .sidebar-container {
        min-width: 280px;
        max-width: 280px;
    }
    
    .fade-in-right {
        animation: fadeInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    
    .slide-up {
        animation: slideUp 0.4s ease-out forwards;
    }
    
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Enhanced contrast for Laporan sections */
    .laporan-section-blue {
        background: #f8faff;
        border-color: #dbeafe;
    }
    
    .laporan-section-emerald {
        background: #f0fdf4;
        border-color: #dcfce7;
    }
    
    .laporan-label-blue {
        color: #1e40af;
        border-bottom: 2px solid #bfdbfe;
    }
    
    .laporan-label-emerald {
        color: #065f46;
        border-bottom: 2px solid #bbf7d0;
    }
</style>
