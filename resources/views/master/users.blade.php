@extends('layouts.app')

@section('content')
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-black text-gray-800">Manajemen User</h1>
            <p class="text-sm text-gray-400">Kelola pengguna dan hak akses sistem</p>
        </div>
        <button onclick="toggleModal()" class="bg-[#00B69B] text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:bg-[#009b84] transition-all flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i> Tambah User
        </button>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm card-shadow mb-6">
        <form action="{{ route('users.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div class="relative md:col-span-2">
                <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-4 top-3.5"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau ID karyawan..." class="w-full pl-11 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
            </div>
            <select name="role" onchange="this.form.submit()" class="p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="employee" {{ request('role') == 'employee' ? 'selected' : '' }}>Employee</option>
                <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>Manager</option>
            </select>
            <select name="cabang" onchange="this.form.submit()" class="p-3 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                <option value="">Semua Cabang</option>
                @foreach($list_cabang as $cb)
                    <option value="{{ $cb->id }}" {{ request('cabang') == $cb->id ? 'selected' : '' }}>{{ $cb->nama_cabang }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden card-shadow">
        <div class="overflow-x-auto">
            <table class="w-full text-left vertical-align-middle">
                <thead class="bg-gray-50/50 text-[11px] uppercase text-gray-400 font-bold border-b border-gray-50">
                    <tr>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Cabang</th>
                        <th class="px-6 py-4">Jadwal Kerja</th>
                        <th class="px-6 py-4 text-center">Role</th>
                        <th class="px-6 py-4">Posisi</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($users_data as $u)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-blue-50 text-[#067451] rounded-full flex items-center justify-center font-black text-xs uppercase border border-green-100">
                                        {{ substr($u->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800">{{ $u->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $u->email }}</p>
                                        <p class="text-[10px] text-gray-400 font-mono mt-0.5">ID: {{ $u->id_karyawan ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-700">{{ $u->nama_cabang ?? '-' }}</td>
                            <td class="px-6 py-4">
                                @if($u->nama_jadwal)
                                    <p class="font-semibold text-gray-700 text-xs">{{ $u->nama_jadwal }}</p>
                                    <p class="text-[10px] text-gray-400 font-medium">{{ date('H:i', strtotime($u->jam_masuk)) }} - {{ date('H:i', strtotime($u->jam_pulang)) }}</p>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(trim($u->role) == 'admin')
                                    <span class="bg-orange-50 text-orange-600 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase">Admin</span>
                                @elseif(trim($u->role) == 'manager')
                                    <span class="bg-purple-50 text-purple-600 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase">Manager</span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-2.5 py-1 rounded-lg text-[10px] font-black uppercase">Employee</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500 font-medium">{{ $u->posisi ?? '-' }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    @if(auth()->id() !== $u->id)
                                        <form action="{{ route('users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini dari sistem?')" class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-500 transition-colors p-1">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 italic">You</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-gray-400 italic">
                                <div class="flex flex-col items-center gap-2">
                                    <i data-lucide="users" class="w-8 h-8 opacity-20"></i>
                                    <p>Tidak ada data user terdaftar.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="modal-user" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-md p-6 rounded-3xl shadow-xl border border-gray-100 mx-4 max-h-[90vh] overflow-y-auto transform scale-95 transition-transform duration-300" id="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-black text-gray-800">Tambah Pengguna Baru</h3>
                <button onclick="toggleModal()" class="text-gray-400 hover:text-gray-600"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-1">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">ID Karyawan</label>
                        <input type="text" name="id_karyawan" placeholder="EMP001" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Budi Santoso" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Alamat Email</label>
                    <input type="email" name="email" placeholder="budi@upahku.com" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Kata Sandi (Password)</label>
                    <input type="password" name="password" placeholder="Minimal 6 karakter" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Hak Akses (Role)</label>
                        <select name="role" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                            <option value="employee">Employee</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Posisi / Jabatan</label>
                        <input type="text" name="posisi" placeholder="Contoh: Staff IT" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Penempatan Cabang</label>
                        <select name="cabang_id" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach($list_cabang as $cb)
                                <option value="{{ $cb->id }}">{{ $cb->nama_cabang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Jadwal Kerja</label>
                        <select name="jadwal_id" required class="w-full p-2.5 bg-gray-50 border border-gray-200 rounded-xl outline-none text-sm focus:ring-2 focus:ring-[#00B69B]">
                            <option value="">-- Pilih Jadwal --</option>
                            @foreach($list_jadwal as $jd)
                                <option value="{{ $jd->id }}">{{ $jd->nama_jadwal }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-4 flex gap-3">
                    <button type="button" onclick="toggleModal()" class="flex-1 py-2.5 bg-gray-100 text-gray-500 rounded-xl text-sm font-bold">Batal</button>
                    <button type="submit" class="flex-1 py-2.5 bg-[#00B69B] text-white rounded-xl text-sm font-bold shadow-sm">Simpan User</button>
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
        const modal = document.getElementById('modal-user');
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