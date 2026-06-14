<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($judul) ? $judul : 'GIS Madrasah' ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Dependencies Peta Leaflet & jQuery -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <!-- MarkerCluster -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css" />
    <script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>
    <!-- ChartJS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        tailwind.config = { 
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        royalBlue: '#2b5797',
                        royalDark: '#1a1a1a',
                        royalGold: '#f0ad4e'
                    },
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'],
                    }
                }
            }
        }
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    <style>
        /* Mengatur font bawaan Tailwind ke Inter-like untuk kesan premium */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');
        
        .dropdown-content {
            visibility: hidden;
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .group:hover .dropdown-content {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
        }

        /* Glassmorphism utility */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
        .dark .glass {
            background: rgba(17, 24, 39, 0.7);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .dark ::-webkit-scrollbar-thumb { background: #475569; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body x-data="{ cmdOpen: false, sidebarOpen: true, isMobile: window.innerWidth < 1024, profileOpen: false }" 
      @keydown.window.ctrl.k.prevent="cmdOpen = true" 
      @keydown.window.meta.k.prevent="cmdOpen = true" 
      @keydown.escape.window="cmdOpen = false" 
      @resize.window="isMobile = window.innerWidth < 1024; if(isMobile) sidebarOpen = false"
      class="bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-gray-200 transition-colors duration-200 h-screen font-sans flex overflow-hidden">

    <!-- Mobile Sidebar Overlay -->
    <div x-show="isMobile && sidebarOpen" 
         @click="sidebarOpen = false"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-gray-900/80 backdrop-blur-sm lg:hidden" style="display: none;"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0 w-72' : '-translate-x-full lg:translate-x-0 lg:w-20'" 
           class="fixed inset-y-0 left-0 z-50 flex flex-col bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 shadow-[4px_0_24px_rgba(0,0,0,0.02)] transition-all duration-300 ease-in-out print:hidden">
        
        <div class="flex items-center justify-between h-[72px] px-4 border-b border-gray-100 dark:border-gray-800 flex-shrink-0">
            <div class="flex items-center gap-3 overflow-hidden cursor-pointer" @click="window.location.href='<?= base_url('dashboard') ?>'">
                <div class="flex-shrink-0 bg-gradient-to-br from-[#2b5797] to-blue-700 p-2 rounded-xl shadow-md shadow-blue-900/20">
                    <!-- Map Icon -->
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div x-show="sidebarOpen" x-transition.opacity.duration.300ms class="whitespace-nowrap">
                    <h1 class="text-base font-black tracking-tight text-gray-900 dark:text-white leading-tight">GIS Madrasah</h1>
                    <p class="text-[10px] font-bold text-[#2b5797] dark:text-blue-400 uppercase tracking-widest leading-none">Pemetaan Lokasi</p>
                </div>
            </div>
            
            <button x-show="isMobile" @click="sidebarOpen = false" class="lg:hidden p-1 text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
            <p x-show="sidebarOpen" class="px-3 mb-2 text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mt-2">Menu Utama</p>

            <a href="<?= base_url('dashboard') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#2b5797] dark:hover:text-blue-400 transition-colors group <?= (current_url() == base_url('dashboard') || current_url() == base_url()) ? 'bg-blue-50 text-[#2b5797] dark:bg-gray-800 dark:text-blue-400' : '' ?>">
                <svg class="w-5 h-5 flex-shrink-0 <?= (current_url() == base_url('dashboard') || current_url() == base_url()) ? 'text-[#2b5797] dark:text-blue-400' : 'text-gray-400' ?> group-hover:text-[#2b5797] dark:group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Dashboard</span>
            </a>

            <a href="<?= base_url('Lokasi/pemetaan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#2b5797] dark:hover:text-blue-400 transition-colors group <?= current_url() == base_url('Lokasi/pemetaan') ? 'bg-blue-50 text-[#2b5797] dark:bg-gray-800 dark:text-blue-400' : '' ?>">
                <svg class="w-5 h-5 flex-shrink-0 <?= current_url() == base_url('Lokasi/pemetaan') ? 'text-[#2b5797] dark:text-blue-400' : 'text-gray-400' ?> group-hover:text-[#2b5797] dark:group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Peta Sebaran</span>
            </a>

            <a href="<?= base_url('Lokasi') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#2b5797] dark:hover:text-blue-400 transition-colors group <?= current_url() == base_url('Lokasi') ? 'bg-blue-50 text-[#2b5797] dark:bg-gray-800 dark:text-blue-400' : '' ?>">
                <svg class="w-5 h-5 flex-shrink-0 <?= current_url() == base_url('Lokasi') ? 'text-[#2b5797] dark:text-blue-400' : 'text-gray-400' ?> group-hover:text-[#2b5797] dark:group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Data Lokasi</span>
            </a>
            
            <!-- Dropdown Pembelajaran GIS (Floating) -->
            <div x-data="{ openHover: false, topPos: 0, leftPos: 0 }" @mouseleave="openHover = false">
                <a href="javascript:void(0)" 
                   @mouseenter="openHover = true; topPos = $el.getBoundingClientRect().top; leftPos = $el.getBoundingClientRect().right"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#2b5797] dark:hover:text-blue-400 transition-colors group">
                    <svg class="w-5 h-5 flex-shrink-0 text-gray-400 group-hover:text-[#2b5797] dark:group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    <span x-show="sidebarOpen" class="whitespace-nowrap flex-1">Pembelajaran GIS</span>
                    <svg x-show="sidebarOpen" class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                
                <!-- Teleport ke body agar tidak terpotong oleh overflow-y-auto sidebar -->
                <template x-teleport="body">
                    <div x-show="openHover" 
                         @mouseenter="openHover = true"
                         @mouseleave="openHover = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-x-[-10px]"
                         x-transition:enter-end="opacity-100 translate-x-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-x-0"
                         x-transition:leave-end="opacity-0 translate-x-[-10px]"
                         class="fixed z-[9999] w-56 bg-white dark:bg-gray-800 rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.15)] dark:shadow-[0_10px_40px_-10px_rgba(0,0,0,0.5)] border border-gray-100 dark:border-gray-700 py-2"
                         :style="`top: ${topPos}px; left: ${leftPos + 8}px;`"
                         style="display: none;">
                        
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-700 mb-1">
                            <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Materi Web GIS</p>
                        </div>
                        
                        <div class="max-h-[60vh] overflow-y-auto scroll-py-1">
                            <a href="<?= base_url('Home/viewMap') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">1. View Map</a>
                            <a href="<?= base_url('Home/baseMap') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">2. Base Map</a>
                            <a href="<?= base_url('Home/marker') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">3. Marker</a>
                            <a href="<?= base_url('Home/circle') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">4. Circle</a>
                            <a href="<?= base_url('Home/polyline') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">5. Polyline</a>
                            <a href="<?= base_url('Home/polygon') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">6. Polygon</a>
                            <a href="<?= base_url('Home/geojson') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">7. GeoJSON</a>
                            <a href="<?= base_url('Home/getcoordinate') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">8. Get Coordinate</a>
                            <a href="<?= base_url('Home/geolocation') ?>" class="block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">9. Geolocation</a>
                        </div>
                    </div>
                </template>
            </div>
            
            <?php if (session()->get('role') == 'admin') : ?>
            <a href="<?= base_url('Lokasi/input') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#2b5797] dark:hover:text-blue-400 transition-colors group <?= current_url() == base_url('Lokasi/input') ? 'bg-blue-50 text-[#2b5797] dark:bg-gray-800 dark:text-blue-400' : '' ?>">
                <svg class="w-5 h-5 flex-shrink-0 <?= current_url() == base_url('Lokasi/input') ? 'text-[#2b5797] dark:text-blue-400' : 'text-gray-400' ?> group-hover:text-[#2b5797] dark:group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Input Lokasi</span>
            </a>

            <a href="<?= base_url('Lokasi/laporan') ?>" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#2b5797] dark:hover:text-blue-400 transition-colors group <?= current_url() == base_url('Lokasi/laporan') ? 'bg-blue-50 text-[#2b5797] dark:bg-gray-800 dark:text-blue-400' : '' ?>">
                <svg class="w-5 h-5 flex-shrink-0 <?= current_url() == base_url('Lokasi/laporan') ? 'text-[#2b5797] dark:text-blue-400' : 'text-gray-400' ?> group-hover:text-[#2b5797] dark:group-hover:text-blue-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span x-show="sidebarOpen" class="whitespace-nowrap">Laporan</span>
            </a>
            <?php endif; ?>

        </nav>

        <div class="border-t border-gray-100 dark:border-gray-800 p-4 flex-shrink-0">
            <div class="flex items-center gap-3 relative group">
                <?php 
                    $sessionName = session()->get('nama') ?? 'Administrator';
                    $sidebarAvatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($sessionName) . '&background=2b5797&color=fff';
                ?>
                <img src="<?= $sidebarAvatarUrl ?>" class="w-10 h-10 rounded-full shadow-sm ring-2 ring-white dark:ring-gray-800 object-cover cursor-pointer" alt="Avatar">
                <div x-show="sidebarOpen" class="flex-1 min-w-0">
                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate"><?= esc($sessionName) ?></p>
                    <p class="text-xs text-gray-500 truncate capitalize"><?= esc(session()->get('role') ?? 'admin') ?></p>
                </div>
                
                <div class="dropdown-content absolute bottom-full left-0 mb-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-100 dark:border-gray-700 py-1 z-50">
                    <a href="<?= base_url('auth/logout') ?>" class="block px-4 py-2 text-sm text-red-600 font-bold hover:bg-red-50 dark:hover:bg-red-900/20 transition">Logout Sistem</a>
                </div>
            </div>
        </div>
    </aside>

    <div :class="sidebarOpen ? 'lg:pl-72' : 'lg:pl-20'" class="flex-1 flex flex-col h-full transition-all duration-300 ease-in-out">
        
        <header class="sticky top-0 z-30 glass px-4 lg:px-6 py-3 print:hidden flex items-center justify-between flex-shrink-0">
            
            <div class="flex items-center">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 dark:text-gray-400 transition focus:outline-none hidden lg:block">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                </button>
                <button @click="sidebarOpen = true" class="p-2 -ml-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 dark:text-gray-400 transition focus:outline-none lg:hidden">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                
                <h1 class="ml-4 text-xl font-bold text-gray-800 dark:text-white hidden md:block"><?= isset($judul) ? $judul : 'GIS Madrasah' ?></h1>
            </div>

            <div class="flex-1 flex justify-end md:justify-center px-4">
                <button @click="cmdOpen = true" class="w-full max-w-lg flex items-center justify-between px-4 py-2.5 bg-white/40 dark:bg-gray-800/40 border border-gray-200/50 dark:border-gray-700/50 rounded-2xl text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 hover:bg-white/60 dark:hover:bg-gray-800/60 transition-all shadow-sm focus:outline-none backdrop-blur-md group hidden sm:flex">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <span>Ketik menu...</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <kbd class="hidden sm:inline-block px-2 py-1 text-[10px] font-bold font-sans bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 rounded-md border border-gray-200 dark:border-gray-600 shadow-sm">Ctrl+K</kbd>
                    </div>
                </button>
                <button @click="cmdOpen = true" class="p-2 rounded-full text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-800 dark:text-gray-400 transition sm:hidden flex ml-auto">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>

            <div class="flex items-center gap-2 lg:gap-5">
                
                <button id="theme-toggle" class="p-2 rounded-full hover:bg-gray-100 dark:hover:bg-gray-800 transition focus:outline-none text-gray-500 dark:text-gray-400 relative">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 100 2h1z"></path></svg>
                </button>

                <div class="hidden md:block w-px h-6 bg-gray-200 dark:bg-gray-700"></div>

                <div class="relative" @click.away="profileOpen = false">
                    <button @click="profileOpen = !profileOpen" class="flex items-center gap-3 focus:outline-none hover:opacity-80 transition-opacity">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-black text-gray-900 dark:text-white leading-none"><?= esc($sessionName) ?></p>
                            <p class="text-[10px] font-bold text-[#2b5797] dark:text-blue-400 mt-1 uppercase tracking-wider capitalize"><?= esc(session()->get('role') ?? 'admin') ?></p>
                        </div>
                        <img src="<?= $sidebarAvatarUrl ?>" class="w-10 h-10 rounded-full shadow-sm ring-2 ring-white dark:ring-gray-800 object-cover" alt="Avatar">
                        <svg :class="{'rotate-180': profileOpen}" class="w-4 h-4 text-gray-400 transition-transform duration-200 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>

                    <div x-show="profileOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="transform opacity-0 scale-95 translate-y-2"
                         x-transition:enter-end="transform opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="transform opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="transform opacity-0 scale-95 translate-y-2"
                         class="absolute right-0 mt-4 w-56 bg-white dark:bg-gray-800 rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.1)] dark:shadow-none border border-gray-100 dark:border-gray-700 py-2 z-50" style="display: none;">
                        
                        <div class="md:hidden px-4 py-3 border-b border-gray-100 dark:border-gray-700 mb-2">
                            <p class="text-sm font-black text-gray-900 dark:text-white truncate"><?= esc($sessionName) ?></p>
                            <p class="text-xs font-bold text-[#2b5797] dark:text-blue-400 mt-0.5 uppercase tracking-wider truncate capitalize"><?= esc(session()->get('role') ?? 'admin') ?></p>
                        </div>
                        <a href="<?= base_url('auth/logout') ?>" class="flex items-center gap-2 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <main id="main-content" class="<?= (isset($page) && $page == 'lokasi/v_pemetaan') ? '' : 'p-6 lg:p-8' ?> flex-1 w-full overflow-y-auto">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="mb-4 rounded-xl bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0"><svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg></div>
                        <div class="ml-3"><p class="text-sm font-medium text-green-800 dark:text-green-200"><?= session()->getFlashdata('success') ?></p></div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="mb-4 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0"><svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg></div>
                        <div class="ml-3"><p class="text-sm font-medium text-red-800 dark:text-red-200"><?= session()->getFlashdata('error') ?></p></div>
                    </div>
                </div>
            <?php endif; ?>

            <?php 
                if (isset($page)) {
                    echo view($page);
                }
            ?>
        </main>

    </div>

    <!-- Command Palette (Ctrl+K) Mock -->
    <div x-show="cmdOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex items-start justify-center pt-16 sm:pt-24"
         style="display: none;">
        
        <div @click="cmdOpen = false" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

        <?php
            // Mengambil data lokasi untuk dimasukkan ke Command Palette
            $db = \Config\Database::connect();
            $allLokasiCmd = $db->table('tbl_lokasi')->select('id_lokasi, nama_lokasi')->get()->getResultArray();
        ?>
        <div x-data="searchApp()" 
             x-init="$watch('cmdOpen', value => { if(value) { setTimeout(() => $refs.searchInput.focus(), 50); fetchResults(); } })"
             @keydown.down.prevent="moveDown()"
             @keydown.up.prevent="moveUp()"
             @keydown.enter.prevent="selectItem()"
             :style="`position: relative; left: ${x}px; top: ${y}px;`"
             class="relative bg-white dark:bg-gray-800 w-full max-w-2xl mx-4 rounded-2xl shadow-2xl overflow-hidden ring-1 ring-black ring-opacity-5 dark:ring-white dark:ring-opacity-10 transform transition-transform"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             @click.away="cmdOpen = false">
            
            <div class="relative border-b border-gray-100 dark:border-gray-700 cursor-move bg-gray-50/50 dark:bg-gray-800/80"
                 @mousedown="dragStart($event)">
                <svg class="pointer-events-none absolute left-4 top-4 h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <input x-ref="searchInput" x-model="query" @input="filterResults" type="text" class="w-full bg-transparent pl-12 pr-4 py-4 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none sm:text-lg cursor-text" placeholder="Cari menu atau lokasi..." role="combobox" aria-expanded="false" aria-controls="options">
                <div class="absolute right-4 top-4 pointer-events-none hidden sm:block">
                    <span class="text-[10px] text-gray-400 font-semibold tracking-widest uppercase">Bisa Diseret</span>
                </div>
            </div>

            <ul class="max-h-[60vh] scroll-py-2 overflow-y-auto p-2 bg-white dark:bg-gray-800" id="options" role="listbox">
                <li x-show="results.length === 0" class="p-4 text-sm text-gray-500 dark:text-gray-400 text-center">
                    Tidak ditemukan hasil.
                </li>
                <template x-for="(item, index) in results" :key="index">
                    <li :id="'option-' + index" 
                        @click="window.location.href = item.url"
                        @mouseenter="selectedIndex = index"
                        :class="{'bg-blue-50 dark:bg-gray-700': selectedIndex === index}"
                        class="cursor-default select-none rounded-xl px-4 py-3 flex items-center gap-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors" role="option">
                        
                        <div class="flex h-10 w-10 flex-none items-center justify-center rounded-lg shadow-sm bg-[#2b5797] text-white"
                             :class="item.type === 'lokasi' ? 'bg-emerald-600' : 'bg-[#2b5797]'">
                            <!-- Ikon dinamis berdasarkan tipe -->
                            <template x-if="item.type !== 'lokasi'">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </template>
                            <template x-if="item.type === 'lokasi'">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            </template>
                        </div>
                        
                        <div class="flex-auto">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white" x-text="item.title"></p>
                            <template x-if="item.type === 'lokasi'">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Data Lokasi (Peta)</p>
                            </template>
                        </div>
                        
                        <template x-if="selectedIndex === index">
                            <span class="ml-3 flex-none text-xs font-semibold text-[#2b5797] dark:text-blue-400 hidden sm:block">Tekan Enter &crarr;</span>
                        </template>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <script>
        function searchApp() {
            return {
                query: '',
                x: 0,
                y: 0,
                startX: 0,
                startY: 0,
                dragging: false,
                allMenus: [
                    { title: 'Dashboard', url: '<?= base_url('dashboard') ?>', type: 'menu' },
                    { title: 'Peta Sebaran', url: '<?= base_url('Lokasi/pemetaan') ?>', type: 'menu' },
                    { title: 'Data Lokasi', url: '<?= base_url('Lokasi') ?>', type: 'menu' }
                    <?php if (session()->get('role') == 'admin') : ?>
                    ,{ title: 'Input Lokasi', url: '<?= base_url('Lokasi/input') ?>', type: 'menu' }
                    ,{ title: 'Laporan', url: '<?= base_url('Lokasi/laporan') ?>', type: 'menu' }
                    <?php endif; ?>
                    <?php foreach($allLokasiCmd as $loc) : ?>
                    ,{ title: '<?= addslashes($loc['nama_lokasi']) ?>', url: '<?= base_url('Lokasi?search='.urlencode($loc['nama_lokasi'])) ?>', type: 'lokasi' }
                    <?php endforeach; ?>
                ],
                results: [],
                selectedIndex: 0,
                
                fetchResults() {
                    this.results = this.allMenus;
                },
                
                filterResults() {
                    if(this.query === '') {
                        this.results = this.allMenus;
                    } else {
                        const q = this.query.toLowerCase();
                        this.results = this.allMenus.filter(i => i.title.toLowerCase().includes(q));
                    }
                    this.selectedIndex = 0;
                },
                
                moveDown() {
                    if (this.selectedIndex < this.results.length - 1) {
                        this.selectedIndex++;
                        this.scrollToSelection();
                    }
                },
                
                moveUp() {
                    if (this.selectedIndex > 0) {
                        this.selectedIndex--;
                        this.scrollToSelection();
                    }
                },
                
                selectItem() {
                    if (this.results.length > 0 && this.results[this.selectedIndex]) {
                        window.location.href = this.results[this.selectedIndex].url;
                    }
                },

                scrollToSelection() {
                    this.$nextTick(() => {
                        const el = document.getElementById('option-' + this.selectedIndex);
                        if (el) {
                            el.scrollIntoView({ block: 'nearest' });
                        }
                    });
                },
                
                dragStart(e) {
                    if (e.target.tagName === 'INPUT') return;
                    this.dragging = true;
                    this.startX = e.clientX - this.x;
                    this.startY = e.clientY - this.y;
                    
                    const moveHandler = (evt) => {
                        if (!this.dragging) return;
                        this.x = evt.clientX - this.startX;
                        this.y = evt.clientY - this.startY;
                    };
                    
                    const upHandler = () => {
                        this.dragging = false;
                        document.removeEventListener('mousemove', moveHandler);
                        document.removeEventListener('mouseup', upHandler);
                    };
                    
                    document.addEventListener('mousemove', moveHandler);
                    document.addEventListener('mouseup', upHandler);
                }
            }
        }
    </script>
    
    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');
        themeToggleBtn.addEventListener('click', function() {
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            if (localStorage.getItem('color-theme')) {
                if (localStorage.getItem('color-theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('color-theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('color-theme', 'dark');
                }
            }
        });
    </script>
</body>
</html>