@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Kasbon / Pinjaman</h1>
            <p class="text-sm text-gray-400">Kelola pengajuan kasbon dan pinjaman karyawan</p>
        </div>
        <button onclick="toggleModal()" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i> Ajukan Kasbon
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 text-center shadow-sm card-shadow">
            <h4 class="text-3xl font-black text-emerald-600">{{ $pinjaman_aktif_count }}</h4>
            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Pinjaman Aktif</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-100 text-center shadow-sm card-shadow">
            <h4 class="text-3xl font-black text-red-500">Rp {{ number_format($total_sisa_pinjaman, 0, ',', '.') }}</h4>
            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Sisa Pinjaman</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-100 text-center shadow-sm card-shadow">
            <h4 class="text-3xl font-black text-amber-500">{{ $menunggu_setuju_count }}</h4>
            <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mt-1">Menunggu Persetujuan</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden card-shadow">
        <div class="p-6 border-b border-gray-50 bg-gray-50/50">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="history" class="w-4 h-4 text-[#00B69B]"></i> Riwayat Kasbon
            </h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left vertical-align-middle">
                <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Jumlah</th>
                        <th class="px-6 py-4">Cicilan</th>
                        <th class="px-6 py-4">Progress</th>
                        <th class="px-6 py-4">Sisa</th>
                        <th class="px-6 py-4">Alasan</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        @if(trim(auth()->user()->role) == 'admin')
                            <th class="px-6 py-4 text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($riwayat_kasbon as $k)
                        @php
                            $sisa_bayar = $k->status == 'aktif' ? ($k->jumlah - ($k->cicilan_per_bulan * $k->progress_cicilan)) : ($k->status == 'lunas' ? 0 : $k->jumlah);
                            $percent = ($k->progress_cicilan / $k->tenor_bulan) * 100;
                        @endphp
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $k->karyawan_name }}</p>
                                <p class="text-[10px] text-gray-400 font-mono">{{ strstr($k->karyawan_code, '@', true) ?: $k->karyawan_code }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-700">Rp {{ number_format($k->jumlah, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <p class="text-gray-800 font-medium">Rp {{ number_format($k->cicilan_per_bulan, 0, ',', '.') }}/bln</p>
                                <p class="text-[10px] text-gray-400">{{ $k->tenor_bulan }}x cicilan</p>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-24 bg-gray-100 rounded-full h-1.5 overflow-hidden">
                                        <div class="bg-[#00B69B] h-1.5 rounded-full" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <span class="text-[11px] font-bold text-gray-500">{{ $k->progress_cicilan }}/{{ $k->tenor_bulan }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold {{ $sisa_bayar > 0 ? 'text-red-500' : 'text-emerald-500' }}">
                                Rp {{ number_format($sisa_bayar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-gray-500 max-w-xs truncate">{{ $k->alasan }}</td>
                            <td class="px-6 py-4 text-center">
                                @if($k->status == 'aktif')
                                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Aktif</span>
                                @elseif($k->status == 'pending')
                                    <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Pending</span>
                                @elseif($k->status == 'lunas')
                                    <span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Lunas</span>
                                @else
                                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Ditolak</span>
                                @endif
                            </td>
                            @if(trim(auth()->user()->role) == 'admin')
                                <td class="px-6 py-4 text-center">
                                    @if($k->status == 'pending')
                                        <div class="flex gap-1.5 justify-center">
                                            <form action="{{ route('kasbon.status', [$k->id, 'aktif']) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white p-1.5 rounded-lg transition-all text-xs font-bold px-2">Setuju</button>
                                            </form>
                                            <form action="{{ route('kasbon.status', [$k->id, 'ditolak']) }}" method="POST" class="m-0">
                                                @csrf
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white p-1.5 rounded-lg transition-all text-xs font-bold px-2">Tolak</button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 font-medium">-</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-16 text-center text-gray-400 italic">
                                <div class="flex flex-col items-center gap-2">
                                    <i data-lucide="credit-card" class="w-8 h-8 opacity-20"></i>
                                    <p>Belum ada rekaman data pengajuan kasbon.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-kasbon" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800">Form Pengajuan Kasbon</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form action="{{ route('kasbon.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Jumlah Pinjaman (Rp)</label>
                    <input type="number" name="jumlah" min="10000" placeholder="Contoh: 450000" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Tenor Cicilan (Bulan)</label>
                    <select name="tenor_bulan" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
                        <option value="1">1 Bulan (1x Cicilan)</option>
                        <option value="2">2 Bulan (2x Cicilan)</option>
                        <option value="3">3 Bulan (3x Cicilan)</option>
                        <option value="6">6 Bulan (6x Cicilan)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alasan Pengajuan</label>
                    <textarea name="alasan" required rows="3" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent resize-none" placeholder="Tulis alasan keperluan pinjaman Anda..."></textarea>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="toggleModal()" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold hover:bg-gray-200 transition-all">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00B69B] text-white rounded-xl text-sm font-bold hover:bg-[#009b84] shadow-sm transition-all">Kirim Pengajuan</button>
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
        const modal = document.getElementById('modal-kasbon');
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