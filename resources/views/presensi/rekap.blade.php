<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi - Upahku</title>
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

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col hidden lg:flex fixed h-full">
        <div class="p-6 flex items-center gap-3">
            <div class="bg-[#067451] p-1.5 rounded-lg text-white">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
            <span class="text-xl font-bold text-gray-800">Upahku</span>
        </div>

        <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
            <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Menu Utama</p>
            <a href="{{ url('/dashboard') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="home" class="w-4 h-4"></i> Dashboard
            </a>

            <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-4">Presensi</p>
            <a href="{{ route('presensi') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="clock-3" class="w-4 h-4"></i> Status Presensi
            </a>
            <a href="#" class="sidebar-active flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Rekap Absensi
            </a>
            <a href="{{ route('izin.cuti') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
    <i data-lucide="calendar" class="w-4 h-4"></i> Izin / Cuti
</a>
            <a href="{{ route('lembur.index') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="briefcase" class="w-4 h-4"></i> Lembur
            </a>

            <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-4">Keuangan</p>
            <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="file-text" class="w-4 h-4"></i> Slip Gaji
            </a>
            <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="credit-card" class="w-4 h-4"></i> Kasbon / Pinjaman
            </a>

            @if(auth()->check() && auth()->user()->role == 'admin')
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

    <!-- MAIN CONTENT -->
    <main class="flex-1 lg:ml-64 p-6 lg:p-10">
        <!-- Header & Filter -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-black text-gray-800">Rekap Absensi</h1>
                <p class="text-sm text-gray-400">Lihat rekap kehadiran bulanan Anda</p>
            </div>
            
            <form action="{{ route('rekap') }}" method="GET" class="flex gap-2">
                <select name="bulan" class="rounded-xl border-gray-200 text-sm focus:ring-[#00B69B] bg-white px-4 py-2 shadow-sm outline-none">
                    @foreach(range(1, 12) as $m)
                        <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                            {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                        </option>
                    @endforeach
                </select>
                <select name="tahun" class="rounded-xl border-gray-200 text-sm focus:ring-[#00B69B] bg-white px-4 py-2 shadow-sm outline-none">
                    @foreach(range(2024, date('Y')) as $y)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-[#00B69B] text-white px-6 py-2 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all">Cari</button>
            </form>
        </div>

        <!-- Ringkasan Statistik -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-8">
            @php
                $stats = [
                    ['label' => 'Hari Kerja', 'val' => '20', 'color' => 'text-gray-800'],
                    ['label' => 'Hadir', 'val' => $rekap->count(), 'color' => 'text-emerald-600'],
                    ['label' => 'Terlambat', 'val' => '0', 'color' => 'text-amber-600'],
                    ['label' => 'Tanpa Kabar', 'val' => '0', 'color' => 'text-red-600'],
                    ['label' => 'Izin/Cuti', 'val' => '0', 'color' => 'text-blue-600'],
                    ['label' => 'Menit Late', 'val' => '0', 'color' => 'text-gray-800'],
                    ['label' => 'Jam Kerja', 'val' => '0', 'color' => 'text-gray-800'],
                    ['label' => 'Kehadiran', 'val' => '100%', 'color' => 'text-[#00B69B]'],
                ];
            @endphp
            @foreach($stats as $s)
                <div class="bg-white p-4 rounded-2xl border border-gray-100 text-center shadow-sm">
                    <h4 class="text-xl font-black {{ $s['color'] }}">{{ $s['val'] }}</h4>
                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-1">{{ $s['label'] }}</p>
                </div>
            @endforeach
        </div>

        <!-- Tabel Detail -->
        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden card-shadow">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="list" class="w-4 h-4 text-[#00B69B]"></i> Detail Kehadiran
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Hari</th>
                            <th class="px-6 py-4">Jam Masuk</th>
                            <th class="px-6 py-4">Jam Pulang</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($rekap as $r)
                            <tr class="text-sm hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-700">{{ date('d M Y', strtotime($r->tgl_presensi)) }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ date('l', strtotime($r->tgl_presensi)) }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ $r->jam_in }}</td>
                                <td class="px-6 py-4 text-gray-400">{{ $r->jam_out ?? '--:--' }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Tepat Waktu</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">
                                    <div class="flex flex-col items-center gap-2">
                                        <i data-lucide="folder-open" class="w-8 h-8 opacity-20"></i>
                                        <p>Data absensi belum tersedia untuk periode ini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>