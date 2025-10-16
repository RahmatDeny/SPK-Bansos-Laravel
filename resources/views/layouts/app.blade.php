<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SPK Bansos Desa') }}</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    <!-- Inline fallback for collapsed sidebar styles in case CDN/cache serves old CSS -->
    <style>
      .sidebar-collapsed{width:5rem}
      @media (min-width:640px){.sidebar-collapsed{width:5rem}}
      .sidebar-collapsed .nav-text{display:none}
      .sidebar-collapsed .nav-section{display:none}
      .sidebar-collapsed .nav-link{width:2.5rem;height:2.5rem;margin-left:auto;margin-right:auto;border-radius:9999px;justify-content:center}
    </style>

    <!-- Scripts -->
    <script src="//unpkg.com/alpinejs" defer></script>
</head>
<body class="font-sans antialiased bg-background-light">
    @auth
    <div x-data="{ sidebarCollapsed: false }" class="min-h-screen flex flex-col sm:flex-row">
        <!-- Sidebar -->
        <aside :class="{ 'sidebar-collapsed': sidebarCollapsed }" class="w-full bg-primary-dark text-white flex-shrink-0 sm:w-64">
            <div class="p-4 flex flex-col h-full">
                <button @click="sidebarCollapsed = !sidebarCollapsed" :aria-label="sidebarCollapsed ? 'Expand sidebar' : 'Collapse sidebar'" class="self-end mb-2 p-2 rounded hover:bg-primary-green focus:outline-none">
                    <svg x-show="!sidebarCollapsed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    <svg x-show="sidebarCollapsed" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </button>
                <div class="text-center mb-10">
                    <a href="{{ route('dashboard') }}">
                        <h1 x-show="!sidebarCollapsed" class="text-2xl font-bold text-white">SPK Bansos Desa</h1>
                        <span x-show="sidebarCollapsed" class="text-xl font-semibold text-white" style="display: none;">SPK</span>
                    </a>
                </div>
                <nav class="flex-grow">
                    <ul>
                        <li class="mb-2">
                            <a href="{{ route('dashboard') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('dashboard') ? 'bg-primary-green' : '' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                <span class="nav-text ml-3">Dashboard</span>
                            </a>
                        </li>

                        @if(Auth::user()->role === 'admin')
                        <li class="nav-section mb-2 mt-4"><span class="block p-2 text-sm text-gray-400">Master Data</span></li>
                        <li class="mb-2"><a href="{{ route('admin.rts.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('admin.rts.*') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg><span class="nav-text ml-3">Manajemen RT</span></a></li>
                        <li class="mb-2"><a href="{{ route('admin.users.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('admin.users.*') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M15 21v-1a6 6 0 00-9-5.197m12 0a12.02 12.02 0 01-3 17.197M12 4.354V1.332a1 1 0 012 0v3.022a1 1 0 01-2 0z"></path></svg><span class="nav-text ml-3">Manajemen Pengguna</span></a></li>
                        <li class="mb-2"><a href="{{ route('admin.penduduks.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('admin.penduduks.*') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0z"></path></svg><span class="nav-text ml-3">Data Penduduk</span></a></li>
                        <li class="mb-2"><a href="{{ route('admin.kriterias.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('admin.kriterias.*') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5V3a2 2 0 012-2h2a2 2 0 012 2v2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg><span class="nav-text ml-3">Data Kriteria</span></a></li>
                        <li class="nav-section mb-2 mt-4"><span class="block p-2 text-sm text-gray-400">Proses</span></li>
                        <li class="mb-2"><a href="{{ route('admin.perhitungan.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('admin.perhitungan.*') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg><span class="nav-text ml-3">Perhitungan SAW</span></a></li>
                        @endif

                        @if(Auth::user()->role === 'perangkat_desa')
                        <li class="mb-2"><a href="{{ route('perangkat.penilaian.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('perangkat.penilaian.*') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg><span class="nav-text ml-3">Penilaian Alternatif</span></a></li>
                        @endif

                        <li class="mb-2"><a href="{{ route('hasil.index') }}" class="nav-link flex items-center p-2 rounded hover:bg-primary-green {{ request()->routeIs('hasil.index') ? 'bg-primary-green' : '' }}"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg><span class="nav-text ml-3">Hasil Perankingan</span></a></li>
                    </ul>
                </nav>
                <div x-show="!sidebarCollapsed" class="pt-4 mt-4 border-t border-gray-700 text-xs text-gray-300 text-center">
                    &copy; 2025 Rahmat Deny Saputra. All rights reserved.
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1">
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">@yield('header')</h2>
                    <div class="flex items-center space-x-4">
                        <!-- Notifikasi Dropdown -->
                        @if (Auth::user()->role === 'admin')
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="relative z-10 block p-2 rounded-full hover:bg-gray-100 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                                @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ $unreadNotificationsCount }}</span>
                                @endif
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl overflow-hidden z-20" style="display: none;">
                                <div class="py-2 px-4 text-sm font-semibold text-gray-700 border-b">Notifikasi</div>
                                <div class="divide-y">
                                    @if(isset($unreadNotifications) && $unreadNotifications->isNotEmpty())
                                        @foreach($unreadNotifications as $notification)
                                        <a href="{{ route('notifications.markAsRead', $notification->id) }}" class="block px-4 py-3 hover:bg-gray-100">
                                            <p class="text-sm text-gray-700">{{ $notification->data['message'] }}</p>
                                            <p class="text-xs text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                        </a>
                                        @endforeach
                                        <a href="{{ route('notifications.markAllAsRead') }}" class="block text-center py-2 text-sm font-medium text-primary-green hover:bg-gray-50">Tandai semua sudah dibaca</a>
                                    @else
                                        <p class="text-center text-gray-500 py-4">Tidak ada notifikasi baru.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- User Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center space-x-2 p-2 rounded-md hover:bg-gray-100 focus:outline-none">
                                <span class="font-medium text-gray-600">{{ Auth::user()->name }}</span>
                                <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20" style="display: none;">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil Saya</a>
                                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</a>
                                <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    @else
        <main class="h-screen overflow-hidden">
            @yield('content')
        </main>
    @endauth
</body>
</html>
