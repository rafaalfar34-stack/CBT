<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pramuka SMP') - Sistem Informasi Pramuka</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="h-full bg-slate-100 text-slate-800"
      x-data="{
          sidebarOpen: window.innerWidth >= 1024,
          sidebarMini: localStorage.getItem('sidebar_mini') === 'true',
          toggleMini() {
              this.sidebarMini = !this.sidebarMini;
              localStorage.setItem('sidebar_mini', this.sidebarMini);
              if (!this.sidebarOpen) {
                  this.sidebarOpen = true;
              }
          },
          toggleSidebar() {
              if (window.innerWidth < 1024) {
                  this.sidebarOpen = !this.sidebarOpen;
              } else {
                  this.toggleMini();
              }
          }
      }">

    <!-- Sidebar (hanya untuk user yang sudah login) -->
    @auth
    <aside x-cloak
           :class="[
               sidebarOpen ? 'translate-x-0 shadow-2xl lg:shadow-none' : '-translate-x-full',
               sidebarMini ? 'lg:w-20 w-64' : 'w-64'
           ]"
           class="fixed inset-y-0 left-0 z-40 flex flex-col bg-slate-900 text-white transition-all duration-300 ease-in-out">
        
        <!-- Header Brand Logo -->
        <div class="flex h-16 items-center px-4 border-b border-slate-800 shrink-0 transition-all duration-300"
             :class="sidebarMini ? 'lg:justify-center justify-between' : 'justify-between'">
            <div class="flex items-center gap-3 min-w-0" :class="sidebarMini ? 'lg:justify-center' : ''">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-slate-900 font-black text-lg shrink-0 shadow-sm">
                    P
                </div>
                <div class="min-w-0 transition-opacity duration-200"
                     :class="sidebarMini ? 'lg:hidden block' : 'block'">
                    <div class="text-sm font-bold leading-tight truncate">Pramuka SMP</div>
                    <div class="text-[11px] text-slate-400 truncate">Sistem Informasi</div>
                </div>
            </div>

            <!-- Tombol Tutup Sidebar di Mobile -->
            <button @click="sidebarOpen = false"
                    class="lg:hidden text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-slate-800 transition"
                    title="Tutup Menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        @php
            $user = auth()->user();
            $userRole = $user?->role?->name ?? 'tamu';
            $isAdmin = $userRole === 'admin';
            $isPembina = $userRole === 'pembina';
            $isGuest = $user === null;
        @endphp

        <!-- Navigasi Menu -->
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-4 text-sm scrollbar-thin">
            
            <!-- Seksi 1: Kelola Data -->
            <div>
                <p class="px-3 pb-2 text-[10px] uppercase tracking-wider text-slate-500 font-bold transition-all duration-200"
                   :class="sidebarMini ? 'lg:hidden block' : 'block'">
                    Kelola Data
                </p>
                <div class="hidden lg:block my-2 border-t border-slate-800"
                     :class="sidebarMini ? 'lg:block' : 'lg:hidden'"></div>

                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('dashboard') }}"
                       title="Dashboard"
                       class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('dashboard*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                       :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Dashboard</span>
                    </a>

                    @if($isAdmin || $isPembina)
                        <!-- Data Anggota -->
                        <a href="{{ route('anggota.index') }}"
                           title="Data Anggota"
                           class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('anggota.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                           :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Data Anggota</span>
                        </a>

                        <!-- Kegiatan -->
                        <a href="{{ route('kegiatan.index') }}"
                           title="Kegiatan"
                           class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('kegiatan.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                           :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Kegiatan</span>
                        </a>

                        <!-- Absensi -->
                        <a href="{{ route('absensi.index') }}"
                           title="Absensi"
                           class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('absensi.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                           :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Absensi</span>
                        </a>
                    @endif

                    <!-- Laporan -->
                    <a href="{{ route('laporan.index') }}"
                       title="Laporan"
                       class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('laporan.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                       :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Laporan</span>
                    </a>
                </div>
            </div>

            <!-- Seksi 2: Edukasi & Dokumentasi -->
            <div>
                <p class="px-3 pb-2 text-[10px] uppercase tracking-wider text-slate-500 font-bold transition-all duration-200"
                   :class="sidebarMini ? 'lg:hidden block' : 'block'">
                    Edukasi & Dokumentasi
                </p>
                <div class="hidden lg:block my-2 border-t border-slate-800"
                     :class="sidebarMini ? 'lg:block' : 'lg:hidden'"></div>

                <div class="space-y-1">
                    <!-- Materi Pramuka -->
                    <a href="{{ route('materi.index') }}"
                       title="Materi Pramuka"
                       class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('materi.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                       :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Materi Pramuka</span>
                    </a>

                    <!-- Galeri Foto -->
                    <a href="{{ route('galeri.index') }}"
                       title="Galeri Foto"
                       class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('galeri.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                       :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Galeri Foto</span>
                    </a>
                </div>
            </div>

            <!-- Seksi 3: Pengaturan -->
            <div>
                <p class="px-3 pb-2 text-[10px] uppercase tracking-wider text-slate-500 font-bold transition-all duration-200"
                   :class="sidebarMini ? 'lg:hidden block' : 'block'">
                    Pengaturan
                </p>
                <div class="hidden lg:block my-2 border-t border-slate-800"
                     :class="sidebarMini ? 'lg:block' : 'lg:hidden'"></div>

                <div class="space-y-1">
                    <!-- Profil Saya -->
                    <a href="{{ route('profile.show') }}"
                       title="Profil Saya"
                       class="flex items-center rounded-xl transition text-sm {{ request()->routeIs('profile.*') ? 'bg-amber-500 text-slate-900 font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                       :class="sidebarMini ? 'lg:justify-center lg:h-11 lg:w-11 lg:mx-auto gap-3 px-3.5 py-2.5' : 'gap-3 px-3.5 py-2.5'">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="truncate" :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Profil Saya</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- User Info & Tombol Aksi Bawah -->
        <div class="border-t border-slate-800 p-3 shrink-0 bg-slate-900/90">
            
            @auth
            <!-- User Profile Snippet -->
            <div class="flex items-center gap-3 mb-3 p-1 rounded-xl"
                 :class="sidebarMini ? 'lg:justify-center' : ''"
                 title="{{ $user?->name ?? 'User' }} ({{ $userRole }})">
                <div class="h-10 w-10 shrink-0 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold uppercase text-amber-400 border border-slate-600">
                    {{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1" :class="sidebarMini ? 'lg:hidden block' : 'block'">
                    <div class="text-xs font-bold truncate text-white">{{ $user?->name ?? 'User' }}</div>
                    <div class="text-[11px] text-amber-400 truncate capitalize font-medium">{{ $userRole }}</div>
                </div>
            </div>

            <!-- Role Badge (saat normal) -->
            <div class="mb-3 px-2.5 py-1.5 rounded-lg text-xs font-medium border text-center transition-all duration-200"
                 :class="[
                     sidebarMini ? 'lg:hidden block' : 'block',
                     '{{ $isAdmin ? 'bg-amber-500/15 text-amber-300 border-amber-500/30' : ($isPembina ? 'bg-blue-500/15 text-blue-300 border-blue-500/30' : 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30') }}'
                 ]">
                @if($isAdmin)
                    Role Admin · Akses Penuh
                @elseif($isPembina)
                    Role Pembina · Pengawas Modul
                @else
                    Role Anggota · Laporan
                @endif
            </div>
            @else
            <div class="flex items-center gap-3 mb-3 p-1 rounded-xl"
                 :class="sidebarMini ? 'lg:justify-center' : ''"
                 title="Tamu">
                <div class="h-10 w-10 shrink-0 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold uppercase text-amber-400 border border-slate-600">
                    ?
                </div>
                <div class="min-w-0 flex-1" :class="sidebarMini ? 'lg:hidden block' : 'block'">
                    <div class="text-xs font-bold truncate text-white">Tamu</div>
                    <div class="text-[11px] text-slate-400 truncate">Silakan login</div>
                </div>
            </div>
            @endauth

            <div class="space-y-1.5">
                <!-- Tombol Khusus Kecilkan / Perbesar Sidebar (Desktop) -->
                <button type="button"
                        @click="toggleMini()"
                        class="hidden lg:flex w-full items-center justify-center gap-2 rounded-xl bg-slate-800/80 px-3 py-2 text-xs text-slate-300 hover:bg-slate-700 hover:text-white transition font-medium border border-slate-700/50"
                        :title="sidebarMini ? 'Perbesar Sidebar' : 'Kecilkan Sidebar'">
                    <svg class="h-4 w-4 shrink-0 transition-transform duration-300"
                         :class="sidebarMini ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                    <span :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Kecilkan Sidebar</span>
                </button>

                @auth
                <!-- Tombol Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            title="Keluar / Logout"
                            class="w-full flex items-center justify-center gap-2 rounded-xl bg-slate-800 px-3 py-2 text-xs text-slate-300 hover:bg-red-600 hover:text-white transition font-medium">
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Keluar</span>
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}"
                   class="w-full flex items-center justify-center gap-2 rounded-xl bg-amber-500 px-3 py-2 text-xs text-slate-900 hover:bg-amber-400 transition font-semibold">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg>
                    <span :class="sidebarMini ? 'lg:hidden inline' : 'inline'">Masuk</span>
                </a>
                @endauth
            </div>
        </div>
    </aside>
    @endauth

    <!-- Main Container -->
    <!-- Margin kiri otomatis menyesuaikan: jika sidebar normal = lg:pl-64; jika dikecilkan = lg:pl-20; jika tertutup/tamu = pl-0 -->
    <div @auth :class="sidebarOpen ? (sidebarMini ? 'lg:pl-20 pl-0' : 'lg:pl-64 pl-0') : 'pl-0'" @endauth
         class="transition-all duration-300 min-h-screen flex flex-col">
        
        <!-- Header Atas Sticky -->
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 sm:gap-4 border-b border-slate-200 bg-white/95 backdrop-blur px-4 sm:px-6">
            @auth
            <!-- Tombol Toggle Sidebar / Mini Sidebar -->
            <button @click="toggleSidebar()"
                    :title="sidebarMini ? 'Perbesar Sidebar' : 'Kecilkan Sidebar'"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition shadow-sm shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            @else
            <!-- Logo (khusus tamu) -->
            <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0" title="Beranda">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500 text-slate-900 font-black text-lg shrink-0 shadow-sm">
                    P
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-bold leading-tight text-slate-900 truncate">Pramuka SMP</div>
                    <div class="text-[11px] text-slate-400 truncate">Sistem Informasi</div>
                </div>
            </a>
            @endauth

            <!-- Judul Halaman -->
            <div class="flex-1 min-w-0">
                <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('header', 'Dashboard')</h1>
            </div>

            @auth
            <!-- Tombol Cepat Kecilkan/Lebarkan di Header (Khusus Desktop) -->
            <div class="hidden lg:flex items-center">
                <button type="button"
                        @click="toggleMini()"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 hover:bg-slate-100 hover:text-slate-900 text-xs font-semibold transition shadow-sm">
                    <svg class="h-4 w-4 transition-transform duration-300"
                         :class="sidebarMini ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                    </svg>
                    <span x-text="sidebarMini ? 'Perbesar Menu' : 'Kecilkan Menu'">Kecilkan Menu</span>
                </button>
            </div>

            <!-- Tanggal Sekarang -->
            <div class="text-xs sm:text-sm font-medium text-slate-500 hidden sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

            @if(auth()->user()?->role?->name === 'admin')
                @php
                    $pendingLaporans = \App\Models\Laporan::with(['user', 'kegiatan'])
                        ->where('status', 'pending')
                        ->latest()
                        ->take(8)
                        ->get();
                    $pendingLaporanCount = \App\Models\Laporan::where('status', 'pending')->count();
                @endphp
                <!-- Lonceng Notifikasi Laporan Pending (Admin) -->
                <div class="relative" x-data="{ bellOpen: false }" @click.outside="bellOpen = false">
                    <button type="button"
                            @click="bellOpen = !bellOpen"
                            class="relative flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition shadow-sm shrink-0"
                            title="{{ $pendingLaporanCount > 0 ? $pendingLaporanCount . ' laporan member menunggu verifikasi' : 'Tidak ada laporan pending' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($pendingLaporanCount > 0)
                            <span class="absolute -top-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white shadow">
                                {{ $pendingLaporanCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Lonceng -->
                    <div x-show="bellOpen"
                         x-cloak
                         x-transition
                         class="absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl border border-slate-200 bg-white shadow-2xl z-50 overflow-hidden">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-slate-100 bg-slate-50">
                            <div>
                                <h4 class="text-sm font-bold text-slate-900">Verifikasi Laporan Member</h4>
                                <p class="text-[11px] text-slate-500">{{ $pendingLaporanCount }} laporan menunggu persetujuan</p>
                            </div>
                            <a href="{{ route('laporan.index', ['status' => 'pending']) }}"
                               class="text-xs font-semibold text-amber-600 hover:underline">
                                Lihat Semua
                            </a>
                        </div>

                        <div class="max-h-96 overflow-y-auto divide-y divide-slate-100">
                            @forelse($pendingLaporans as $pendingItem)
                                <div class="p-3.5 hover:bg-slate-50 transition space-y-2">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <a href="{{ route('laporan.show', $pendingItem->id) }}"
                                               class="text-xs font-bold text-slate-900 hover:text-amber-600 block truncate">
                                                {{ $pendingItem->judul_laporan }}
                                            </a>
                                            <p class="text-[11px] text-slate-500 truncate">
                                                Oleh: <span class="font-medium text-slate-700">{{ $pendingItem->user->name ?? 'Member' }}</span>
                                                · {{ $pendingItem->kegiatan->nama_kegiatan ?? '-' }}
                                            </p>
                                        </div>
                                        <span class="shrink-0 text-[10px] text-slate-400">
                                            {{ $pendingItem->created_at?->diffForHumans() }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <form method="POST" action="{{ route('laporan.verify', $pendingItem->id) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="disetujui">
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[11px] font-bold hover:bg-emerald-700 transition">
                                                Terima
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('laporan.verify', $pendingItem->id) }}" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="ditolak">
                                            <button type="submit"
                                                    class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-[11px] font-bold hover:bg-red-700 transition">
                                                Tolak
                                            </button>
                                        </form>
                                        <a href="{{ route('laporan.show', $pendingItem->id) }}"
                                           class="ml-auto px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-semibold hover:bg-slate-200 transition">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="px-4 py-8 text-center text-xs text-slate-400">
                                    Semua laporan member sudah diverifikasi.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            @endif

            <!-- Tombol Profil -->
            <a href="{{ route('profile.show') }}"
               class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition shadow-sm shrink-0 font-bold text-xs uppercase text-amber-600"
               title="Profil Saya">
                {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
            </a>
            @else
            <!-- Tombol Login / Daftar (Khusus Tamu) -->
            <div class="flex items-center gap-2">
                <a href="{{ route('login') }}"
                   class="px-4 py-2 rounded-xl border border-slate-200 text-slate-700 text-sm font-semibold hover:bg-slate-100 transition shadow-sm">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="px-4 py-2 rounded-xl bg-amber-600 text-white text-sm font-semibold hover:bg-amber-700 transition shadow-sm">
                    Daftar
                </a>
            </div>
            @endauth
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm">
                    <svg class="h-5 w-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
                    <svg class="h-5 w-5 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if (isset($errors) && $errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-sm">
                    <div class="font-semibold mb-1">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
