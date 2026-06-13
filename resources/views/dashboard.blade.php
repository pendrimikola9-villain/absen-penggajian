<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Upahku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; }
        .sidebar-item:hover { background-color: #F1F5F9; color: #067451; }
        .sidebar-active { background-color: #F1F5F9; color: #067451; font-weight: 600; border-right: 4px solid #067451; }
      .card-shadow { 
        /* Kita buat bayangannya lebih gelap dan tegas */
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); 
    }
    </style>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="flex min-h-screen">

    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden lg:flex">
        <div class="p-6 flex items-center gap-3">
            <div class="bg-[#067451] p-1.5 rounded-lg text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-xl font-bold text-gray-800">Upahku</span>
        </div>

      <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
    <!-- MENU UTAMA -->
    <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Menu Utama</p>
    <a href="{{ route('dashboard') }}" class="sidebar-active flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
        <i data-lucide="home" class="w-4 h-4"></i> Dashboard
    </a>

    <!-- PRESENSI -->
    <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-4">Presensi</p>
    <a href="{{ route('presensi') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
        <i data-lucide="clock-3" class="w-4 h-4"></i> Status Presensi
    </a>
    <a href="{{ route('rekap') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
        <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Rekap Absensi
    </a>
    <a href="{{ route('izin.cuti') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
    <i data-lucide="calendar" class="w-4 h-4"></i> Izin / Cuti
</a>
    <a href="{{ route('lembur.index') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
        <i data-lucide="briefcase" class="w-4 h-4"></i> Lembur
    </a>

    <!-- KEUANGAN -->
    <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-4">Keuangan</p>
    <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
        <i data-lucide="file-text" class="w-4 h-4"></i> Slip Gaji
    </a>
    <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
        <i data-lucide="credit-card" class="w-4 h-4"></i> Kasbon / Pinjaman
    </a>

    <!-- MASTER DATA (KHUSUS ADMIN) -->
    @if(auth()->check() && trim(auth()->user()->role) == 'admin')
        <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-4">Master Data</p>
        
        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
            <i data-lucide="building-2" class="w-4 h-4"></i> Cabang
        </a>
        
        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
            <i data-lucide="calendar-days" class="w-4 h-4"></i> Jadwal Kerja
        </a>
        
        <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
            <i data-lucide="users" class="w-4 h-4"></i> Manajemen User
        </a>
    @endif
</nav>

       <div class="p-4 border-t border-gray-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 p-3 text-red-500 font-bold text-sm w-full hover:bg-red-50 rounded-xl transition-all">
                    <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                </button>
            </form>
        </div>
    </aside>

<main class="flex-1 p-6 lg:p-10">
    <!-- 1. HEADER DENGAN JAM REALTIME DAN NAMA DINAMIS -->
    <div class="bg-[#00B69B] text-white p-8 rounded-3xl flex justify-between items-center mb-8 relative overflow-hidden card-shadow">
        <div class="relative z-10">
            <h1 class="text-2xl font-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p id="realtime-date" class="opacity-90 text-sm">Memuat tanggal...</p>
        </div>
        <div id="realtime-clock" class="relative z-10 text-4xl font-black tracking-tighter">
            00.00.00
        </div>
        <!-- Dekorasi Background -->
        <div class="absolute right-0 top-0 w-64 h-full bg-white/10 -skew-x-12 translate-x-32"></div>
    </div>

    <!-- 2. GRID KOTAK KECIL (Presensi, Izin, Lembur) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-emerald-50 text-emerald-500 p-3 rounded-xl text-2xl">📥</div>
            <div>
                <h3 class="text-sm font-bold text-gray-800">Presensi Masuk</h3>
                <p class="text-xs text-gray-400">Belum presensi</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-blue-50 text-blue-500 p-3 rounded-xl text-2xl">📤</div>
            <div>
                <h3 class="text-sm font-bold text-gray-800">Presensi Pulang</h3>
                <p class="text-xs text-gray-400">Belum pulang</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-orange-50 text-orange-500 p-3 rounded-xl text-2xl">📋</div>
            <div>
                <h3 class="text-sm font-bold text-gray-800">Izin / Cuti</h3>
                <p class="text-xs text-gray-400">Ajukan izin</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-purple-50 text-purple-500 p-3 rounded-xl text-2xl">🧺</div>
            <div>
                <h3 class="text-sm font-bold text-gray-800">Lembur</h3>
                <p class="text-xs text-gray-400">Ajukan lembur</p>
            </div>
        </div>
    </div>

    <!-- 3. STATUS HARI INI & INFORMASI KARYAWAN -->
 <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <!-- KOLOM KIRI (70%): GRAFIK/STATISTIK -->
    <div class="lg:col-span-2 bg-white p-8 rounded-3xl border border-gray-100 card-shadow">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-bold text-gray-800">Statistik Kehadiran</h2>
            <div class="flex gap-2">
                <span class="text-[10px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-md font-bold">MEI 2026</span>
            </div>
        </div>
        <!-- Placeholder untuk Chart -->
        <div class="h-[280px] w-full bg-gray-50 rounded-2xl flex flex-col items-center justify-center border border-dashed border-gray-200">
            <span class="text-3xl mb-2">📊</span>
            <p class="text-gray-400 text-sm font-medium">Grafik Aktivitas Mingguan</p>
            <p class="text-[10px] text-gray-300 italic">Data akan muncul setelah integrasi Chart.js</p>
        </div>
    </div>

    <!-- KOLOM KANAN (30%): STATUS & INFO LENGKAP -->
    <div class="flex flex-col gap-6">
        
        <!-- Status Hari Ini (Compact) -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow">
            <h2 class="text-sm font-bold text-gray-800 mb-4">Status Hari Ini</h2>
            <div class="flex items-center gap-4">
                @if($presensi_hari_ini)
                    <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-xl">✅</div>
                    <div>
                        <p class="text-xs font-bold text-gray-800">Presensi Berhasil</p>
                        <p class="text-[10px] text-emerald-600 font-bold">{{ $presensi_hari_ini->jam_in }} WIB</p>
                    </div>
                @else
                    <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-xl">🕒</div>
                    <div>
                        <p class="text-xs font-bold text-gray-800">Belum Absen</p>
                        <a href="{{ route('presensi') }}" class="text-[10px] text-[#00B69B] font-bold hover:underline">Klik untuk Absen →</a>
                    </div>
                @endif
            </div>
        </div>

        
       <!-- Informasi Karyawan (Lengkap & Vertikal) -->
<div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow">
    <h2 class="text-sm font-bold text-gray-800 mb-6 border-b border-gray-50 pb-3">Informasi Karyawan</h2>
    <div class="space-y-5">
        <!-- Nama -->
        <div>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</p>
            <p class="text-xs font-bold text-gray-700">{{ Auth::user()->name }}</p>
        </div>

        <!-- Email -->
        <div>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Alamat Email</p>
            <p class="text-xs font-bold text-gray-700">{{ Auth::user()->email }}</p>
        </div>

        <!-- Role -->
        <div>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Role Pekerjaan</p>
            <span class="inline-block text-[9px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold uppercase mt-1">
                {{ Auth::user()->role }}
            </span>
        </div>

        <!-- Status (Sekarang di bawah Role) -->
        <div>
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Status Akun</p>
            <p class="text-xs font-bold text-emerald-500">Aktif</p>
        </div>

        <!-- Cabang -->
        <div class="pt-2 border-t border-gray-50">
            <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Cabang / Kantor</p>
            <p class="text-xs font-bold text-gray-700">Kantor Pusat</p>
        </div>
    </div>
</div>

    </div>
</div>
</main>

    <script>
    function updateDashboardTime() {
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        // Update jam
        const clockElement = document.getElementById('realtime-clock');
        if(clockElement) clockElement.innerText = `${jam}.${menit}.${detik}`;
        
        // Update tanggal
        const dateElement = document.getElementById('realtime-date');
        if(dateElement) {
            const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            dateElement.innerText = now.toLocaleDateString('id-ID', options);
        }
    }

    // Jalankan tiap detik
    setInterval(updateDashboardTime, 1000);
    updateDashboardTime(); // Jalankan langsung saat pertama buka

    lucide.createIcons();
</script>

</body>
</html>