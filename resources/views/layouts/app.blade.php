<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="font-sans antialiased bg-gray-50">
        <div class="min-h-screen flex">
            <!-- Sidebar -->
            <aside class="hidden md:flex md:flex-col md:w-48 bg-primary-900 text-white fixed h-full z-20">
                <!-- Logo & Brand -->
                <div class="p-3 border-b border-primary-800">
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 bg-primary-700 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="font-semibold text-sm">SI-OBE</h1>
                            <p class="text-[10px] text-primary-300">OBE Admin System</p>
                        </div>
                    </div>
                </div>

                <!-- Menu Navigasi -->
                <nav class="flex-1 px-2.5 py-2 space-y-0.5 overflow-y-auto">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('dashboard') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="text-xs font-medium">Dashboard</span>
                    </a>

                    <!-- Profil Lulusan -->
                    <a href="{{ route('profil-lulusan.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('profil-lulusan.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span class="text-xs font-medium">Profil Lulusan</span>
                    </a>

                    <!-- CPL Prodi -->
                    <a href="{{ route('cpl.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('cpl.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002-2h2a2 2 0 002-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span class="text-xs font-medium">CPL Prodi</span>
                    </a>

                    <!-- Mapping CPL-PL -->
                    <a href="{{ route('mapping.cpl-pl') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('mapping.cpl-pl') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                        <span class="text-xs font-medium">Mapping CPL-PL</span>
                    </a>

                    <!-- Bahan Kajian -->
                    <a href="{{ route('bahan-kajian.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('bahan-kajian.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="text-xs font-medium">Bahan Kajian</span>
                    </a>

                    <!-- Mapping CPL-BK -->
                    <a href="{{ route('mapping.cpl-bk') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('mapping.cpl-bk') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                        </svg>
                        <span class="text-xs font-medium">Mapping CPL-BK</span>
                    </a>

                    <!-- Mata Kuliah -->
                    <a href="{{ route('mata-kuliah.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('mata-kuliah.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="text-xs font-medium">Mata Kuliah</span>
                    </a>

                    <!-- CPMK -->
                    <a href="{{ route('cpmk.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('cpmk.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-xs font-medium">CPMK</span>
                    </a>

                    <!-- Dokumen Kurikulum -->
                    <a href="{{ route('dokumen.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('dokumen.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-xs font-medium">Dokumen Kurikulum</span>
                    </a>

                    <!-- Settings -->
                    <a href="{{ route('settings.index') }}" wire:navigate
                       class="flex items-center gap-2 px-2.5 py-1.5 rounded-md transition-all {{ request()->routeIs('settings.index') ? 'bg-primary-800 text-white' : 'text-primary-200 hover:bg-primary-800/50 hover:text-white' }}">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-xs font-medium">Settings</span>
                    </a>
                </nav>

                <!-- Footer Sidebar -->
                <div class="p-2.5 border-t border-primary-800 mt-auto">
                    <div class="text-[10px] text-primary-400 flex items-center gap-1.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        User Management
                    </div>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 md:ml-48">
                <!-- Topbar -->
                <header class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-10">
                    <div class="flex items-center justify-between px-3 py-2">
                        <!-- Right: User Menu -->
                        <div class="flex items-center gap-1.5 ml-auto">
                            <!-- Search -->
                            <div class="hidden md:flex items-center">
                                <div class="relative">
                                    <svg class="w-3.5 h-3.5 absolute left-2 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input type="text" placeholder="Cari..." class="pl-6.5 pr-2.5 py-1 border border-gray-200 rounded-md bg-gray-50 focus:bg-white focus:border-primary-500 focus:ring-primary-500 w-40 text-[11px]">
                                </div>
                            </div>

                            <!-- Notifications -->
                            <button class="p-1 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-md transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </button>

                            <!-- User Dropdown -->
                            <livewire:layout.navigation />
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="p-3">
                    {{ $slot }}
                </main>
            </div>
        </div>
        @livewireScripts
    </body>
</html>
