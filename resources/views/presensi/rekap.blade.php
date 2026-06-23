@extends('layouts.app')

@section('content')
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
@endsection