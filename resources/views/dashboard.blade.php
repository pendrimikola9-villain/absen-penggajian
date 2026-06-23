@extends('layouts.app')

@section('content')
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

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 bg-white p-8 rounded-3xl border border-gray-100 card-shadow">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-gray-800">Statistik Kehadiran</h2>
                <div class="flex gap-2">
                    <span class="text-[10px] bg-emerald-50 text-emerald-600 px-2 py-1 rounded-md font-bold">MEI 2026</span>
                </div>
            </div>
            <div class="h-[280px] w-full bg-gray-50 rounded-2xl flex flex-col items-center justify-center border border-dashed border-gray-200">
                <span class="text-3xl mb-2">📊</span>
                <p class="text-gray-400 text-sm font-medium">Grafik Aktivitas Mingguan</p>
                <p class="text-[10px] text-gray-300 italic">Data akan muncul setelah integrasi Chart.js</p>
            </div>
        </div>

        <div class="flex flex-col gap-6">
            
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

            <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow">
                <h2 class="text-sm font-bold text-gray-800 mb-6 border-b border-gray-50 pb-3">Informasi Karyawan</h2>
                <div class="space-y-5">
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
</script>
@endsection