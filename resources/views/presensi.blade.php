@extends('layouts.app')

@section('content')
    <!-- HEADER PRESENSI -->
    <div class="bg-[#00B69B] text-white p-8 rounded-3xl mb-8 card-shadow relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-2xl font-black mb-1">Presensi Masuk</h1>
            <p id="realtime-date" class="opacity-90 text-sm">Memuat tanggal...</p>
        </div>
        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full"></div>
    </div>

    <!-- JAM REALTIME -->
    <div class="text-center mb-10 flex flex-col items-center">
        <div id="realtime-clock" class="text-6xl font-black text-gray-900 tracking-tighter mb-2">00.00.00</div>
        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-6">Waktu Saat Ini</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- LOKASI GPS -->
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

        <!-- WEBCAM & PRATINJAU FOTO -->
        <div class="bg-white p-6 rounded-3xl border border-gray-100 card-shadow flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-gray-100 text-gray-500 p-4 rounded-2xl flex items-center justify-center">
                        <i data-lucide="camera" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Foto Selfie</h3>
                </div>
                <span id="photo-status" class="text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-600">
                    Belum Ambil Foto
                </span>
            </div>
            
            <div id="webcam-container" class="flex-1 bg-black rounded-3xl overflow-hidden min-h-[250px] flex items-center justify-center"></div>
            
            <div class="flex gap-2">
                <button onclick="takeSnapshot()" class="flex-1 py-3 bg-gray-800 text-white rounded-xl text-sm font-bold hover:bg-black transition-all flex items-center justify-center gap-2">
                    <i data-lucide="aperture" class="w-4 h-4"></i> Ambil Foto 
                </button>
                <button onclick="resetCamera()" id="btn-reset" class="hidden px-4 py-3 bg-gray-100 text-gray-600 rounded-xl text-sm font-bold hover:bg-gray-200 transition-all">
                    Ulangi
                </button>
            </div>
        </div>
    </div>

    <!-- CATATAN & SUBMIT -->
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
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        });

        // 1. SKRIP JAM REALTIME
        function updateTime() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            
            const clockEl = document.getElementById('realtime-clock');
            if(clockEl) clockEl.innerText = `${jam}.${menit}.${detik}`;
            
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateEl = document.getElementById('realtime-date');
            if(dateEl) dateEl.innerText = now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateTime, 1000);
        updateTime();

        // 2. SKRIP GEOLOKASI GPS
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                const locEl = document.getElementById('location-display');
                if(locEl) locEl.innerText = `${lat}, ${lng}`;
            }, function(error) {
                alert("Gagal mengambil lokasi GPS: " + error.message);
            });
        }

      // CONFIG WEBCAM (Ubah flip_horiz jadi false)
Webcam.set({
    width: 400,
    height: 300,
    image_format: 'jpeg',
    jpeg_quality: 90,
    flip_horiz: false // <--- Diubah jadi false agar tidak double mirror
});
Webcam.attach('#webcam-container');

var image_data = "";

function takeSnapshot() {
    Webcam.snap(function(data_uri) {
        image_data = data_uri;
        
        // Tampilkan hasil jepretan langsung di container tanpa double image
        document.getElementById('webcam-container').innerHTML = '<img src="' + data_uri + '" class="w-full h-full object-cover rounded-3xl"/>';
        
        // Ubah status badge
        const statusEl = document.getElementById('photo-status');
        if(statusEl) {
            statusEl.innerText = 'Foto Berhasil Diambil';
            statusEl.className = 'text-xs font-bold px-3 py-1 rounded-full bg-emerald-50 text-emerald-600';
        }
        
        // Tampilkan tombol ulangi
        const btnReset = document.getElementById('btn-reset');
        if(btnReset) btnReset.classList.remove('hidden');
    });
}

function resetCamera() {
    image_data = "";
    
    // Kembalikan webcam ke mode kamera live
    document.getElementById('webcam-container').innerHTML = '';
    Webcam.attach('#webcam-container');
    
    // Reset status badge
    const statusEl = document.getElementById('photo-status');
    if(statusEl) {
        statusEl.innerText = 'Belum Ambil Foto';
        statusEl.className = 'text-xs font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-600';
    }
    
    // Sembunyikan tombol ulangi
    const btnReset = document.getElementById('btn-reset');
    if(btnReset) btnReset.classList.add('hidden');
}
        // 4. SKRIP SUBMIT DATA PRESENSI VIA AJAX
        function submitPresensi() {
            if (image_data == "") {
                alert("Silakan ambil foto selfie terlebih dahulu sebelum submit!");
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
                    alert(data.success);
                    window.location.href = "{{ url('/rekap-absensi') }}";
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