@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Jadwal Kerja</h1>
            <p class="text-sm text-gray-400">Kelola jadwal dan jam kerja karyawan</p>
        </div>
        <button onclick="toggleModal()" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Jadwal
        </button>
    </div>

   <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm card-shadow mb-8 flex flex-col md:flex-row gap-4">
        <form action="{{ route('jadwal.index') }}" method="GET" class="w-full flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-4 top-3.5"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode jadwal..." class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
            </div>
            <select name="status" onchange="this.form.submit()" class="p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] min-w-[180px]">
                <option value="">Semua Status</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>
            <button type="submit" class="bg-gray-800 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-black transition-all">Filter</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jadwal as $j)
            <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow flex flex-col justify-between relative overflow-hidden">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-base font-black text-gray-800">{{ $j->nama_jadwal }}</h3>
                            <p class="text-xs font-bold text-gray-400 font-mono tracking-wider mt-0.5">{{ $j->kode_jadwal }}</p>
                        </div>
                        <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider">
                            {{ $j->status }}
                        </span>
                    </div>

                    <div class="space-y-3 my-5 text-xs">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-blue-50 text-blue-600 rounded-xl">
                                <i data-lucide="clock" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-black text-gray-700">{{ date('H:i', strtotime($j->jam_masuk)) }} - {{ date('H:i', strtotime($j->jam_pulang)) }}</p>
                                <p class="text-[10px] text-gray-400 font-medium">Jam Kerja</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-orange-50 text-orange-600 rounded-xl">
                                <i data-lucide="pause-circle" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-black text-gray-700">{{ date('H:i', strtotime($j->istirahat_mulai)) }} - {{ date('H:i', strtotime($j->istirahat_selesai)) }}</p>
                                <p class="text-[10px] text-gray-400 font-medium">Jam Istirahat</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-amber-50 text-amber-600 rounded-xl">
                                <i data-lucide="shield-alert" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-black text-gray-700">{{ $j->toleransi_terlambat }} menit</p>
                                <p class="text-[10px] text-gray-400 font-medium">Toleransi Terlambat</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="font-bold text-gray-700">{{ $j->hari_kerja }}</p>
                                <p class="text-[10px] text-gray-400 font-medium">Hari Kerja</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-2.5 rounded-xl text-[11px] text-gray-500 font-bold mb-4">
                        0 karyawan menggunakan jadwal ini
                    </div>
                    
                    @if($j->keterangan)
                        <p class="text-xs text-gray-400 italic mb-4">"{{ $j->keterangan }}"</p>
                    @endif
                </div>

                <div class="flex justify-between items-center pt-3 border-t border-gray-50 mt-2">
    <form action="{{ route('jadwal.toggle', $j->id) }}" method="POST" class="m-0">
        @csrf
        <button type="submit" class="text-xs font-black {{ $j->status == 'Aktif' ? 'text-gray-400 hover:text-red-500' : 'text-[#00B69B] hover:text-[#009b84]' }} transition-all">
            {{ $j->status == 'Aktif' ? 'Nonaktifkan' : 'Aktifkan Kembali' }}
        </button>
    </form>
    
    <div class="flex items-center gap-2">
        <form action="{{ route('jadwal.delete', $j->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal kerja ini?')" class="m-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-gray-400 hover:text-red-500 p-1 transition-colors">
                <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
        </form>
    </div>
</div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-3xl p-16 text-center text-gray-400 italic card-shadow">
                <div class="flex flex-col items-center gap-2">
                    <i data-lucide="calendar-x" class="w-10 h-10 opacity-25"></i>
                    <p class="text-sm">Belum ada master data jadwal kerja terdaftar.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="modal-jadwal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 overflow-y-auto max-h-[90vh] transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-black text-gray-800">Tambah Jadwal Kerja</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form action="{{ route('jadwal.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-1">
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Kode</label>
                        <input type="text" name="kode_jadwal" placeholder="REG-01" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Nama Jadwal</label>
                        <input type="text" name="nama_jadwal" placeholder="Contoh: Jam Kerja Reguler" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Jam Masuk</label>
                        <input type="time" name="jam_masuk" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Jam Pulang</label>
                        <input type="time" name="jam_pulang" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Mulai Istirahat</label>
                        <input type="time" name="istirahat_mulai" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Selesai Istirahat</label>
                        <input type="time" name="istirahat_selesai" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Toleransi Terlambat (Menit)</label>
                    <input type="number" name="toleransi_terlambat" placeholder="Contoh: 15" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Hari Operasional Kerja</label>
                    <div class="grid grid-cols-3 gap-2 text-xs font-semibold text-gray-600 bg-gray-50 p-3 rounded-xl border border-gray-100">
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <label class="flex items-center gap-1.5 cursor-pointer">
                                <input type="checkbox" name="hari_kerja[]" value="{{ $hari }}" class="rounded text-[#00B69B] focus:ring-[#00B69B] w-3.5 h-3.5"> {{ $hari }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Keterangan Singkat</label>
                    <input type="text" name="keterangan" placeholder="Jam kerja standar kantor" class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="toggleModal()" class="flex-1 py-2.5 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 bg-[#00B69B] text-white rounded-xl text-sm font-bold shadow-sm">Simpan Jadwal</button>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div id="toast-success" class="fixed bottom-5 right-5 bg-emerald-500 text-white px-6 py-4 rounded-2xl shadow-lg z-50 flex items-center gap-3 animate-bounce">
        <i data-lucide="check-circle" class="w-5 h-5"></i>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    <script>setTimeout(() => document.getElementById('toast-success').remove(), 4000);</script>
    @endif
@endsection

@section('scripts')
<script>
    function toggleModal() {
        const modal = document.getElementById('modal-jadwal');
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
@endsection