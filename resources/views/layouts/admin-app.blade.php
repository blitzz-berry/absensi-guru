<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

        
        <!-- Material Icons -->
        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            .sidebar {
                width: 250px;
                transition: all 0.3s;
            }

            .main-content {
                margin-left: 250px;
                transition: all 0.3s;
            }
            
            .sidebar-item {
                display: flex;
                align-items: center;
                padding: 12px 16px;
                text-decoration: none;
                color: #6b7280;
                border-radius: 6px;
                margin: 4px 8px;
                transition: all 0.2s;
            }
            .dark .sidebar-item {
                color: #d1d5db;
            }
            
            .sidebar-item:hover {
                background-color: #f3f4f6;
                color: #111827;
            }
            .dark .sidebar-item:hover {
                background-color: #374151;
                color: #f9fafb;
            }
            
            .sidebar-item.active {
                background-color: #dbeafe;
                color: #1d4ed8;
                font-weight: 600;
            }
            .dark .sidebar-item.active {
                background-color: #1e40af;
                color: #eff6ff;
            }
            
            .sidebar-item i {
                margin-right: 12px;
                font-size: 18px;
            }
            
            .top-bar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 16px 24px;
                background-color: white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            
            .live-clock {
                font-weight: 600;
                color: #374151;
            }
            .dark .live-clock {
                color: #d1d5db;
            }
            
            .user-menu {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .user-avatar {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background-color: #e5e7eb;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
                color: #4b5563;
            }
            
            .stat-card {
                border-radius: 8px;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            
            .chart-container {
                position: relative;
                height: 300px;
                width: 100%;
            }
        </style>
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900">
        <div class="flex">
            <!-- Sidebar -->
            <div class="sidebar fixed top-0 left-0 h-screen bg-white shadow-lg z-10 dark:bg-gray-800 dark:border-r dark:border-gray-700">
                <div class="p-5 border-b dark:border-gray-700">
                    <h1 class="text-xl font-bold text-blue-600 dark:text-blue-400">Website Absensi Guru</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Admin Dashboard</p>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('dashboard.admin') }}" class="sidebar-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                        <i class="material-icons">dashboard</i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('admin.data.guru') }}" class="sidebar-item {{ request()->routeIs('admin.data.guru') ? 'active' : '' }}">
                        <i class="material-icons">school</i>
                        <span>Data Guru</span>
                    </a>
                    
                    <a href="{{ route('admin.rekap.absensi') }}" class="sidebar-item {{ request()->routeIs('admin.rekap.absensi') ? 'active' : '' }}">
                        <i class="material-icons">list_alt</i>
                        <span>Rekap Absensi</span>
                    </a>
                    
                    <a href="{{ route('admin.peta.kehadiran') }}" class="sidebar-item {{ request()->routeIs('admin.peta.kehadiran') ? 'active' : '' }}">
                        <i class="material-icons">map</i>
                        <span>Peta Kehadiran</span>
                    </a>
                    
                    <a href="{{ route('admin.pengajuan.izin') }}" class="sidebar-item {{ request()->routeIs('admin.pengajuan.izin') ? 'active' : '' }}">
                        <i class="material-icons">event_note</i>
                        <span>Pengajuan Izin</span>
                    </a>
                    
                    <a href="{{ route('admin.notifikasi') }}" class="sidebar-item {{ request()->routeIs('admin.notifikasi') ? 'active' : '' }}">
                        <i class="material-icons">notifications</i>
                        <span>Notifikasi</span>
                    </a>
                    
                    <a href="{{ route('profile.edit') }}" class="sidebar-item {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                        <i class="material-icons">settings</i>
                        <span>Pengaturan</span>
                    </a>

                    <!-- Logout Form -->
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="sidebar-item w-full text-left">
                            <i class="material-icons">logout</i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="main-content w-full">
                <!-- Top Bar -->
                <div class="top-bar dark:bg-gray-800 dark:border-b dark:border-gray-700">
                    <div>
                        <h2 class="text-lg font-semibold dark:text-gray-200">@yield('title', 'Dashboard Admin')</h2>
                    </div>
                    <div class="live-clock" id="live-clock">{{ now()->format('H:i:s') }}</div>
                    <div class="user-menu">
                        <!-- Theme Switcher Placeholder -->
                        <button id="theme-switcher" class="p-2 rounded-full hover:bg-gray-200 dark:text-gray-300 dark:hover:bg-gray-700">
                            <i class="material-icons">brightness_6</i>
                        </button>

                        <div class="user-avatar dark:bg-gray-700 dark:text-gray-300">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                        <div>
                            <p class="text-sm font-medium dark:text-gray-200">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Admin</p>
                        </div>
                    </div>
                </div>
                
                <!-- Page Content -->
                <main class="p-6">
                    @yield('content')
                </main>
            </div>
        </div>
        
        <script>
            // Update live clock
            function updateClock() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', {hour: '2-digit', minute: '2-digit', second: '2-digit'});
                
                document.getElementById('live-clock').textContent = timeString;
            }
            
            // Update clock every second
            setInterval(updateClock, 1000);
            updateClock(); // Initial call
        </script>
        <script>
            // Theme switcher logic
            const themeSwitcher = document.getElementById('theme-switcher');
            const htmlElement = document.documentElement;

            // Apply theme from localStorage on page load
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                htmlElement.classList.add('dark');
            } else {
                htmlElement.classList.remove('dark');
            }

            themeSwitcher.addEventListener('click', () => {
                htmlElement.classList.toggle('dark');
                // Save preference to localStorage
                if (htmlElement.classList.contains('dark')) {
                    localStorage.setItem('theme', 'dark');
                } else {
                    localStorage.setItem('theme', 'light');
                }
            });
        </script>
    </body>
</html>
