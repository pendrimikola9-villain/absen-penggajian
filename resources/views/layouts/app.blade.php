<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upahku - Aplikasi HR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
        .sidebar-item:hover { background-color: #F1F5F9; color: #067451; }
        .sidebar-active { background-color: #F1F5F9; color: #067451; font-weight: 600; border-right: 4px solid #067451; }
        .card-shadow { box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-64 bg-[#F0FDF4] border-r border-green-100 flex flex-col hidden lg:flex fixed h-full z-40">
        <div class="p-6 flex items-center gap-3">
            <div class="bg-[#067451] p-1.5 rounded-lg text-white">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
            <span class="text-xl font-bold text-gray-800">Upahku</span>
        </div>

        <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
            <p class="px-2 py-4 text-[11px] font-bold text-green-700/60 uppercase tracking-widest">Menu Utama</p>
            
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="home" class="w-4 h-4"></i> Dashboard
            </a>

            <!-- MENU BARU: MANAJEMEN TUGAS / TO-DO LIST -->
            <a href="{{ route('tasks.index') }}" class="{{ request()->is('tasks*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="check-square" class="w-4 h-4"></i> Tugas & Kinerja
            </a>

            <p class="px-2 py-4 text-[11px] font-bold text-green-700/60 uppercase tracking-widest mt-4">Presensi</p>
            
            <a href="{{ route('presensi') }}" class="{{ request()->is('presensi*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="clock-3" class="w-4 h-4"></i> Status Presensi
            </a>
            <a href="{{ route('rekap') }}" class="{{ request()->is('rekap*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Rekap Absensi
            </a>
            <a href="{{ route('izin.cuti') }}" class="{{ request()->is('izin-cuti*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="calendar" class="w-4 h-4"></i> Izin / Cuti
            </a>
            <a href="{{ route('lembur.index') }}" class="{{ request()->is('lembur*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="briefcase" class="w-4 h-4"></i> Lembur
            </a>

            <p class="px-2 py-4 text-[11px] font-bold text-green-700/60 uppercase tracking-widest mt-4">Keuangan</p>
            
            <a href="{{ route('slip-gaji') }}" class="{{ request()->is('slip-gaji*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="file-text" class="w-4 h-4"></i> Slip Gaji
            </a>
            <a href="{{ route('kasbon') }}" class="{{ request()->is('kasbon*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="credit-card" class="w-4 h-4"></i> Kasbon / Pinjaman
            </a>

            @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                <p class="px-2 py-4 text-[11px] font-bold text-green-700/60 uppercase tracking-widest mt-4">Master Data</p>
                <a href="{{ route('cabang.index') }}" class="{{ request()->is('cabang*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                    <i data-lucide="building-2" class="w-4 h-4"></i> Cabang
                </a>
                <a href="{{ route('jadwal.index') }}" class="{{ request()->is('jadwal-kerja*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                    <i data-lucide="calendar-days" class="w-4 h-4"></i> Jadwal Kerja
                </a>
                <p class="px-2 py-4 text-[11px] font-bold text-green-700/60 uppercase tracking-widest mt-4">Admin</p>
                <a href="{{ route('users.index') }}" class="{{ request()->is('manajemen-user*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                    <i data-lucide="users" class="w-4 h-4"></i> Manajemen User
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-green-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 p-3 text-red-500 font-bold text-sm w-full hover:bg-red-50 rounded-xl transition-all">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 lg:ml-64 p-6 lg:p-10 min-h-screen">
        @yield('content')
    </main>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>