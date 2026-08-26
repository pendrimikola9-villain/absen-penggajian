@extends('layouts.app')

@section('content')
    <!-- WELCOME CARD -->
    <div class="bg-[#00B69B] text-white p-8 rounded-3xl flex justify-between items-center mb-8 relative overflow-hidden card-shadow">
        <div class="relative z-10">
            <h1 class="text-2xl font-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p id="realtime-date" class="opacity-90 text-sm">Memuat tanggal...</p>
        </div>
        <div id="realtime-clock" class="relative z-10 text-4xl font-black tracking-tighter">
            00.00.00
        </div>
        <div class="absolute right-0 top-0 w-64 h-full bg-white/10 -skew-x-12 translate-x-32"></div>
    </div>

    <!-- QUICK STATS CARDS (DATA REAL-TIME DARI DATABASE) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <!-- Card 1: Total Hadir Bulan Ini -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-emerald-50 text-[#00B69B] p-3.5 rounded-2xl text-xl font-bold">
                📥
            </div>
            <div>
                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Hadir Bulan Ini</p>
                <h3 class="text-lg font-black text-gray-800">{{ $totalHadirBulanIni ?? 0 }} <span class="text-xs font-normal text-gray-400">Hari</span></h3>
            </div>
        </div>

        <!-- Card 2: Total Keterlambatan -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-blue-50 text-blue-500 p-3.5 rounded-2xl text-xl font-bold">
                ⏰
            </div>
            <div>
                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Keterlambatan</p>
                <h3 class="text-lg font-black text-gray-800">{{ $totalTerlambatBulanIni ?? 0 }} <span class="text-xs font-normal text-gray-400">Kali</span></h3>
            </div>
        </div>

        <!-- Card 3: Sisa / Pengajuan Cuti -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-orange-50 text-orange-500 p-3.5 rounded-2xl text-xl font-bold">
                📋
            </div>
            <div>
                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Izin / Cuti</p>
                <h3 class="text-lg font-black text-gray-800">{{ $totalIzinCuti ?? 0 }} <span class="text-xs font-normal text-gray-400">Pengajuan</span></h3>
            </div>
        </div>

        <!-- Card 4: Total Jam Lembur -->
        <div class="bg-white p-5 rounded-2xl border border-gray-100 flex items-center gap-4 card-shadow">
            <div class="bg-purple-50 text-purple-500 p-3.5 rounded-2xl text-xl font-bold">
                🧺
            </div>
            <div>
                <p class="text-[10px] font-extrabold text-gray-400 uppercase tracking-wider">Total Lembur</p>
                <h3 class="text-lg font-black text-gray-800">{{ $totalLembur ?? 0 }} <span class="text-xs font-normal text-gray-400">Jam</span></h3>
            </div>
        </div>

    </div>
        
    <!-- WIDGET TUGAS PRIORITY DI DASHBOARD -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow mb-8">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h3 class="font-bold text-gray-800 flex items-center gap-2 text-base">
                    <i data-lucide="check-square" class="w-5 h-5 text-[#00B69B]"></i> Tugas Mendekati Deadline
                </h3>
                <p class="text-xs text-gray-400 mt-0.5">Prioritas kerja harian yang perlu segera diselesaikan</p>
            </div>
            <a href="{{ route('tasks.index') }}" class="text-xs font-bold text-[#00B69B] hover:text-[#009b84] transition-colors flex items-center gap-1">
                Lihat Semua Tugas &rarr;
            </a>
        </div>

        <div class="space-y-3">
            @forelse($tasks as $t)
                <div class="p-4 bg-gray-50 rounded-2xl flex items-center justify-between border border-gray-100 hover:bg-gray-100/60 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 rounded-xl {{ $t->prioritas == 'tinggi' ? 'bg-red-100 text-red-600' : ($t->prioritas == 'sedang' ? 'bg-amber-100 text-amber-600' : 'bg-gray-200 text-gray-600') }}">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-gray-800">{{ $t->judul_tugas }}</p>
                            <p class="text-xs text-gray-400">
                                @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                                    Penanggung Jawab: <span class="font-bold text-gray-600">{{ $t->user->name ?? 'Unassigned' }}</span> | 
                                @endif
                                Deadline: <span class="font-semibold text-gray-600">{{ date('d M Y H:i', strtotime($t->deadline)) }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        @if($t->prioritas == 'tinggi')
                            <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-full text-[10px] font-black uppercase">Tinggi</span>
                        @elseif($t->prioritas == 'sedang')
                            <span class="bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full text-[10px] font-black uppercase">Sedang</span>
                        @else
                            <span class="bg-gray-200 text-gray-600 px-2.5 py-1 rounded-full text-[10px] font-black uppercase">Rendah</span>
                        @endif

                        <a href="{{ route('tasks.index') }}" class="px-3 py-1.5 bg-white border border-gray-200 text-gray-700 text-xs font-bold rounded-xl hover:bg-[#00B69B] hover:text-white hover:border-[#00B69B] transition-all shadow-sm">
                            Kerjakan
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                    <i data-lucide="sparkles" class="w-6 h-6 text-[#00B69B] mx-auto mb-1 opacity-60"></i>
                    <p class="text-xs text-gray-400 font-medium">Tidak ada tugas mendesak saat ini. Semua terkendali! 🎉</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- MAIN GRID KONTEN -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
        <!-- GRAFIK AKTIVITAS REAL-TIME -->
        <div class="lg:col-span-2 bg-white p-8 rounded-3xl border border-gray-100 card-shadow flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Statistik Kehadiran Mingguan</h2>
                        <p class="text-xs text-gray-400">Tren kehadiran Senin s/d Minggu</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="text-[10px] bg-emerald-50 text-emerald-600 px-3 py-1.5 rounded-xl font-bold uppercase tracking-wider">
                            {{ strtoupper(date('F Y')) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="p-4 bg-emerald-50/60 rounded-2xl border border-emerald-100">
                        <p class="text-xs font-bold text-emerald-600 uppercase">Hadir Minggu Ini</p>
                        <h3 class="text-2xl font-black text-emerald-700 mt-1">{{ $totalHadirMingguIni ?? 0 }} Hari</h3>
                    </div>
                    <div class="p-4 bg-amber-50/60 rounded-2xl border border-amber-100">
                        <p class="text-xs font-bold text-amber-600 uppercase">Terlambat Minggu Ini</p>
                        <h3 class="text-2xl font-black text-amber-700 mt-1">{{ $totalTerlambatMingguIni ?? 0 }} Hari</h3>
                    </div>
                </div>
            </div>

            <!-- Canvas Grafik Aktif -->
            <div class="h-[220px] w-full relative">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- SIDEBAR INFORMASI -->
        <div class="flex flex-col gap-6">
            <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow">
                <h2 class="text-sm font-bold text-gray-800 mb-4">Status Hari Ini</h2>
                <div class="flex items-center gap-4">
                    @if($presensi_hari_ini)
                        <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-xl">✅</div>
                        <div>
                            <p class="text-xs font-bold text-gray-800">Presensi Berhasil</p>
                            <p class="text-[10px] text-emerald-600 font-bold">{{ $presensi_hari_ini->jam_in }} WITA</p>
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

            <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow">
                <h2 class="text-sm font-bold text-gray-800 mb-6 border-b border-gray-50 pb-3">Informasi Karyawan</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Nama Lengkap</p>
                        <p class="text-xs font-bold text-gray-700">{{ Auth::user()->name }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Alamat Email</p>
                        <p class="text-xs font-bold text-gray-700">{{ Auth::user()->email }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Role Pekerjaan</p>
                        <span class="inline-block text-[9px] bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full font-bold uppercase mt-1">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Status Akun</p>
                        <p class="text-xs font-bold text-emerald-500">Aktif</p>
                    </div>
                    <div class="pt-2 border-t border-gray-50">
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">Cabang / Kantor</p>
                        <p class="text-xs font-bold text-gray-700">Kantor Pusat</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    function updateDashboardTime() {
        const now = new Date();
        const jam = String(now.getHours()).padStart(2, '0');
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');
        
        const clockElement = document.getElementById('realtime-clock');
        if(clockElement) clockElement.innerText = `${jam}.${menit}.${detik}`;
        
        const dateElement = document.getElementById('realtime-date');
        if(dateElement) {
            const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            dateElement.innerText = now.toLocaleDateString('id-ID', options);
        }
    }
    setInterval(updateDashboardTime, 1000);
    updateDashboardTime();

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('attendanceChart').getContext('2d');
        
        const gradient = ctx.createLinearGradient(0, 0, 0, 200);
        gradient.addColorStop(0, 'rgba(0, 182, 155, 0.35)');
        gradient.addColorStop(1, 'rgba(0, 182, 155, 0.0)');

        // KODE BARU (SUDAH DIPERBAIKI):
const chartData = {!! json_encode($grafikKehadiran ?? [0, 0, 0, 0, 0, 0, 0]) !!};

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Ming'],
                datasets: [{
                    label: 'Jumlah Hadir',
                    data: chartData,
                    borderColor: '#00B69B',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#067451',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            font: { family: 'Inter', size: 10 }
                        },
                        grid: { color: 'rgba(0, 0, 0, 0.03)' }
                    },
                    x: {
                        ticks: { font: { family: 'Inter', size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection