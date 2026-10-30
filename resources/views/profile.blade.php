@extends('layouts.app') {{-- sesuaikan nama file layout utama kamu --}}

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Halaman -->
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Profil Saya</h1>
        <p class="text-sm text-gray-500">Kelola informasi data pribadi dan keamanan akun Anda</p>
    </div>

    <!-- Card 1: Informasi Karyawan & Biodata Mandiri -->
    <div class="bg-white rounded-2xl p-6 border border-gray-100 card-shadow space-y-6">
        <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
            <div class="w-16 h-16 rounded-full bg-[#F0FDF4] text-[#067451] flex items-center justify-center font-bold text-xl border border-green-200">
                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ auth()->user()->name ?? 'Nama Karyawan' }}</h2>
                <p class="text-xs text-gray-500">{{ auth()->user()->email ?? 'email@domain.com' }}</p>
                <div class="mt-2 flex gap-2">
                    <span class="bg-emerald-100 text-[#067451] text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                        {{ strtoupper(auth()->user()->role ?? 'EMPLOYEE') }}
                    </span>
                    <span class="bg-gray-100 text-gray-600 text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                        ID: {{ auth()->user()->employee_id ?? 'EMP-001' }}
                    </span>
                </div>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ auth()->user()->name ?? '' }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ auth()->user()->email ?? '' }}" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Tempat & Tanggal Lahir</label>
                    <input type="text" name="birth_info" placeholder="Banjarmasin, 15 Mei 1998" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="phone" placeholder="081234567890" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Domisili</label>
                <textarea name="address" rows="2" placeholder="Jl. Ahmad Yani KM 4.5, Banjarmasin" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]"></textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="bg-[#067451] hover:bg-[#045239] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
                    <i data-lucide="save" class="w-4 h-4"></i> Simpan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Card 2: Keamanan / Ganti Password -->
    <div class="bg-white rounded-2xl p-6 border border-gray-100 card-shadow space-y-4">
        <div class="flex items-center gap-2 pb-3 border-b border-gray-100">
            <i data-lucide="shield-check" class="w-5 h-5 text-[#067451]"></i>
            <h3 class="text-sm font-bold text-gray-800">Keamanan Akun</h3>
        </div>

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" placeholder="••••••••" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" placeholder="••••••••" class="w-full px-3 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:border-[#067451]">
                </div>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2">
                    <i data-lucide="key-round" class="w-4 h-4"></i> Update Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection