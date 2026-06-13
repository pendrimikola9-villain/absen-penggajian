<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Upahku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
        /* Memastikan transisi halus saat hover button */
        .btn-primary {
            background-color: #067451;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #045d41;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="bg-gray-50">

<div class="min-h-screen flex items-center justify-center p-4 lg:p-0">
    <div class="flex flex-col lg:flex-row w-full max-w-[1100px] bg-white rounded-[2.5rem] shadow-2xl overflow-hidden min-h-[650px]">
        
        <div class="lg:w-1/2 bg-[#067451] p-12 lg:p-16 flex flex-col justify-between text-white relative">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <div class="absolute -top-24 -left-24 w-80 h-80 bg-white rounded-full"></div>
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-14">
                    <div class="bg-white/20 p-2 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Upahku</span>
                </div>

                <div class="grid grid-cols-3 gap-4 mb-14">
                    <div class="glass-card p-5 rounded-2xl text-center">
                        <div class="text-2xl mb-2">📍</div>
                        <p class="text-[10px] font-bold uppercase tracking-widest leading-tight">Presensi GPS</p>
                    </div>
                    <div class="glass-card p-5 rounded-2xl text-center">
                        <div class="text-2xl mb-2">🕒</div>
                        <p class="text-[10px] font-bold uppercase tracking-widest leading-tight">Jam Kerja</p>
                    </div>
                    <div class="glass-card p-5 rounded-2xl text-center">
                        <div class="text-2xl mb-2">💵</div>
                        <p class="text-[10px] font-bold uppercase tracking-widest leading-tight">Gaji Otomatis</p>
                    </div>
                </div>

                <h1 class="text-[2.6rem] font-black leading-[1.15] mb-6 tracking-tight">
                    Kelola Kehadiran & <br> Gaji Karyawan dengan Mudah
                </h1>
                <p class="text-white/80 text-lg font-medium leading-relaxed max-w-sm">
                    Solusi lengkap untuk presensi berbasis GPS, manajemen lembur, izin, dan penggajian terintegrasi.
                </p>
            </div>

            <div class="relative z-10 flex gap-12 border-t border-white/20 pt-8">
                <div>
                    <span class="text-2xl font-extrabold block">100%</span>
                    <span class="text-white/60 text-[10px] font-bold uppercase tracking-widest">Akurat</span>
                </div>
                <div>
                    <span class="text-2xl font-extrabold block">24/7</span>
                    <span class="text-white/60 text-[10px] font-bold uppercase tracking-widest">Realtime</span>
                </div>
                <div>
                    <span class="text-2xl font-extrabold block uppercase">Aman</span>
                    <span class="text-white/60 text-[10px] font-bold uppercase tracking-widest">Terjamin</span>
                </div>
            </div>
        </div>

        <div class="lg:w-1/2 p-12 lg:p-20 flex flex-col justify-center bg-white">
            <div class="w-full max-w-sm mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-[2rem] font-black text-gray-900 tracking-tight mb-3">Log in to your account</h2>
                    <p class="text-gray-400 font-medium text-base">Enter your email and password below to log in</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-bold text-gray-800 mb-2">Email address</label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                            class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#067451] focus:border-transparent transition-all outline-none text-sm placeholder:text-gray-400 font-medium" 
                            placeholder="email@example.com" required autofocus>
                    </div>

                    <div>
                        <div class="flex justify-between mb-2">
                            <label class="block text-sm font-bold text-gray-800">Password</label>
                            <a href="{{ route('password.request') }}" class="text-sm font-bold text-[#067451] hover:underline">Forgot your password??</a>
                        </div>
                        <div class="relative">
                            <input type="password" name="password" 
                                class="w-full px-4 py-4 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#067451] focus:border-transparent transition-all outline-none text-sm font-medium" 
                                placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" id="remember_me" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#067451] focus:ring-[#067451] cursor-pointer">
                        <label for="remember_me" class="ml-2 text-sm text-gray-500 font-semibold cursor-pointer">Remember me</label>
                    </div>

                    <button type="submit" class="btn-primary w-full text-white py-4 rounded-xl font-bold text-lg shadow-xl shadow-emerald-900/10">
                        Log in
                    </button>
                </form>

                <div class="mt-12 text-center">
                    <p class="text-gray-500 font-semibold text-sm">
                        Don't have an account? <a href="{{ route('register') }}" class="text-[#067451] font-extrabold hover:underline">Sign up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>