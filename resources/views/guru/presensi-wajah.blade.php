
@extends('layouts.guru')

@section('title', 'Presensi Wajah')
@section('page-title', 'Presensi Wajah')

@push('styles')
<style>
    .face-page {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    .face-navigation {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .back-dashboard {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 15px;
        border-radius: 10px;
        background: #E8EEFF;
        color: #365FB6;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .face-grid {
        display: grid;
        grid-template-columns: 1.2fr .8fr;
        gap: 18px;
    }

    .face-card {
        min-width: 0;
        padding: 22px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }

    .face-card h3 {
        margin-bottom: 6px;
        color: #24314E;
        font-size: 16px;
    }

    .face-card p {
        color: #8290AA;
        font-size: 12px;
        line-height: 1.6;
    }

    .camera-box {
        position: relative;
        width: 100%;
        min-height: 300px;
        margin-top: 18px;
        overflow: hidden;
        border-radius: 14px;
        background: #18233D;
    }

    #camera {
        display: block;
        width: 100%;
        min-height: 300px;
        max-height: 430px;
        object-fit: cover;
        transform: scaleX(-1);
    }

    .camera-placeholder {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        color: #fff;
        text-align: center;
        font-size: 13px;
        pointer-events: none;
    }

    .camera-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }

    .face-guide {
        width: 190px;
        height: 230px;
        border: 2px solid rgba(255,255,255,.85);
        border-radius: 48% 48% 42% 42%;
        box-shadow: 0 0 0 999px rgba(10,20,40,.12);
    }

    .camera-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 15px;
    }

    .face-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 10px 16px;
        border: 0;
        border-radius: 10px;
        color: #fff;
        background: #5279D6;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .face-button.secondary {
        color: #365FB6;
        background: #E8EEFF;
    }

    .face-button.orange {
        background: #E9A347;
    }

    .face-button.red {
        background: #D96B78;
    }

    .face-button:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .face-message {
        display: none;
        margin-top: 14px;
        padding: 12px;
        border-radius: 10px;
        font-size: 12px;
        line-height: 1.5;
    }

    .face-message.success {
        display: block;
        color: #28765D;
        background: #DDF3E9;
    }

    .face-message.error {
        display: block;
        color: #A33C4A;
        background: #FCE7EB;
    }

    .face-message.info {
        display: block;
        color: #315BB0;
        background: #E8EEFF;
    }

    .face-info {
        display: grid;
        gap: 12px;
        margin-top: 18px;
    }

    .face-info-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 13px;
        border: 1px solid #E8ECF5;
        border-radius: 11px;
        background: #F8F9FD;
        font-size: 12px;
    }

    .face-info-item span {
        color: #71809B;
    }

    .face-info-item strong {
        color: #263858;
        text-align: right;
    }

    .face-table-wrapper {
        width: 100%;
        margin-top: 18px;
        overflow-x: auto;
    }

    .face-table {
        width: 100%;
        min-width: 550px;
        border-collapse: collapse;
    }

    .face-table th,
    .face-table td {
        padding: 12px;
        border-bottom: 1px solid #EEF0F6;
        text-align: left;
        font-size: 11px;
    }

    .face-table th {
        color: #4B5D84;
        background: #E8EEFF;
    }

    .face-table td {
        color: #53617D;
    }

    .face-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        background: #E8EEFF;
        color: #315BB0;
        font-size: 10px;
        font-weight: 700;
    }

    .face-instructions {
        margin-top: 16px;
        padding: 13px;
        border-radius: 11px;
        background: #F1F5FF;
        color: #536A9A;
        font-size: 11px;
        line-height: 1.8;
    }

    @media (max-width: 850px) {
        .face-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 550px) {
        .face-card {
            padding: 15px;
        }

        .camera-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .face-button {
            padding: 10px;
            font-size: 11px;
        }

        .face-navigation {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="face-page">

    <div class="face-navigation">
        <div>
            <h3 style="color:#24314E;font-size:17px;">Presensi Wajah</h3>
            <p style="color:#8290AA;font-size:11px;margin-top:4px;">
                Sistem presensi guru menggunakan pengenalan wajah LBPH.
            </p>
        </div>

        <a href="{{ route('guru.dashboard') }}" class="back-dashboard">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="face-message success" style="display:block;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="face-message error" style="display:block;">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="face-message error" style="display:block;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="face-grid">

        <div class="face-card">

            <h3>Presensi Menggunakan Wajah</h3>

            <p>
                Arahkan wajah ke kamera. Pastikan wajah terlihat jelas,
                berada di tengah bingkai, dan mendapatkan pencahayaan cukup.
            </p>

            <div class="camera-box">

                <video id="camera" autoplay playsinline muted></video>

                <div class="camera-placeholder" id="cameraPlaceholder">
                    Kamera belum diaktifkan
                </div>

                <div class="camera-overlay">
                    <div class="face-guide"></div>
                </div>

            </div>

            <canvas id="captureCanvas" style="display:none;"></canvas>

            <div class="camera-actions">

                <button type="button" class="face-button" id="startCamera">
                    Aktifkan Kamera
                </button>

                <button type="button" class="face-button secondary" id="stopCamera">
                    Matikan Kamera
                </button>

                <button type="button" class="face-button orange" id="captureFace">
                    Ambil Gambar
                </button>

            </div>

            <div id="cameraMessage" class="face-message"></div>

            <div class="face-instructions">
                <strong>Petunjuk penggunaan:</strong>
                <br>
                1. Aktifkan kamera terlebih dahulu.
                <br>
                2. Posisikan wajah di dalam bingkai.
                <br>
                3. Klik Ambil Gambar.
                <br>
                4. Pilih pendaftaran wajah, presensi masuk, atau presensi pulang.
                <br>
                5. Untuk pendaftaran, ambil beberapa sampel dengan posisi wajah berbeda.
            </div>

            <div class="camera-actions">

                <button type="button" class="face-button" id="enrollFace">
                    Daftarkan Sampel Wajah
                </button>

                <button type="button" class="face-button secondary" id="checkIn">
                    Presensi Masuk
                </button>

                <button type="button" class="face-button secondary" id="checkOut">
                    Presensi Pulang
                </button>

            </div>

        </div>

        <div class="face-card">

            <h3>Informasi Presensi</h3>

            <p>
                Status pendaftaran wajah dan catatan presensi hari ini.
            </p>

            <div class="face-info">

                <div class="face-info-item">
                    <span>Status Wajah</span>
                    <strong>
                        {{ $faceProfile && $faceProfile->is_active ? 'Terdaftar' : 'Belum Terdaftar' }}
                    </strong>
                </div>

                <div class="face-info-item">
                    <span>Jumlah Sampel</span>
                    <strong>{{ $faceProfile->sample_count ?? 0 }} gambar</strong>
                </div>

                <div class="face-info-item">
                    <span>Jam Masuk</span>
                    <strong>
                        {{ $todayAttendance?->check_in ?? '--:--' }}
                    </strong>
                </div>

                <div class="face-info-item">
                    <span>Jam Pulang</span>
                    <strong>
                        {{ $todayAttendance?->check_out ?? '--:--' }}
                    </strong>
                </div>

                <div class="face-info-item">
                    <span>Status Hari Ini</span>
                    <strong>
                        {{ $todayAttendance?->status ?? 'Belum Presensi' }}
                    </strong>
                </div>

            </div>

        </div>

    </div>

    <div class="face-card" style="margin-top:18px;">

        <h3>Riwayat Presensi Terakhir</h3>

        <p>Riwayat presensi akun yang sedang login.</p>

        <div class="face-table-wrapper">

            <table class="face-table">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($recentAttendances as $attendance)

                        <tr>
                            <td>
                                {{ \Carbon\Carbon::parse($attendance->attendance_date)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $attendance->check_in ?? '--:--' }}
                            </td>

                            <td>
                                {{ $attendance->check_out ?? '--:--' }}
                            </td>

                            <td>
                                <span class="face-status">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" style="text-align:center;">
                                Belum ada riwayat presensi.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const video = document.getElementById('camera');
    const canvas = document.getElementById('captureCanvas');
    const cameraMessage = document.getElementById('cameraMessage');
    const cameraPlaceholder = document.getElementById('cameraPlaceholder');

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const enrollUrl = @json(route('guru.presensi-wajah.enroll'));
    const checkInUrl = @json(route('guru.presensi-wajah.check-in'));
    const checkOutUrl = @json(route('guru.presensi-wajah.check-out'));

    let cameraStream = null;
    let capturedBlob = null;
    let processing = false;

    function showMessage(message, type = 'success') {
        cameraMessage.textContent = message;
        cameraMessage.className = 'face-message ' + type;
    }

    async function startCamera() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            showMessage(
                'Browser tidak mendukung akses kamera. Gunakan localhost atau HTTPS.',
                'error'
            );
            return;
        }

        try {
            if (cameraStream) {
                stopCamera(false);
            }

            cameraStream = await navigator.mediaDevices.getUserMedia({
                video: {
                    facingMode: 'user',
                    width: { ideal: 1280 },
                    height: { ideal: 720 }
                },
                audio: false
            });

            video.srcObject = cameraStream;

            await video.play();

            cameraPlaceholder.style.display = 'none';
            capturedBlob = null;

            showMessage('Kamera berhasil diaktifkan.', 'success');

        } catch (error) {
            showMessage(
                'Kamera tidak dapat diakses. Periksa izin kamera browser dan pastikan kamera tidak digunakan aplikasi lain.',
                'error'
            );
        }
    }

    function stopCamera(showStatus = true) {
        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
        }

        video.srcObject = null;
        cameraPlaceholder.style.display = 'flex';
        capturedBlob = null;

        if (showStatus) {
            showMessage('Kamera berhasil dimatikan.', 'info');
        }
    }

    function captureFace() {
        if (!cameraStream || video.videoWidth === 0) {
            showMessage('Aktifkan kamera terlebih dahulu.', 'error');
            return;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;

        const context = canvas.getContext('2d');

        context.save();
        context.translate(canvas.width, 0);
        context.scale(-1, 1);
        context.drawImage(video, 0, 0, canvas.width, canvas.height);
        context.restore();

        canvas.toBlob(blob => {
            if (!blob) {
                showMessage('Gagal mengambil gambar wajah.', 'error');
                return;
            }

            capturedBlob = blob;

            showMessage(
                'Gambar wajah berhasil diambil. Silakan pilih tindakan berikutnya.',
                'success'
            );
        }, 'image/jpeg', 0.9);
    }

    async function sendImage(url) {
        if (processing) {
            return;
        }

        if (!capturedBlob) {
            showMessage('Ambil gambar wajah terlebih dahulu.', 'error');
            return;
        }

        if (!csrfToken) {
            showMessage(
                'Token keamanan tidak ditemukan. Tambahkan meta CSRF pada layout utama.',
                'error'
            );
            return;
        }

        const formData = new FormData();

        formData.append('image', capturedBlob, 'face.jpg');

        processing = true;

        const buttons = [
            document.getElementById('enrollFace'),
            document.getElementById('checkIn'),
            document.getElementById('checkOut')
        ];

        buttons.forEach(button => button.disabled = true);

        try {
            showMessage('Sedang memproses gambar wajah...', 'info');

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                showMessage(
                    result.message || 'Proses presensi gagal.',
                    'error'
                );
                return;
            }

            showMessage(
                result.message || 'Proses berhasil.',
                'success'
            );

            setTimeout(() => {
                window.location.reload();
            }, 1500);

        } catch (error) {
            showMessage(
                'Tidak dapat menghubungi server Laravel atau layanan pengenalan wajah.',
                'error'
            );
        } finally {
            processing = false;
            buttons.forEach(button => button.disabled = false);
        }
    }

    document.getElementById('startCamera')
        .addEventListener('click', startCamera);

    document.getElementById('stopCamera')
        .addEventListener('click', () => stopCamera());

    document.getElementById('captureFace')
        .addEventListener('click', captureFace);

    document.getElementById('enrollFace')
        .addEventListener('click', () => sendImage(enrollUrl));

    document.getElementById('checkIn')
        .addEventListener('click', () => sendImage(checkInUrl));

    document.getElementById('checkOut')
        .addEventListener('click', () => sendImage(checkOutUrl));

    window.addEventListener('beforeunload', () => {
        if (cameraStream) {
            cameraStream.getTracks().forEach(track => track.stop());
        }
    });
</script>
@endpush