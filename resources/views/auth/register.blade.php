<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Upahku</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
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
    <div class="flex flex-col lg:flex-row w-full max-w-[1100px] bg-white rounded-[2.5rem] shadow-2xl overflow-hidden min-h-[700px]">
        
        <div class="lg:w-1/2 bg-[#067451] p-12 lg:p-16 flex flex-col justify-between text-white relative">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
                <div class="absolute -top-24 -left-24 w-80 h-80 bg-white rounded-full"></div>
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-10">
                    <div class="bg-white/20 p-2 rounded-xl">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-tight">Upahku</span>
                </div>

                <h1 class="text-[2.6rem] font-black leading-[1.15] mb-6 tracking-tight">
                    Mulai Kelola <br> Karyawan Anda Sekarang
                </h1>
                <p class="text-white/80 text-lg font-medium leading-relaxed max-w-sm mb-10">
                    Dapatkan akses penuh ke fitur presensi GPS dan manajemen penggajian otomatis.
                </p>

                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="bg-white/20 p-2 rounded-full">✔</div>
                        <span class="font-semibold text-sm">Pendaftaran Cepat & Mudah</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="bg-white/20 p-2 rounded-full">✔</div>
                        <span class="font-semibold text-sm">Keamanan Data Terjamin</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 flex gap-12 border-t border-white/20 pt-8 mt-10">
                <div>
                    <span class="text-2xl font-extrabold block">100%</span>
                    <span class="text-white/60 text-[10px] font-bold uppercase tracking-widest">Gratis</span>
                </div>
                <div>
                    <span class="text-2xl font-extrabold block">Fast</span>
                    <span class="text-white/60 text-[10px] font-bold uppercase tracking-widest">Setup</span>
                </div>
            </div>
        </div>

        <div class="lg:w-1/2 p-12 lg:p-16 flex flex-col justify-center bg-white">
            <div class="w-full max-w-sm mx-auto">
                <div class="text-center mb-8">
                    <h2 class="text-[2rem] font-black text-gray-900 tracking-tight mb-2">Create Account</h2>
                    <p class="text-gray-400 font-medium text-sm">Please fill in the details to register</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1 uppercase tracking-wider">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#067451] focus:border-transparent outline-none text-sm font-medium" 
                            placeholder="John Doe" required autofocus>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1 uppercase tracking-wider">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#067451] focus:border-transparent outline-none text-sm font-medium" 
                            placeholder="email@example.com" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1 uppercase tracking-wider">Password</label>
                        <input type="password" name="password" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#067451] focus:border-transparent outline-none text-sm font-medium" 
                            placeholder="••••••••" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-800 mb-1 uppercase tracking-wider">Confirm Password</label>
                        <input type="password" name="password_confirmation" 
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#067451] focus:border-transparent outline-none text-sm font-medium" 
                            placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-primary w-full text-white py-4 rounded-xl font-bold text-lg shadow-xl shadow-emerald-900/10 mt-4">
                        Register Now
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-gray-500 font-semibold text-sm">
                        Already have an account? <a href="{{ route('login') }}" class="text-[#067451] font-extrabold hover:underline">Log in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>