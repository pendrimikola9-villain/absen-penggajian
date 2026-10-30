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

    <!-- SIDEBAR -->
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

            <a href="{{ route('tasks.index') }}" class="{{ request()->is('tasks*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
                <i data-lucide="check-square" class="w-4 h-4"></i> Tugas & Kinerja
            </a>
            <a href="{{ url('/profile') }}" class="{{ request()->is('profile*') ? 'bg-[#067451] text-white font-semibold' : 'text-gray-600 hover:bg-green-50 hover:text-[#067451]' }} flex items-center gap-3 p-3 rounded-xl text-sm transition-all">
    <i data-lucide="user" class="w-4 h-4"></i> Profil Saya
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

    <!-- CONTENT UTAMA -->
    <main class="flex-1 lg:ml-64 p-6 lg:p-10 min-h-screen">
        @yield('content')
    </main>

   <!-- FLOATING CHATBOT WIDGET (Ikon Lucide Professional) -->
<div class="fixed bottom-5 right-5 z-[9999]">
    <button onclick="toggleChatbot()" class="bg-[#067451] hover:bg-[#045239] text-white p-3.5 rounded-full shadow-lg transition-all duration-200 flex items-center justify-center gap-2 group">
        <i data-lucide="bot" class="w-6 h-6"></i>
        <span class="max-w-0 overflow-hidden group-hover:max-w-xs transition-all duration-300 ease-in-out whitespace-nowrap text-xs font-semibold pr-1">Tanya AI</span>
    </button>
</div>

<!-- Modal Chatbox AI Mockup -->
<div id="chatbotModal" class="hidden fixed bottom-20 right-5 w-80 h-[400px] bg-white rounded-2xl shadow-2xl z-[9999] flex-col overflow-hidden border border-gray-100">
    <!-- Header Modal -->
    <div class="bg-[#067451] text-white p-3.5 px-4 font-bold text-sm flex justify-between items-center">
        <div class="flex items-center gap-2">
            <i data-lucide="bot" class="w-4 h-4"></i>
            <span>Upahku AI Assistant</span>
            <span class="bg-emerald-800 text-[10px] px-1.5 py-0.5 rounded font-normal">Beta</span>
        </div>
        <button onclick="toggleChatbot()" class="hover:bg-emerald-800 p-1 rounded transition-colors">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- Body Chat -->
    <div class="flex-1 p-3 overflow-y-auto text-xs bg-slate-50 space-y-2.5" id="chatBody">
        <div class="bg-emerald-50 text-emerald-900 p-2.5 rounded-xl max-w-[85%] border border-emerald-100/50 leading-relaxed">
            Halo! Saya Asisten AI Upahku. Ada yang bisa saya bantu terkait sisa cuti atau slip gaji Anda?
        </div>
    </div>

    <!-- Input Chat -->
    <div class="p-2.5 border-t border-gray-100 flex gap-2 bg-white">
        <input type="text" id="chatInput" placeholder="Tanyakan sesuatu..." class="flex-1 px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#067451]">
        <button onclick="sendDummyChat()" class="bg-[#067451] hover:bg-[#045239] text-white px-3 py-1.5 rounded-lg text-xs transition-colors flex items-center gap-1 font-medium">
            <i data-lucide="send" class="w-3.5 h-3.5"></i>
        </button>
    </div>
</div>

<script>
function toggleChatbot() {
    var modal = document.getElementById('chatbotModal');
    if (modal.classList.contains('hidden')) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    } else {
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }
}

function sendDummyChat() {
    var input = document.getElementById('chatInput');
    var body = document.getElementById('chatBody');
    if(input.value.trim() !== '') {
        body.innerHTML += `<div class="bg-[#067451] text-white p-2.5 rounded-xl ml-auto max-w-[85%] text-right leading-relaxed shadow-sm">${input.value}</div>`;
        var val = input.value;
        input.value = '';
        setTimeout(function() {
            body.innerHTML += `<div class="bg-emerald-50 text-emerald-900 p-2.5 rounded-xl max-w-[85%] border border-emerald-100/50 leading-relaxed">[Fitur AI Roadmap] Terima kasih atas pertanyaan Anda mengenai "${val}". Asisten AI sedang dalam tahap sinkronisasi data real-time.</div>`;
            body.scrollTop = body.scrollHeight;
            if (typeof lucide !== 'undefined') { lucide.createIcons(); }
        }, 600);
    }
}
</script>

    <script>
        lucide.createIcons();
    </script>
    @yield('scripts')
</body>
</html>