<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upahku - Sistem Presensi & Penggajian Modern</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .bg-pattern {
            background-color: #F0FDF4;
            background-image: radial-gradient(#00B69B 0.5px, transparent 0.5px), radial-gradient(#00B69B 0.5px, #F0FDF4 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            opacity: 0.3;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex flex-col justify-between relative overflow-x-hidden">

    <!-- Efek Dekorasi Background -->
    <div class="absolute inset-0 bg-pattern -z-10"></div>
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-[#00B69B]/10 rounded-full filter blur-3xl -z-10"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-[#067451]/10 rounded-full filter blur-3xl -z-10"></div>

    <!-- NAVBAR ATAS -->
    <header class="w-full max-w-7xl mx-auto px-6 py-6 flex justify-between items-center z-10">
        <div class="flex items-center gap-2.5">
            <div class="bg-[#067451] p-2 rounded-xl text-white shadow-sm">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
            <span class="text-xl font-black text-gray-800 tracking-tight">Upahku</span>
        </div>
        
        <div class="flex items-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-[#067451] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md hover:bg-[#055e41] transition-all flex items-center gap-2">
                        Dashboard <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-[#067451] hover:text-[#055e41] px-4 py-2.5 rounded-xl text-sm font-bold transition-all">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md hover:bg-[#009b84] transition-all">
                            Daftar Akun
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </header>

    <!-- CONTENT HERO UTAMA -->
    <main class="w-full max-w-7xl mx-auto px-6 flex-1 flex flex-col lg:flex-row items-center justify-center gap-12 z-10 py-8">
        <!-- Sisi Kiri: Teks Promosi -->
        <div class="flex-1 text-center lg:text-left space-y-6 max-w-2xl">
            <div class="inline-flex items-center gap-2 bg-white border border-green-100 px-3 py-1.5 rounded-full text-xs font-bold text-[#067451] shadow-sm mx-auto lg:mx-0">
                <span class="flex h-2 w-2 rounded-full bg-[#00B69B]"></span>
                Sistem HR & Penggajian Internal
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-gray-800 leading-[1.15] tracking-tight">
                Kelola Absensi & <br class="hidden sm:inline"><span class="text-[#00B69B]">Gaji Karyawan</span> Tanpa Ribet.
            </h1>
            <p class="text-sm sm:text-base text-gray-500 leading-relaxed max-w-lg mx-auto lg:mx-0">
                Aplikasi absensi berbasis Geofencing radius cabang pintar, pengajuan cuti instan, lembur otomatis, hingga pemantauan slip gaji transparan dalam satu sistem terintegrasi.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                <a href="{{ route('login') }}" class="bg-[#067451] text-white px-8 py-3.5 rounded-xl text-sm font-bold shadow-lg shadow-green-900/10 hover:bg-[#055e41] hover:-translate-y-0.5 transition-all text-center flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i> Mulai Masuk Sistem
                </a>
                <button onclick="toggleModalFitur()" class="bg-white text-gray-700 border border-gray-200 px-8 py-3.5 rounded-xl text-sm font-bold hover:bg-gray-50 hover:text-gray-900 shadow-sm transition-all text-center">
                    Lihat Fitur Utama
                </button>
            </div>
        </div>

        <!-- Sisi Kanan: Preview Card Minimalis -->
        <div class="flex-1 w-full flex justify-center lg:justify-end">
            <div class="bg-white p-6 rounded-3xl border border-gray-200/60 shadow-xl max-w-md w-full relative">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <p class="text-xs text-gray-500 font-extrabold uppercase tracking-wider">Aktivitas Sistem</p>
                        <h4 class="text-lg font-black text-gray-800">Ringkasan Upahku</h4>
                    </div>
                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-xl text-[10px] font-black uppercase tracking-wider">Live Server</span>
                </div>
                
                <div class="space-y-4">
                    <div class="p-4 bg-[#F0FDF4] rounded-2xl border border-green-200 flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-[#067451] text-white rounded-xl"><i data-lucide="building-2" class="w-4 h-4"></i></div>
                            <div>
                                <p class="text-xs text-gray-500 font-extrabold">DATA MASTER</p>
                                <p class="text-sm font-black text-gray-800">Geofencing Cabang & Shift</p>
                            </div>
                        </div>
                        <i data-lucide="check-circle" class="w-4 h-4 text-[#00B69B]"></i>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200/80 flex items-center justify-between shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-blue-500 text-white rounded-xl"><i data-lucide="file-text" class="w-4 h-4"></i></div>
                            <div>
                                <p class="text-xs text-gray-500 font-extrabold">KEUANGAN</p>
                                <p class="text-sm font-black text-gray-800">Slip Gaji & Kasbon</p>
                            </div>
                        </div>
                        <i data-lucide="check-circle" class="w-4 h-4 text-[#00B69B]"></i>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500 font-extrabold">
                    <span>Versi Aplikasi v1.0</span>
                    <span class="text-[#067451]">Laravel 11 + Tailwind</span>
                </div>
            </div>
        </div>
    </main>

    <!-- MODAL POP-UP FITUR UTAMA -->
    <div id="modal-fitur" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-sm">
        <div class="bg-white w-full max-w-4xl p-8 rounded-3xl shadow-2xl border border-gray-100 mx-4 max-h-[90vh] overflow-y-auto transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-xl font-black text-gray-800">Satu Sistem, Banyak Solusi</h2>
                    <p class="text-xs text-gray-400 mt-0.5">Jelajahi ekosistem modul pintar yang dirancang khusus untuk efisiensi perusahaan</p>
                </div>
                <button onclick="toggleModalFitur()" class="text-gray-400 hover:text-gray-600 bg-gray-50 p-2 rounded-full"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Fitur 1 -->
                <div class="p-5 bg-gray-50/50 border border-gray-100 rounded-2xl">
                    <div class="w-10 h-10 bg-emerald-50 text-[#00B69B] rounded-xl flex items-center justify-center mb-4 shadow-sm">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black text-gray-800 mb-1">Geofencing Cabang</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Kunci koordinat lokasi kantor cabang dengan radius presensi presisi meter.</p>
                </div>

                <!-- Fitur 2 -->
                <div class="p-5 bg-gray-50/50 border border-gray-100 rounded-2xl">
                    <div class="w-10 h-10 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center mb-4 shadow-sm">
                        <i data-lucide="calendar-days" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black text-gray-800 mb-1">Jadwal & Shift Kerja</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Kelola jam kerja fleksibel, reguler, toleransi telat, dan operasional hari.</p>
                </div>

                <!-- Fitur 3 -->
                <div class="p-5 bg-gray-50/50 border border-gray-100 rounded-2xl">
                    <div class="w-10 h-10 bg-orange-50 text-orange-500 rounded-xl flex items-center justify-center mb-4 shadow-sm">
                        <i data-lucide="wallet" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black text-gray-800 mb-1">Manajemen Kasbon</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Pengajuan pinjaman darurat karyawan terpantau dengan limitasi otomatis.</p>
                </div>

                <!-- Fitur 4 -->
                <div class="p-5 bg-gray-50/50 border border-gray-100 rounded-2xl">
                    <div class="w-10 h-10 bg-purple-50 text-purple-500 rounded-xl flex items-center justify-center mb-4 shadow-sm">
                        <i data-lucide="receipt" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black text-gray-800 mb-1">Slip Gaji Digital</h3>
                    <p class="text-xs text-gray-400 leading-relaxed">Kalkulasi upah, potongan absen, bonus lembur, cetak slip transparan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER BAWAH -->
    <footer class="w-full border-t border-gray-100 bg-white py-5 text-center text-xs font-semibold text-gray-400 mt-auto">
        &copy; {{ date('Y') }} Upahku. All Rights Reserved. Dev by Pendri Mikola.
    </footer>

    <!-- Inisialisasi Ikon & Logika Pop-Up -->
    <script>
        lucide.createIcons();

        function toggleModalFitur() {
            const modal = document.getElementById('modal-fitur');
            const content = document.getElementById('modal-content');
            if(modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); }, 20);
            } else {
                modal.classList.add('opacity-0'); content.classList.add('scale-95');
                setTimeout(() => modal.classList.add('hidden'), 300);
            }
        }
    </script>
</body>
</html>