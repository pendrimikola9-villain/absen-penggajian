@extends('layouts.app')

@section('content')
    <div class="bg-[#00B69B] text-white p-8 rounded-3xl mb-8 card-shadow relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-2xl font-black mb-1">Presensi Masuk</h1>
            <p id="realtime-date" class="opacity-90 text-sm">Memuat tanggal...</p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full"></div>
    </div>

    <div class="text-center mb-10 flex flex-col items-center">
        <div id="realtime-clock" class="text-6xl font-black text-gray-900 tracking-tighter mb-2">00.00.00</div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6">Waktu Saat Ini</p>
        <div class="bg-red-100 text-red-600 px-5 py-2 rounded-full flex items-center gap-2 text-sm font-semibold">
            <span>🕒</span> Terlambat 140 menit
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow flex flex-col gap-5">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="bg-[#00B69B] text-white p-4 rounded-2xl flex items-center justify-center">
                        <i data-lucide="map-pin" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Lokasi GPS</h3>
                        <p id="location-display" class="text-sm text-gray-400">Mendeteksi lokasi...</p>
                    </div>
                </div>
                <div class="bg-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-xs font-bold flex items-center gap-1">
                    <i data-lucide="check-circle-2" class="w-3 h-3"></i> Dalam Radius
                </div>
            </div>
            <div class="bg-gray-50 p-5 rounded-2xl border border-gray-100 space-y-3">
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <i data-lucide="building" class="w-4 h-4 text-gray-400"></i> Kantor Pusat
                </div>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <i data-lucide="maximize" class="w-4 h-4 text-gray-400"></i> Radius 100m
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow flex flex-col gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-gray-100 text-gray-500 p-4 rounded-2xl flex items-center justify-center">
                    <i data-lucide="camera" class="w-6 h-6"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800">Foto Selfie</h3>
            </div>
            <div id="webcam-container" class="flex-1 bg-black rounded-3xl overflow-hidden min-h-[250px]"></div>
            <button onclick="takeSnapshot()" class="w-full py-2 bg-gray-800 text-white rounded-xl text-sm font-bold hover:bg-black transition-all flex items-center justify-center gap-2">
                <i data-lucide="aperture" class="w-4 h-4"></i> Ambil Foto 
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow">
            <label class="block text-sm font-semibold text-gray-700 mb-3">Catatan (Opsional)</label>
            <textarea id="catatan" class="w-full p-4 bg-gray-50 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#00B69B] focus:border-transparent outline-none text-sm h-28" placeholder="Masukkan catatan jika diperlukan..."></textarea>
        </div>
        <div class="flex items-end">
            <button onclick="submitPresensi()" class="w-full bg-[#00B69B] text-white py-5 rounded-2xl font-bold text-lg hover:bg-[#009b84] transition-all card-shadow">
                Submit Presensi
            </button>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>

    <script>
        // --- 1. FUNGSI JAM REALTIME ---
        function updateTime() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('realtime-clock').innerText = `${jam}.${menit}.${detik}`;
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('realtime-date').innerText = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateTime, 1000);
        updateTime();

        // --- 2. FUNGSI GEOLOCATION (GPS) ---
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                document.getElementById('location-display').innerText = `${lat}, ${lng}`;
            }, function(error) {
                alert("Gagal mengambil lokasi: " + error.message);
            });
        }

        // --- 3. FUNGSI WEBCAM (SELFIE) ---
        Webcam.set({
            width: 400,
            height: 300,
            image_format: 'jpeg',
            jpeg_quality: 90,
            flip_horiz: true
        });
        Webcam.attach('#webcam-container');

        var image_data = ""; // Variable penampung foto

        function takeSnapshot() {
            Webcam.snap(function(data_uri) {
                image_data = data_uri; // Simpan foto ke variable
                alert("Foto berhasil diambil!");
            });
        }

        // --- 4. FUNGSI SUBMIT KE DATABASE ---
        function submitPresensi() {
            if (image_data == "") {
                alert("Silakan ambil foto selfie terlebih dahulu!");
                return;
            }

            var lokasi = document.getElementById('location-display').innerText;
            var catatan = document.getElementById('catatan').value;
            
            fetch("{{ route('presensi.store') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    image: image_data,
                    lokasi: lokasi,
                    catatan: catatan
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert("Presensi Berhasil Disimpan!");
                    window.location.href = "{{ url('/dashboard') }}";
                } else {
                    alert("Gagal: " + (data.error || "Terjadi kesalahan"));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Terjadi kesalahan koneksi ke server.");
            });
        }
    </script>
@endsection