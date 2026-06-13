<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Lembur - Upahku</title>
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
            <a href="{{ route('rekap') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Rekap Absensi
            </a>
            <a href="{{ route('izin.cuti') }}" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="calendar" class="w-4 h-4"></i> Izin / Cuti
            </a>
            <a href="#" class="sidebar-active flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="briefcase" class="w-4 h-4"></i> Lembur
            </a>

            <p class="px-2 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest mt-4">Keuangan</p>
            <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="file-text" class="w-4 h-4"></i> Slip Gaji
            </a>
            <a href="#" class="sidebar-item flex items-center gap-3 p-3 rounded-xl text-sm text-gray-600 transition-all">
                <i data-lucide="credit-card" class="w-4 h-4"></i> Kasbon / Pinjaman
            </a>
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

    <main class="flex-1 lg:ml-64 p-6 lg:p-10">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h1 class="text-2xl font-black text-gray-800">Pengajuan Lembur</h1>
                <p class="text-sm text-gray-400">Kelola pengajuan lembur Anda</p>
            </div>
            <button onclick="toggleModal()" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Ajukan Lembur
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 text-center shadow-sm card-shadow">
                <h4 class="text-3xl font-black text-blue-600">{{ $lembur_disetujui_count }}</h4>
                <p class="text-xs text-gray-400 font-medium mt-1">Lembur Disetujui Bulan Ini</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-gray-100 text-center shadow-sm card-shadow">
                <h4 class="text-3xl font-black text-emerald-600">{{ $total_jam_lembur }}</h4>
                <p class="text-xs text-gray-400 font-medium mt-1">Total Jam Lembur</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden card-shadow">
            <div class="p-6 border-b border-gray-50">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="history" class="w-4 h-4 text-[#00B69B]"></i> Riwayat Pengajuan
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Durasi</th>
                            <th class="px-6 py-4">Rate</th>
                            <th class="px-6 py-4">Deskripsi</th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse($riwayat_lembur as $l)
                            @php
                                $h = floor($l->durasi_menit / 60);
                                $m = $l->durasi_menit % 60;
                            @endphp
                            <tr class="text-sm hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 font-medium text-gray-700">{{ date('d M Y', strtotime($l->tgl_lembur)) }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $l->waktu_mulai }} - {{ $l->waktu_selesai }}</td>
                                <td class="px-6 py-4 font-bold text-gray-800">{{ "{$h}j {$m}m" }}</td>
                                <td class="px-6 py-4 text-gray-400">Rp {{ number_format($l->rate_lembur, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $l->deskripsi }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($l->status == 'disetujui')
                                        <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Disetujui</span>
                                    @elseif($l->status == 'pending')
                                        <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Pending</span>
                                    @else
                                        <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center text-gray-400 italic">
                                    <div class="flex flex-col items-center gap-2">
                                        <i data-lucide="briefcase" class="w-8 h-8 opacity-20"></i>
                                        <p>Belum ada pengajuan lembur.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    @if(session('success'))
    <div id="toast-success" class="fixed bottom-5 right-5 bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-lg z-50 flex items-center gap-3 animate-bounce">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    <script>setTimeout(() => document.getElementById('toast-success').remove(), 4000);</script>
    @endif

    <div id="modal-lembur" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800">Form Pengajuan Lembur</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form action="{{ route('lembur.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tanggal Lembur</label>
                    <input type="date" name="tgl_lembur" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Jam Mulai</label>
                        <input type="time" name="waktu_mulai" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Jam Selesai</label>
                        <input type="time" name="waktu_selesai" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Keterangan / Aktivitas Lembur</label>
                    <textarea name="deskripsi" required rows="3" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent resize-none" placeholder="Tulis rincian pekerjaan lembur Anda..."></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="toggleModal()" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold hover:bg-gray-200 transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00B69B] text-white rounded-xl text-sm font-bold hover:bg-[#009b84] shadow-sm transition-all">Kirim Pengajuan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('modal-lembur');
            const content = document.getElementById('modal-content');
            if(modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); }, 20);
            } else {
                modal.classList.add('opacity-0'); content.classList.add('scale-95');
                setTimeout(() => modal.classList.add('hidden'), 300);
            }
        }
        lucide.createIcons();
    </script>
</body>
</html>