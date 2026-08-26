@extends('layouts.app')

@section('content')
    <!-- HEADER Halaman -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Manajemen Tugas & Kinerja</h1>
            <p class="text-sm text-gray-400">Kelola dan pantau produktivitas tugas harian karyawan</p>
        </div>
        
        <button onclick="openTaskModal()" class="bg-[#00B69B] text-white px-6 py-3 rounded-2xl text-sm font-bold shadow-lg hover:bg-[#009b84] transition-all flex items-center gap-2">
            <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Tugas Baru
        </button>
    </div>

    <!-- NOTIFIKASI SUKSES / ERROR -->
    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-600 p-4 rounded-2xl mb-6 text-sm font-bold border border-emerald-100 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-emerald-400 hover:text-emerald-600">&times;</button>
        </div>
    @endif

    <!-- COUNTER STATS BAR -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="bg-blue-50 text-blue-600 p-3 rounded-2xl">
                <i data-lucide="list-todo" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="text-2xl font-black text-gray-800">{{ $tasks->count() }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Total Tugas</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="bg-amber-50 text-amber-600 p-3 rounded-2xl">
                <i data-lucide="clock" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="text-2xl font-black text-amber-600">{{ $tasks->where('status', 'pending')->count() }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Pending</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="bg-indigo-50 text-indigo-600 p-3 rounded-2xl">
                <i data-lucide="loader" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="text-2xl font-black text-indigo-600">{{ $tasks->where('status', 'in_progress')->count() }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Sedang Dikerjakan</p>
            </div>
        </div>
        <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="bg-emerald-50 text-emerald-600 p-3 rounded-2xl">
                <i data-lucide="check-circle-2" class="w-6 h-6"></i>
            </div>
            <div>
                <h4 class="text-2xl font-black text-emerald-600">{{ $tasks->where('status', 'completed')->count() }}</h4>
                <p class="text-xs text-gray-400 font-bold uppercase tracking-wider">Selesai</p>
            </div>
        </div>
    </div>

    <!-- TABEL DAFTAR TUGAS -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-50 flex flex-wrap justify-between items-center gap-4">
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i data-lucide="check-square" class="w-5 h-5 text-[#00B69B]"></i> Daftar Tugas & Deadline
            </h3>

            <!-- FILTER DATA -->
            <form action="{{ route('tasks.index') }}" method="GET" class="flex flex-wrap gap-2">
                @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari tugas / nama..." class="rounded-xl border-gray-200 text-xs px-3 py-2 outline-none focus:ring-[#00B69B]">
                @endif
                <select name="status" class="rounded-xl border-gray-200 text-xs px-3 py-2 outline-none focus:ring-[#00B69B]">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
                <select name="prioritas" class="rounded-xl border-gray-200 text-xs px-3 py-2 outline-none focus:ring-[#00B69B]">
                    <option value="">Semua Prioritas</option>
                    <option value="tinggi" {{ request('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    <option value="sedang" {{ request('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="rendah" {{ request('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                </select>
                <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-black">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold">
                    <tr>
                        <th class="px-6 py-4">Tugas</th>
                        @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                            <th class="px-6 py-4">Karyawan</th>
                        @endif
                        <th class="px-6 py-4">Prioritas & Sumber</th>
                        <th class="px-6 py-4">Deadline</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($tasks as $t)
                        <tr class="text-sm hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-gray-800">{{ $t->judul_tugas }}</p>
                                <p class="text-xs text-gray-400 max-w-xs truncate">{{ $t->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                            </td>

                            @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                                <td class="px-6 py-4 font-bold text-gray-700">
                                    {{ $t->user->name ?? 'Unassigned' }}
                                </td>
                            @endif

                            <td class="px-6 py-4">
                                <div class="flex flex-col items-start gap-1">
                                    @if($t->prioritas == 'tinggi')
                                        <span class="bg-red-50 text-red-600 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">Tinggi</span>
                                    @elseif($t->prioritas == 'sedang')
                                        <span class="bg-amber-50 text-amber-600 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">Sedang</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-600 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase">Rendah</span>
                                    @endif

                                    <span class="text-[10px] text-gray-400 italic">
                                        Sumber: {{ ucfirst($t->sumber) }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 font-bold text-gray-700">
                                {{ date('d M Y H:i', strtotime($t->deadline)) }}
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if($t->status == 'completed')
                                    <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Selesai</span>
                                @elseif($t->status == 'in_progress')
                                    <span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Dikerjakan</span>
                                @else
                                    <span class="bg-amber-50 text-amber-600 px-3 py-1 rounded-full text-[10px] font-black uppercase">Pending</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- TOMBOL UPDATE STATUS TUGAS -->
                                    <button onclick="openUpdateModal({{ $t->id }}, '{{ $t->status }}')" class="p-2 bg-gray-100 text-gray-600 rounded-xl hover:bg-[#00B69B] hover:text-white transition-colors" title="Ubah Status">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>

                                    <!-- TOMBOL HAPUS -->
                                    <form action="{{ route('tasks.destroy', $t->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 bg-red-50 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-colors">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic">
                                Belum ada tugas yang tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH TUGAS -->
    <div id="modal-task" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white p-6 rounded-3xl max-w-md w-full mx-4 shadow-2xl relative">
            <h3 class="text-lg font-black text-gray-800 mb-4">Tambah Tugas Baru</h3>
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf
                @if(auth()->check() && trim(auth()->user()->role) == 'admin')
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Tugaskan Kepada Karyawan</label>
                        <select name="user_id" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            <option value="">Saya Sendiri</option>
                            @foreach($karyawanList as $k)
                                <option value="{{ $k->id }}">{{ $k->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Judul Tugas</label>
                    <input type="text" name="judul_tugas" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-[#00B69B]">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi / Detail</label>
                    <textarea name="deskripsi" class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-[#00B69B] h-20"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Prioritas</label>
                        <select name="prioritas" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                            <option value="sedang">Sedang</option>
                            <option value="tinggi">Tinggi</option>
                            <option value="rendah">Rendah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Deadline</label>
                        <input type="datetime-local" name="deadline" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeTaskModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold text-xs">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#00B69B] text-white rounded-xl font-bold text-xs">Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>

   <!-- MODAL UPDATE STATUS TUGAS -->
<div id="modal-update" class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
    <div class="bg-white p-6 rounded-3xl max-w-md w-full mx-4 shadow-2xl relative">
        <h3 class="text-lg font-black text-gray-800 mb-4">Ubah Status Tugas</h3>
        <form id="form-update" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-600 mb-1">Pilih Status Baru</label>
                <select name="status" id="update-status-select" onchange="toggleBuktiRequired(this.value)" required class="w-full p-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                    <option value="pending">Pending</option>
                    <option value="in_progress">Sedang Dikerjakan</option>
                    <option value="completed">Selesai</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-bold text-gray-600 mb-1">
                    Upload Bukti Kerja <span id="label-wajib" class="text-red-500 hidden">* (Wajib untuk status Selesai)</span>
                </label>
                <input type="file" name="bukti_kerja" id="input-bukti-kerja" accept="image/*" class="w-full p-2 bg-gray-50 border border-gray-200 rounded-xl text-xs">
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeUpdateModal()" class="px-5 py-2.5 bg-gray-100 text-gray-600 rounded-xl font-bold text-xs">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#00B69B] text-white rounded-xl font-bold text-xs">Simpan Perubahan</button>
            </div>
        </form>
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

    function openTaskModal() {
        const m = document.getElementById('modal-task');
        m.classList.remove('hidden');
        setTimeout(() => m.classList.remove('opacity-0'), 20);
    }

    function closeTaskModal() {
        const m = document.getElementById('modal-task');
        m.classList.add('opacity-0');
        setTimeout(() => m.classList.add('hidden'), 300);
    }

    function openUpdateModal(taskId, currentStatus) {
        const m = document.getElementById('modal-update');
        const form = document.getElementById('form-update');
        const select = document.getElementById('update-status-select');

        form.action = '/tasks/' + taskId + '/status';
        select.value = currentStatus;

        m.classList.remove('hidden');
        setTimeout(() => m.classList.remove('opacity-0'), 20);
    }

    function closeUpdateModal() {
        const m = document.getElementById('modal-update');
        m.classList.add('opacity-0');
        setTimeout(() => m.classList.add('hidden'), 300);
    }

    function toggleBuktiRequired(statusValue) {
    const inputBukti = document.getElementById('input-bukti-kerja');
    const labelWajib = document.getElementById('label-wajib');

    if (statusValue === 'completed') {
        inputBukti.setAttribute('required', 'required');
        labelWajib.classList.remove('hidden');
    } else {
        inputBukti.removeAttribute('required');
        labelWajib.classList.add('hidden');
    }
}

// Sesuaikan juga fungsi openUpdateModal agar memeriksa status awal saat modal dibuka:
function openUpdateModal(taskId, currentStatus) {
    const m = document.getElementById('modal-update');
    const form = document.getElementById('form-update');
    const select = document.getElementById('update-status-select');

    form.action = '/tasks/' + taskId + '/status';
    select.value = currentStatus;
    
    toggleBuktiRequired(currentStatus);

    m.classList.remove('hidden');
    setTimeout(() => m.classList.remove('opacity-0'), 20);
}
</script>
@endsection