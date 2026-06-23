@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Manajemen Cabang</h1>
            <p class="text-sm text-gray-400">Kelola lokasi cabang dan radius presensi</p>
        </div>
        <button onclick="toggleModal('modal-tambah')" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah Cabang
        </button>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm card-shadow mb-6">
        <form action="{{ route('cabang.index') }}" method="GET" class="flex gap-2">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-4 top-3.5"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari cabang..." class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B] focus:border-transparent">
            </div>
            <button type="submit" class="bg-gray-800 text-white px-5 rounded-xl text-sm font-bold hover:bg-black transition-all">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden card-shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold border-b border-gray-50">
                    <tr>
                        <th class="px-6 py-4">Kode</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4">Koordinat</th>
                        <th class="px-6 py-4">Radius</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($cabang as $c)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-[#067451]">{{ $c->kode_cabang }}</td>
                            <td class="px-6 py-4 font-semibold text-gray-700">{{ $c->nama_cabang }}</td>
                            <td class="px-6 py-4 text-gray-500 max-w-xs truncate">{{ $c->alamat }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $c->koordinat }}</td>
                            <td class="px-6 py-4 text-gray-700 font-medium">{{ $c->radius }} m</td>
                            <td class="px-6 py-4 text-center">
                                @if($c->status == 'Aktif')
                                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Aktif</span>
                                @else
                                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <button onclick="openEditModal('{{ $c->id }}', '{{ $c->kode_cabang }}', '{{ $c->nama_cabang }}', '{{ $c->alamat }}', '{{ $c->koordinat }}', '{{ $c->radius }}', '{{ $c->status }}')" class="text-gray-600 hover:text-blue-600 transition-colors p-1">
                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                    </button>
                                    
                                    <form action="{{ route('cabang.delete', $c->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus cabang ini?')" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition-colors p-1">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-gray-400 italic">
                                <div class="flex flex-col items-center gap-2">
                                    <i data-lucide="building-2" class="w-8 h-8 opacity-20"></i>
                                    <p>Belum ada data lokasi cabang terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-tambah" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="content-tambah">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800">Tambah Cabang Baru</h3>
                <button onclick="toggleModal('modal-tambah')" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form action="{{ route('cabang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Kode</label>
                        <input type="text" name="kode_cabang" placeholder="HQ" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Cabang</label>
                        <input type="text" name="nama_cabang" placeholder="Contoh: Kantor Pusat" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alamat Kantor</label>
                    <input type="text" name="alamat" placeholder="Jl. Sudirman No. 123" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Koordinat Maps</label>
                        <input type="text" name="koordinat" placeholder="-6.9175, 107.6191" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Radius Absen (m)</label>
                        <input type="number" name="radius" placeholder="100" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="toggleModal('modal-tambah')" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00B69B] text-white rounded-xl text-sm font-bold shadow-sm">Simpan Lokasi</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 transform scale-95 transition-transform duration-300" id="content-edit">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800">Edit Data Cabang</h3>
                <button onclick="toggleModal('modal-edit')" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <form id="form-edit-cabang" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Kode</label>
                        <input type="text" name="kode_cabang" id="edit-kode" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Nama Cabang</label>
                        <input type="text" name="nama_cabang" id="edit-nama" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Alamat Kantor</label>
                    <input type="text" name="alamat" id="edit-alamat" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Koordinat Maps</label>
                        <input type="text" name="koordinat" id="edit-koordinat" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Radius Absen (m)</label>
                        <input type="number" name="radius" id="edit-radius" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">Status Operational</label>
                    <select name="status" id="edit-status" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="toggleModal('modal-edit')" class="flex-1 py-3 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-3 bg-[#00B69B] text-white rounded-xl text-sm font-bold shadow-sm">Simpan Perubahan</button>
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
    // Fungsi animasi buka-tutup modal dinamis
    function toggleModal(idModal) {
        const modal = document.getElementById(idModal);
        const content = idModal === 'modal-tambah' ? document.getElementById('content-tambah') : document.getElementById('content-edit');
        if(modal.classList.contains('hidden')) {
            modal.classList.remove('hidden');
            setTimeout(() => { modal.classList.remove('opacity-0'); content.classList.remove('scale-95'); }, 20);
        } else {
            modal.classList.add('opacity-0'); content.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }
    }

    // Fungsi mengambil data baris tabel untuk dimasukkan ke form modal edit
    function openEditModal(id, kode, nama, alamat, koordinat, radius, status) {
        document.getElementById('form-edit-cabang').action = "/cabang/update/" + id;
        document.getElementById('edit-kode').value = kode;
        document.getElementById('edit-nama').value = nama;
        document.getElementById('edit-alamat').value = alamat;
        document.getElementById('edit-koordinat').value = koordinat;
        document.getElementById('edit-radius').value = radius;
        document.getElementById('edit-status').value = status;
        
        toggleModal('modal-edit');
    }
</script>
@endsection