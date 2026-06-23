@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Slip Gaji</h1>
            <p class="text-sm text-gray-400">Lihat riwayat slip gaji Anda</p>
        </div>
        
        @if(auth()->check() && trim(auth()->user()->role) == 'admin')
            <button onclick="toggleModal()" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Generate Slip Gaji
            </button>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($slips as $slip)
            <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow flex flex-col justify-between relative overflow-hidden">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-800">{{ $slip->karyawan_name }}</h3>
                            <p class="text-xs text-gray-400">Periode</p>
                            <h4 class="text-sm font-extrabold text-gray-700">{{ $slip->periode }}</h4>
                        </div>
                        
                        @if($slip->status_karyawan == 'pending')
                            <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider">Digenerate</span>
                        @elseif($slip->status_karyawan == 'disanggah')
                            <span class="bg-orange-100 text-orange-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider">Disanggah</span>
                        @elseif($slip->status_karyawan == 'disetujui')
                            <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider">Disetujui</span>
                        @else
                            <span class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider">Ditolak</span>
                        @endif
                    </div>
                    
                    <hr class="border-gray-50 my-3">

                    <div class="mb-4">
                        <p class="text-[11px] text-gray-400 font-medium">Gaji Bersih</p>
                        <p class="text-2xl font-black text-[#00B69B]">
                            Rp {{ number_format($slip->gaji_bersih, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-y-3 gap-x-2 text-xs mb-6">
                        <div>
                            <p class="text-gray-400 text-[10px]">Hadir:</p>
                            <p class="font-bold text-gray-700">{{ $slip->total_hadir }} hari</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px]">Terlambat:</p>
                            <p class="font-bold text-red-500">{{ $slip->total_terlambat }}x</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px]">Lembur:</p>
                            <p class="font-bold text-blue-600">Rp {{ number_format($slip->tunjangan_lembur, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-[10px]">Potongan:</p>
                            <p class="font-bold text-red-600">Rp {{ number_format($slip->total_potongan, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    @if($slip->catatan)
                        <div class="p-3 bg-gray-50 rounded-2xl border border-gray-100 text-xs mb-4">
                            <p class="font-bold text-gray-500 mb-0.5">Catatan/Alasan:</p>
                            <p class="text-gray-600 italic">"{{ $slip->catatan }}"</p>
                        </div>
                    @endif
                </div>

                <div class="space-y-2 pt-2 border-t border-gray-50">
                    <button onclick="showDetailGaji('{{ $slip->karyawan_name }}', '{{ $slip->periode }}', '{{ $slip->gaji_bersih }}', '{{ $slip->total_hadir }}', '{{ $slip->total_terlambat }}', '{{ $slip->tunjangan_lembur }}', '{{ $slip->total_potongan }}')" class="w-full py-2.5 bg-gray-50 text-gray-600 rounded-xl text-xs font-bold hover:bg-gray-100 transition-all flex items-center justify-center gap-1.5 border border-gray-100">
                        <i data-lucide="eye" class="w-3.5 h-3.5"></i> Lihat Detail
                    </button>

                    @if($slip->status_karyawan == 'pending')
                        @if(trim(auth()->user()->role) == 'admin')
                            <div class="grid grid-cols-2 gap-2">
                                <button onclick="openActionModal('{{ $slip->id }}', 'ditolak', 'Batalkan / Tolak Gaji', 'Tulis alasan penolakan/pembatalan gaji...')" class="w-full py-2.5 bg-red-500 text-white rounded-xl text-xs font-bold hover:bg-red-600 transition-all flex items-center justify-center gap-1">
                                    Tolak
                                </button>
                                <form action="{{ route('slip-gaji.update-status', $slip->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="w-full py-2.5 bg-[#00B69B] text-white rounded-xl text-xs font-bold hover:bg-[#009b84] transition-all flex items-center justify-center gap-1 shadow-sm">
                                        Setujui
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="grid grid-cols-2 gap-2">
                                <form action="{{ route('slip-gaji.update-status', $slip->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="w-full py-2.5 bg-[#00B69B] text-white rounded-xl text-xs font-bold hover:bg-[#009b84] transition-all w-full">Setuju</button>
                                </form>
                                <button onclick="openActionModal('{{ $slip->id }}', 'disanggah', 'Ajukan Sanggahan Gaji', 'Tulis alasan kenapa gaji tidak sesuai...')" class="w-full py-2.5 bg-amber-500 text-white rounded-xl text-xs font-bold hover:bg-amber-600 transition-all">Sanggah</button>
                            </div>
                        @endif

                    @elseif($slip->status_karyawan == 'disanggah')
                        @if(trim(auth()->user()->role) == 'admin')
                            <div class="grid grid-cols-2 gap-2">
                                <button onclick="openActionModal('{{ $slip->id }}', 'ditolak', 'Tolak Sanggahan Karyawan', 'Tulis alasan penolakan sanggahan...')" class="w-full py-2.5 bg-red-500 text-white rounded-xl text-xs font-bold hover:bg-red-600 transition-all">Tolak</button>
                                <form action="{{ route('slip-gaji.update-status', $slip->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="status" value="disetujui">
                                    <button type="submit" class="w-full py-2.5 bg-[#00B69B] text-white rounded-xl text-xs font-bold hover:bg-[#009b84] transition-all">Setujui Revisi</button>
                                </form>
                            </div>
                        @else
                            <div class="w-full py-2.5 bg-amber-50 text-amber-600 rounded-xl text-xs font-black flex items-center justify-center border border-amber-200 uppercase">Menunggu Tinjauan Admin</div>
                        @endif

                    @elseif($slip->status_karyawan == 'disetujui')
                        <div class="w-full py-2.5 bg-emerald-50 text-emerald-600 rounded-xl text-xs font-black flex items-center justify-center gap-1.5 border border-emerald-200 uppercase tracking-wider">
                            <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Sudah Disetujui
                        </div>
                    @else
                        <div class="w-full py-2.5 bg-red-50 text-red-600 rounded-xl text-xs font-black flex items-center justify-center gap-1.5 border border-red-200 uppercase tracking-wider">
                            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> Sanggahan / Gaji Ditolak
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 lg:col-span-3 bg-white rounded-3xl border border-gray-100 p-16 text-center text-gray-400 italic card-shadow">
                <div class="flex flex-col items-center gap-2">
                    <i data-lucide="file-text" class="w-10 h-10 opacity-25"></i>
                    <p class="text-sm">Belum ada rekaman data slip gaji untuk periode ini.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="modal-gaji" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800">Generate Slip Gaji</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('slip-gaji.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Pilih Karyawan</label>
                    <select name="user_id" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                        <option value="">-- Pilih Anggota Karyawan --</option>
                        @foreach($users as $karyawan)
                            <option value="{{ $karyawan->id }}">{{ $karyawan->name }} ({{ $karyawan->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Bulan</label>
                        <select name="bulan" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ date('m') == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tahun</label>
                        <select name="tahun" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                            @foreach(range(2025, date('Y')) as $y)
                                <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Gaji Pokok (Rp)</label>
                    <input type="number" name="gaji_pokok" placeholder="Contoh: 4500000" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="toggleModal()" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold hover:bg-gray-200 transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00B69B] text-white rounded-xl text-sm font-bold hover:bg-[#009b84] shadow-sm transition-all">Hitung Gaji</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-detail-gaji" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="modal-detail-content">
            <div class="flex justify-between items-center mb-6 border-b border-gray-50 pb-3">
                <div>
                    <h3 class="text-lg font-black text-gray-800">Rincian Slip Gaji</h3>
                    <p id="det-periode" class="text-xs text-gray-400 font-bold"></p>
                </div>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="space-y-4 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-400">Nama Karyawan</span>
                    <span id="det-nama" class="font-bold text-gray-800"></span>
                </div>
                <hr class="border-gray-50">
                <div class="flex justify-between">
                    <span class="text-gray-400">Total Kehadiran</span>
                    <span id="det-hadir" class="font-bold text-gray-700"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Total Terlambat</span>
                    <span id="det-lambat" class="font-bold text-red-500"></span>
                </div>
                <hr class="border-gray-50">
                <div class="flex justify-between">
                    <span class="text-gray-400">Tunjangan Lembur (+)</span>
                    <span id="det-lembur" class="font-bold text-blue-600"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Potongan Absensi (-)</span>
                    <span id="det-potongan" class="font-bold text-red-600"></span>
                </div>
                <div class="p-4 bg-emerald-50/50 rounded-2xl border border-emerald-100 flex justify-between items-center mt-6">
                    <span class="text-sm font-bold text-emerald-800">Gaji Bersih Diterima</span>
                    <span id="det-total" class="text-xl font-black text-[#00B69B]"></span>
                </div>
            </div>
            <div class="pt-6">
                <button onclick="window.print()" class="w-full py-3 bg-gray-800 text-white rounded-xl text-sm font-bold hover:bg-black transition-all flex items-center justify-center gap-2 shadow-sm"><i data-lucide="printer" class="w-4 h-4"></i> Cetak Slip Gaji</button>
            </div>
        </div>
    </div>

    <div id="modal-aksi-gaji" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-sm p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="modal-aksi-content">
            <div class="flex justify-between items-center mb-4">
                <h3 id="aksi-title" class="text-base font-black text-gray-800">Form Catatan</h3>
                <button onclick="closeActionModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
            <form id="aksi-form" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="status" id="aksi-status">
                <div>
                    <label id="aksi-label" class="block text-xs font-bold text-gray-400 uppercase mb-2"></label>
                    <textarea name="catatan" required rows="3" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] resize-none" placeholder="Ketik rincian alasan di sini..."></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="closeActionModal()" class="flex-1 py-2 bg-gray-100 text-gray-500 rounded-xl text-xs font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-2 bg-[#00B69B] text-white rounded-xl text-xs font-bold shadow-sm">Kirim Konfirmasi</button>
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
        const modal = document.getElementById('modal-gaji');
        const content = document.getElementById('modal-content');
        if(modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); }, 20);
        } else {
            modal.classList.add('opacity-0'); content.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }
    }

    function showDetailGaji(nama, periode, gaji, hadir, lambat, lembur, potongan) {
        document.getElementById('det-nama').innerText = nama;
        document.getElementById('det-periode').innerText = "Periode " + periode;
        document.getElementById('det-hadir').innerText = hadir + " Hari";
        document.getElementById('det-lambat').innerText = lambat + " Kali";
        document.getElementById('det-lembur').innerText = "Rp " + Number(lembur).toLocaleString('id-ID');
        document.getElementById('det-potongan').innerText = "Rp " + Number(potongan).toLocaleString('id-ID');
        document.getElementById('det-total').innerText = "Rp " + Number(gaji).toLocaleString('id-ID');

        const modal = document.getElementById('modal-detail-gaji');
        const content = document.getElementById('modal-detail-content');
        modal.classList.remove('hidden');
        setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); }, 20);
    }

    function closeDetailModal() {
        const modal = document.getElementById('modal-detail-gaji');
        const content = document.getElementById('modal-detail-content');
        modal.classList.add('opacity-0'); content.classList.add('scale-95');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    function openActionModal(id, status, title, labelText) {
        document.getElementById('aksi-form').action = "/slip-gaji/update-status/" + id;
        document.getElementById('aksi-status').value = status;
        document.getElementById('aksi-title').innerText = title;
        document.getElementById('aksi-label').innerText = labelText;

        const modal = document.getElementById('modal-aksi-gaji');
        const content = document.getElementById('modal-aksi-content');
        modal.classList.remove('hidden');
        setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); }, 20);
    }

    function closeActionModal() {
        const modal = document.getElementById('modal-aksi-gaji');
        const content = document.getElementById('modal-aksi-content');
        modal.classList.add('opacity-0'); content.classList.add('scale-95');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }
</script>
@endsection