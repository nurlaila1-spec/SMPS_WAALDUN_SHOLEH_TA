@extends('layouts.guru')

@section('title', 'Notifikasi Telegram')
@section('page-title', 'Notifikasi Telegram')

@section('content')

<style>
    .notification-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .notification-heading {
        padding: 22px;
        border-radius: 15px;
        background: linear-gradient(110deg, #5578CE, #7897E4);
        color: #fff;
    }

    .notification-heading h2 {
        font-size: 19px;
        margin-bottom: 6px;
    }

    .notification-heading p {
        font-size: 12px;
        color: rgba(255,255,255,.88);
    }

    .notification-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .notification-card {
        min-width: 0;
        padding: 21px;
        border: 1px solid #E7EAF3;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(55,79,139,.05);
    }

    .notification-card h3 {
        margin-bottom: 6px;
        color: #1F2A44;
        font-size: 14px;
    }

    .card-description {
        margin-bottom: 18px;
        color: #71809F;
        font-size: 11px;
    }

    .telegram-status {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 12px;
        margin-bottom: 17px;
        border-radius: 20px;
        background: #FFF0DD;
        color: #B96A22;
        font-size: 11px;
        font-weight: 700;
    }

    .telegram-status.connected {
        background: #D8F0E8;
        color: #28765D;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        color: #455778;
        font-size: 11px;
        font-weight: 700;
    }

    .form-control {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #DCE3F2;
        border-radius: 9px;
        outline: none;
        color: #1F2A44;
        background: #FAFBFF;
        font-family: inherit;
        font-size: 12px;
    }

    .form-control:focus {
        border-color: #6688D9;
        box-shadow: 0 0 0 3px rgba(102,136,217,.12);
    }

    .form-help {
        display: block;
        margin-top: 6px;
        color: #8995AB;
        font-size: 10px;
        line-height: 1.5;
    }

    .btn {
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 15px;
        border: 0;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary {
        color: #fff;
        background: #5578CE;
    }

    .btn-primary:hover {
        background: #496FC7;
    }

    .btn-light {
        color: #3459AD;
        background: #E7EEFC;
    }

    .btn-light:hover {
        background: #DCE6FC;
    }

    .preference-list {
        display: flex;
        flex-direction: column;
    }

    .preference-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 14px 0;
        border-bottom: 1px solid #EDF0F6;
    }

    .preference-item:last-child {
        border-bottom: 0;
    }

    .preference-info {
        min-width: 0;
    }

    .preference-info strong {
        display: block;
        color: #263653;
        font-size: 12px;
    }

    .preference-info span {
        display: block;
        margin-top: 4px;
        color: #8995AB;
        font-size: 10px;
    }

    .switch {
        position: relative;
        width: 42px;
        height: 23px;
        flex-shrink: 0;
    }

    .switch input {
        width: 0;
        height: 0;
        opacity: 0;
    }

    .switch-slider {
        position: absolute;
        inset: 0;
        border-radius: 20px;
        background: #D8DEEA;
        cursor: pointer;
        transition: .2s;
    }

    .switch-slider::before {
        content: "";
        position: absolute;
        width: 17px;
        height: 17px;
        left: 3px;
        top: 3px;
        border-radius: 50%;
        background: #fff;
        transition: .2s;
    }

    .switch input:checked + .switch-slider {
        background: #6688D9;
    }

    .switch input:checked + .switch-slider::before {
        transform: translateX(19px);
    }

    .alert {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 12px;
    }

    .alert-success {
        color: #28765D;
        background: #D8F0E8;
    }

    .alert-error {
        color: #BD5360;
        background: #FCE7EA;
    }

    .validation-errors {
        margin-top: 8px;
        color: #BD5360;
        font-size: 11px;
    }

    .history-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
    }

    .history-table th {
        padding: 12px;
        color: #455778;
        background: #E7EEFC;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
    }

    .history-table th:first-child {
        border-radius: 8px 0 0 8px;
    }

    .history-table th:last-child {
        border-radius: 0 8px 8px 0;
    }

    .history-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #EDF0F6;
        color: #52627F;
        font-size: 11px;
        vertical-align: top;
    }

    .status-label {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-success {
        color: #28765D;
        background: #D8F0E8;
    }

    .status-failed {
        color: #BD5360;
        background: #FCE7EA;
    }

    .status-pending {
        color: #B96A22;
        background: #FFF0DD;
    }

    .empty-history {
        padding: 25px;
        color: #8995AB;
        text-align: center;
        font-size: 11px;
    }

    .pagination-wrapper {
        margin-top: 15px;
    }

    .security-note {
        padding: 14px;
        border-radius: 10px;
        color: #536789;
        background: #F1F5FF;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 900px) {
        .notification-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="notification-page">

    <div class="notification-heading">
        <h2>Pengaturan Notifikasi Telegram</h2>
        <p>Kelola koneksi Telegram dan pemberitahuan sistem presensi milikmu.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            Periksa kembali data yang kamu masukkan.
            <div class="validation-errors">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="notification-grid">

        <div class="notification-card">
            <h3>Integrasi Telegram</h3>
            <p class="card-description">
                Hubungkan akun Telegram untuk menerima pemberitahuan presensi.
            </p>

            @if($user->telegram_chat_id)
                <div class="telegram-status connected">
                    ✓ Chat ID tersimpan
                </div>
            @else
                <div class="telegram-status">
                    ! Belum terhubung
                </div>
            @endif

            <form action="{{ route('guru.notifikasi.chat-id') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="telegram_chat_id">Chat ID Telegram</label>
                    <input
                        type="text"
                        name="telegram_chat_id"
                        id="telegram_chat_id"
                        class="form-control"
                        value="{{ old('telegram_chat_id', $user->telegram_chat_id) }}"
                        placeholder="Masukkan Chat ID Telegram"
                        required
                    >
                    <span class="form-help">
                        Masukkan Chat ID yang diperoleh dari bot Telegram.
                    </span>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Chat ID
                </button>
            </form>

            <div style="height: 14px;"></div>

            <form action="{{ route('guru.notifikasi.test') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="btn btn-light"
                    {{ empty($user->telegram_chat_id) ? 'disabled' : '' }}
                >
                    Kirim Pesan Percobaan
                </button>
            </form>
        </div>

        <div class="notification-card">
            <h3>Keamanan Notifikasi</h3>
            <p class="card-description">
                Ketentuan perlindungan informasi akun Telegram.
            </p>

            <div class="security-note">
                <strong>Perlindungan akun</strong>
                <ul style="padding-left: 18px; margin-top: 8px;">
                    <li>Chat ID hanya disimpan pada akun pengguna yang sedang login.</li>
                    <li>Pengguna hanya dapat mengubah preferensi miliknya sendiri.</li>
                    <li>Token Telegram Bot disimpan di konfigurasi server.</li>
                    <li>Pesan tidak memuat password atau data biometrik.</li>
                    <li>Riwayat pesan hanya dapat dilihat oleh pemilik akun.</li>
                </ul>
            </div>
        </div>

    </div>

    <div class="notification-card">
        <h3>Preferensi Notifikasi</h3>
        <p class="card-description">
            Pilih jenis pemberitahuan yang ingin kamu terima melalui Telegram.
        </p>

        <form action="{{ route('guru.notifikasi.preferences') }}" method="POST">
            @csrf

            <div class="preference-list">

                <div class="preference-item">
                    <div class="preference-info">
                        <strong>Presensi Berhasil</strong>
                        <span>Pemberitahuan setelah presensi masuk berhasil.</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="attendance_success" value="0">
                        <input
                            type="checkbox"
                            name="attendance_success"
                            value="1"
                            {{ $preferences->attendance_success ? 'checked' : '' }}
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <strong>Notifikasi Keterlambatan</strong>
                        <span>Pemberitahuan ketika presensi masuk melewati batas waktu.</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="late_attendance" value="0">
                        <input
                            type="checkbox"
                            name="late_attendance"
                            value="1"
                            {{ $preferences->late_attendance ? 'checked' : '' }}
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <strong>Pengingat Belum Presensi</strong>
                        <span>Pengingat ketika belum tercatat presensi pada batas waktu sistem.</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="absence_reminder" value="0">
                        <input
                            type="checkbox"
                            name="absence_reminder"
                            value="1"
                            {{ $preferences->absence_reminder ? 'checked' : '' }}
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <strong>Pembaruan Pengajuan Izin</strong>
                        <span>Pemberitahuan ketika pengajuan izin berubah status.</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="leave_updates" value="0">
                        <input
                            type="checkbox"
                            name="leave_updates"
                            value="1"
                            {{ $preferences->leave_updates ? 'checked' : '' }}
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

                <div class="preference-item">
                    <div class="preference-info">
                        <strong>Informasi Sistem</strong>
                        <span>Pemberitahuan terkait informasi dan pemeliharaan sistem.</span>
                    </div>

                    <label class="switch">
                        <input type="hidden" name="system_updates" value="0">
                        <input
                            type="checkbox"
                            name="system_updates"
                            value="1"
                            {{ $preferences->system_updates ? 'checked' : '' }}
                        >
                        <span class="switch-slider"></span>
                    </label>
                </div>

            </div>

            <button type="submit" class="btn btn-primary" style="margin-top: 15px;">
                Simpan Pengaturan
            </button>
        </form>
    </div>

    <div class="notification-card">
        <h3>Riwayat Notifikasi</h3>
        <p class="card-description">
            Daftar pengiriman pesan Telegram pada akunmu.
        </p>

        <div class="history-table-wrapper">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>JENIS NOTIFIKASI</th>
                        <th>PENERIMA</th>
                        <th>STATUS</th>
                        <th>KETERANGAN</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->timezone('Asia/Makassar')->format('d/m/Y H:i') }}</td>

                            <td>
                                {{ ucwords(str_replace('_', ' ', $log->notification_type)) }}
                            </td>

                            <td>
                                {{ $log->recipient_chat_id ?: '-' }}
                            </td>

                            <td>
                                @if($log->status === 'success')
                                    <span class="status-label status-success">Berhasil</span>
                                @elseif($log->status === 'failed')
                                    <span class="status-label status-failed">Gagal</span>
                                @else
                                    <span class="status-label status-pending">Menunggu</span>
                                @endif
                            </td>

                            <td>
                                {{ $log->error_message ?: ($log->sent_at ? 'Pesan terkirim' : 'Belum terkirim') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-history">
                                Belum ada riwayat pengiriman notifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $logs->links() }}
        </div>
    </div>

</div>

@endsection