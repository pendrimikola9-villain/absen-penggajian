@extends('layouts.app')

@section('content')
    <!-- HEADER & FILTER PERIODE + PENCARIAN NAMA -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Rekap Absensi</h1>
            <p class="text-sm text-gray-400">Lihat rekap kehadiran bulanan dan verifikasi foto presensi</p>
        </div>
        
        <form action="{{ route('rekap') }}" method="GET" class="flex flex-wrap gap-2 w-full lg:w-auto">
            <!-- INPUT CARI NAMA KARYAWAN (KHUSUS ADMIN) -->
            @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Cari nama karyawan..." 
                           class="w-full sm:w-52 rounded-xl border-gray-200 text-sm focus:ring-[#00B69B] focus:border-[#00B69B] bg-white px-4 py-2 pl-9 shadow-sm outline-none">
                    <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3 top-2.5"></i>
                </div>
            @endif

            <!-- SELECT BULAN -->
            <select name="bulan" class="rounded-xl border-gray-200 text-sm focus:ring-[#00B69B] bg-white px-4 py-2 shadow-sm outline-none">
                @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ (isset($bulan) && $bulan == $m) ? 'selected' : '' }}>
                        {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                    </option>
                @endforeach
            </select>

            <!-- SELECT TAHUN -->
            <select name="tahun" class="rounded-xl border-gray-200 text-sm focus:ring-[#00B69B] bg-white px-4 py-2 shadow-sm outline-none">
                @foreach(range(2024, date('Y')) as $y)
                    <option value="{{ $y }}" {{ (isset($tahun) && $tahun == $y) ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>

            <!-- TOMBOL CARI -->
            <button type="submit" class="bg-[#00B69B] text-white px-6 py-2 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
                <i data-lucide="filter" class="w-4 h-4"></i> Filter
            </button>

            <!-- TOMBOL RESET PENCARIAN -->
            @if(request('q'))
                <a href="{{ route('rekap') }}" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-xl text-sm font-bold shadow-sm hover:bg-gray-200 transition-all flex items-center justify-center">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- COUNTER STATS BAR -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-8">
        @php
            $stats = [
                ['label' => 'Hari Kerja', 'val' => '20', 'color' => 'text-gray-800'],
                ['label' => 'Hadir', 'val' => isset($rekap) ? $rekap->count() : 0, 'color' => 'text-emerald-600'],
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

    <!-- TABEL DETAIL KEHADIRAN -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden card-shadow">
        <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="list" class="w-4 h-4 text-[#00B69B]"></i> Detail Kehadiran
            </h3>
            @if(request('q'))
                <span class="text-xs bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full font-bold">
                    Hasil pencarian: "{{ request('q') }}"
                </span>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold">
                    <tr>
                        @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                            <th class="px-6 py-4">Karyawan</th>
                        @endif
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Hari</th>
                        <th class="px-6 py-4">Jam Masuk</th>
                        <th class="px-6 py-4">Jam Pulang</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        
                        <!-- KOLOM KHUSUS ADMIN: Foto Selfie -->
                        @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                            <th class="px-6 py-4 text-center">Verifikasi Selfie</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($rekap as $r)
                        <tr class="text-sm hover:bg-gray-50 transition-colors">
                            @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                                <td class="px-6 py-4">
                                    <p class="font-bold text-gray-800">{{ $r->user->name ?? $r->name ?? 'Karyawan' }}</p>
                                    <p class="text-xs text-gray-400">{{ $r->user->email ?? $r->email ?? '-' }}</p>
                                </td>
                            @endif
                            <td class="px-6 py-4 font-medium text-gray-700">
                                {{ date('d M Y', strtotime($r->tgl_presensi ?? $r->created_at)) }}
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ date('l', strtotime($r->tgl_presensi ?? $r->created_at)) }}
                            </td>
                            <td class="px-6 py-4 font-bold text-emerald-600">{{ $r->jam_in ?? '--:--' }}</td>
                            <td class="px-6 py-4 font-bold text-blue-600">{{ $r->jam_out ?? '--:--' }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Tepat Waktu</span>
                            </td>

                            <!-- AKSES FOTO SELFIE HANYA UNTUK ADMIN (PATH FIXED: storage/presensi/) -->
                            @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                                <td class="px-6 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Foto Masuk -->
                                        @if(!empty($r->foto_in))
                                            <div class="relative group">
                                                <img src="{{ asset('storage/presensi/' . $r->foto_in) }}" 
                                                     class="w-9 h-9 rounded-xl object-cover border-2 border-emerald-400 cursor-pointer hover:scale-110 transition-transform shadow-sm"
                                                     onclick="openPhotoModal('{{ asset('storage/presensi/' . $r->foto_in) }}', 'Foto Masuk - {{ addslashes($r->user->name ?? $r->name ?? 'Karyawan') }}')"
                                                     title="Klik untuk perbesar">
                                                <span class="absolute -bottom-1 -right-1 bg-emerald-500 text-white text-[7px] font-black px-1 rounded">IN</span>
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-300 italic">-</span>
                                        @endif

                                        <!-- Foto Pulang -->
                                        @if(!empty($r->foto_out))
                                            <div class="relative group">
                                                <img src="{{ asset('storage/presensi/' . $r->foto_out) }}" 
                                                     class="w-9 h-9 rounded-xl object-cover border-2 border-blue-400 cursor-pointer hover:scale-110 transition-transform shadow-sm"
                                                     onclick="openPhotoModal('{{ asset('storage/presensi/' . $r->foto_out) }}', 'Foto Pulang - {{ addslashes($r->user->name ?? $r->name ?? 'Karyawan') }}')"
                                                     title="Klik untuk perbesar">
                                                <span class="absolute -bottom-1 -right-1 bg-blue-500 text-white text-[7px] font-black px-1 rounded">OUT</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ (auth()->check() && trim(auth()->user()->role) == 'admin') ? 7 : 5 }}" class="px-6 py-12 text-center text-gray-400 italic">
                                <div class="flex flex-col items-center gap-2">
                                    <i data-lucide="folder-open" class="w-8 h-8 opacity-20"></i>
                                    <p>Data absensi tidak ditemukan untuk kriteria ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- POP-UP MODAL PREVIEW FOTO SELFIE -->
    <div id="photo-modal" class="fixed inset-0 bg-black/70 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 backdrop-blur-sm" onclick="closePhotoModal()">
        <div class="bg-white p-5 rounded-3xl max-w-md w-full mx-4 shadow-2xl relative border border-gray-100" onclick="event.stopPropagation()">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h3 id="modal-title" class="text-sm font-black text-gray-800">Pratinjau Foto Selfie</h3>
                    <p class="text-[10px] text-gray-400">Bukti otentik presensi karyawan</p>
                </div>
                <button onclick="closePhotoModal()" class="text-gray-400 hover:text-gray-600 bg-gray-100 p-2 rounded-full transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            
            <div class="w-full h-80 bg-black rounded-2xl overflow-hidden border border-gray-100 shadow-inner flex items-center justify-center">
                <img id="modal-img" src="" class="w-full h-full object-cover">
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100 text-center">
                <button onclick="closePhotoModal()" class="w-full py-2.5 bg-gray-100 text-gray-600 font-bold rounded-xl text-xs hover:bg-gray-200 transition-colors">
                    Tutup Pratinjau
                </button>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });

    function openPhotoModal(imageSrc, title) {
        const modal = document.getElementById('photo-modal');
        const modalImg = document.getElementById('modal-img');
        const modalTitle = document.getElementById('modal-title');

        modalImg.src = imageSrc;
        modalTitle.innerText = title;

        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
        }, 20);
    }

    function closePhotoModal() {
        const modal = document.getElementById('photo-modal');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endsection