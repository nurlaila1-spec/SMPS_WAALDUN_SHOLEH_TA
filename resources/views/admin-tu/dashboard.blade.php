
@extends('layouts.admin-tu')

@section('title', 'Dashboard Admin TU')
@section('page-heading', 'Dashboard Admin TU')

@push('styles')
<style>
    .welcome {
        padding: 25px;
        margin-bottom: 22px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(110deg, #6688E5, #A9A5F0);
    }

    .welcome h2 {
        margin-bottom: 7px;
        color: white;
        font-size: 22px;
    }

    .welcome p {
        color: white;
        font-size: 12px;
    }

    .section-title {
        margin-bottom: 14px;
        color: #253653;
        font-size: 16px;
        font-weight: 800;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 22px;
    }

    .stat {
        padding: 18px;
        border: 1px solid #E6EAF2;
        border-radius: 14px;
        background: white;
    }

    .stat span {
        display: block;
        margin-bottom: 12px;
        color: #71809C;
        font-size: 11px;
    }

    .stat strong {
        color: #263653;
        font-size: 25px;
    }

    .panel {
        min-width: 0;
        padding: 20px;
        margin-bottom: 18px;
        border: 1px solid #E6EAF2;
        border-radius: 15px;
        background: white;
    }

    .panel h3 {
        margin-bottom: 16px;
        color: #263653;
        font-size: 15px;
        font-weight: 800;
    }

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    th {
        padding: 12px;
        color: #66758F;
        background: #F3F6FC;
        font-size: 10px;
        text-align: left;
        white-space: nowrap;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #EDF0F5;
        color: #4B5B76;
        font-size: 11px;
        vertical-align: middle;
    }

    .status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        color: #A87324;
        background: #FFF0D9;
        font-size: 10px;
        font-weight: 700;
    }

    .btn {
        display: inline-block;
        padding: 9px 13px;
        border: 0;
        border-radius: 7px;
        color: white;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn:hover {
        opacity: .85;
    }

    .btn-blue {
        background: #6688D9;
    }

    .btn-green {
        background: #2BA879;
    }

    .btn-red {
        background: #DB626C;
    }

    .btn-gray {
        color: #65738C;
        background: #EDF0F5;
    }

    .btn:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .action-form {
        display: grid;
        gap: 7px;
        min-width: 170px;
    }

    .action-form form {
        display: grid;
        gap: 7px;
    }

    .action-form textarea {
        width: 100%;
        min-height: 55px;
        padding: 8px;
        border: 1px solid #DDE3ED;
        border-radius: 7px;
        font-family: inherit;
        font-size: 10px;
        resize: vertical;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .empty {
        padding: 25px;
        color: #8793A8;
        text-align: center;
    }

    .alert {
        padding: 12px 15px;
        margin-bottom: 16px;
        border-radius: 9px;
        font-size: 12px;
    }

    .alert-success {
        color: #23774D;
        background: #E2F5E9;
    }

    .alert-danger {
        color: #B83F4C;
        background: #FFE8E9;
    }

    .pagination-area {
        margin-top: 17px;
    }

    .chart-list {
        display: grid;
        gap: 15px;
    }

    .chart-row {
        display: grid;
        grid-template-columns: 120px 1fr 35px;
        align-items: center;
        gap: 12px;
        color: #61708A;
        font-size: 11px;
    }

    .chart-track {
        height: 11px;
        overflow: hidden;
        border-radius: 20px;
        background: #EDF0F6;
    }

    .chart-fill {
        height: 100%;
        border-radius: 20px;
    }

    .activity-row {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 0;
        border-bottom: 1px solid #EDF0F5;
        color: #52617B;
        font-size: 11px;
    }

    .activity-row:last-child {
        border-bottom: 0;
    }

    .dashboard-columns {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .leave-teacher strong,
    .leave-teacher span {
        display: block;
    }

    .leave-teacher strong {
        color: #334361;
        font-size: 11px;
    }

    .leave-teacher span {
        margin-top: 4px;
        color: #8793A9;
        font-size: 10px;
    }

    .leave-reason {
        max-width: 220px;
        white-space: normal;
        line-height: 1.6;
    }

    .leave-attachment {
        color: #4778D5;
        font-weight: 700;
        text-decoration: none;
    }

    .leave-attachment:hover {
        text-decoration: underline;
    }

    .leave-actions {
        display: grid;
        gap: 8px;
        min-width: 180px;
        margin-bottom: 10px;
    }

    .leave-actions textarea {
        width: 100%;
        min-height: 55px;
        padding: 8px;
        border: 1px solid #DDE3ED;
        border-radius: 7px;
        font-family: inherit;
        font-size: 10px;
        resize: vertical;
    }

    .leave-action-buttons {
        display: flex;
        gap: 6px;
    }

    .reminder-box {
        display: grid;
        gap: 15px;
    }

    .reminder-description {
        color: #71809C;
        font-size: 12px;
        line-height: 1.7;
    }

    .reminder-warning {
        padding: 13px;
        border-radius: 9px;
        color: #A87324;
        background: #FFF0D9;
        font-size: 12px;
    }

    .table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .select-all {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #52617B;
        font-size: 11px;
        cursor: pointer;
    }

    .select-all input,
    .pilih-guru {
        width: 16px;
        height: 16px;
        accent-color: #6688D9;
        cursor: pointer;
    }

    .pilih-guru:disabled {
        cursor: not-allowed;
    }

    .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .badge-green {
        color: #23774D;
        background: #E2F5E9;
    }

    .badge-red {
        color: #B83F4C;
        background: #FFE8E9;
    }

    .badge-yellow {
        color: #A87324;
        background: #FFF0D9;
    }

    .badge-gray {
        color: #65738C;
        background: #EDF0F5;
    }

    #pengingat,
    #daftar-belum-presensi,
    #riwayat-notifikasi {
        scroll-margin-top: 25px;
    }

    #daftar-belum-presensi {
        scroll-margin-top: 25px;
    }

    @media(max-width: 1150px) {
        .stats {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media(max-width: 850px) {
        .dashboard-columns {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 550px) {
        .stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .stat {
            padding: 13px;
        }

        .stat strong {
            font-size: 21px;
        }

        .panel {
            padding: 14px;
        }

        .chart-row {
            grid-template-columns: 90px 1fr 25px;
            gap: 7px;
        }

        .table-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    #daftar-belum-presensi {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    #daftar-belum-presensi form {
        width: 100%;
        max-width: 100%;
    }

    #daftar-belum-presensi .table-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
    }

    #daftar-belum-presensi .table-toolbar button {
        max-width: 100%;
        white-space: normal;
    }

    #daftar-belum-presensi .table-scroll {
        width: 100%;
        max-width: 100%;
        overflow-x: auto;
    }
</style>
@endpush

@section('content')

<div class="welcome">
    <h2>Selamat Datang, {{ Auth::user()->name ?? 'Admin TU' }}!</h2>
    <p>
        Kelola presensi guru dan pengajuan izin SMPS Waladun Sholeh.
        Tanggal:
        {{ \Carbon\Carbon::parse($today)->locale('id')->translatedFormat('l, d F Y') }}
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<h3 class="section-title">Ringkasan Presensi Guru</h3>

<div class="stats">
    <div class="stat">
        <span>Jumlah Guru</span>
        <strong>{{ $totalGuru }}</strong>
    </div>

    <div class="stat">
        <span>Sudah Presensi</span>
        <strong>{{ $totalHadir }}</strong>
    </div>

    <div class="stat">
        <span>Terlambat</span>
        <strong>{{ $terlambat }}</strong>
    </div>

    <div class="stat">
        <span>Belum Presensi</span>
        <strong>{{ $belumPresensi }}</strong>
    </div>

    <div class="stat">
        <span>Menunggu Izin</span>
        <strong>{{ $menungguIzin }}</strong>
    </div>
</div>

<div class="dashboard-columns">

    <div class="panel">
        <h3>Grafik Kehadiran Guru</h3>

        @php
            $maksimumGrafik = max($totalGuru, 1);
            $tepatWaktu = max($totalHadir - $terlambat, 0);
        @endphp

        <div class="chart-list">

            <div class="chart-row">
                <span>Hadir tepat waktu</span>
                <div class="chart-track">
                    <div class="chart-fill"
                        style="width:{{ min(100, ($tepatWaktu / $maksimumGrafik) * 100) }}%;background:#2BA879;">
                    </div>
                </div>
                <strong>{{ $tepatWaktu }}</strong>
            </div>

            <div class="chart-row">
                <span>Terlambat</span>
                <div class="chart-track">
                    <div class="chart-fill"
                        style="width:{{ min(100, ($terlambat / $maksimumGrafik) * 100) }}%;background:#F0B64A;">
                    </div>
                </div>
                <strong>{{ $terlambat }}</strong>
            </div>

            <div class="chart-row">
                <span>Belum presensi</span>
                <div class="chart-track">
                    <div class="chart-fill"
                        style="width:{{ min(100, ($belumPresensi / $maksimumGrafik) * 100) }}%;background:#E56B75;">
                    </div>
                </div>
                <strong>{{ $belumPresensi }}</strong>
            </div>

        </div>
    </div>

    <div class="panel" id="pengingat">
        <h3>Pengingat Presensi Telegram</h3>

        <div class="reminder-box">

            <p class="reminder-description">
                Kirim pemberitahuan melalui Telegram kepada guru
                yang belum melakukan presensi hari ini.
            </p>

            <div class="reminder-warning">
                {{ $belumPresensi }} guru belum melakukan presensi hari ini.
            </div>

            @if($belumPresensi > 0)
                <a href="#daftar-belum-presensi" class="btn btn-blue">
                    Lihat Guru Belum Presensi
                </a>
            @else
                <span class="badge badge-green">
                    Semua guru sudah melakukan presensi.
                </span>
            @endif

        </div>
    </div>

</div>

<div class="panel" id="daftar-belum-presensi">

    <h3>Daftar Guru Belum Presensi</h3>

    <form action="{{ route('admin-tu.kirim-pengingat') }}" method="POST">
        @csrf

        <div class="table-toolbar">

            <label class="select-all">
                <input type="checkbox" id="pilih-semua">
                Pilih semua guru
            </label>

            <button
                type="submit"
                class="btn btn-blue"
                onclick="return confirm('Kirim pengingat Telegram kepada guru yang dipilih?')">
                Kirim Pengingat
            </button>

        </div>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Pilih</th>
                        <th>Nama Guru</th>
                        <th>Status Presensi</th>
                        <th>Status Pengingat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($belumAbsen as $teacher)
                        <tr>
                            <td>
                                <input
                                    type="checkbox"
                                    name="teacher_ids[]"
                                    value="{{ $teacher->id }}"
                                    class="pilih-guru"
                                    {{ $teacher->sudah_diingatkan || !$teacher->telegram_chat_id ? 'disabled' : '' }}>
                            </td>

                            <td>{{ $teacher->name }}</td>

                            <td>
                                <span class="badge badge-red">
                                    Belum Presensi
                                </span>
                            </td>

                            <td>
                                @if(!$teacher->telegram_chat_id)
                                    <span class="badge badge-gray">
                                        Chat ID belum tersedia
                                    </span>
                                @elseif($teacher->sudah_diingatkan)
                                    <span class="badge badge-green">
                                        Sudah dikirim
                                    </span>
                                @else
                                    <span class="badge badge-yellow">
                                        Belum dikirim
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Semua guru sudah melakukan presensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </form>
</div>

<div class="panel" id="pengajuan-izin">

    <h3>Pengajuan Izin Guru</h3>

    <p style="margin-top:-8px;margin-bottom:17px;color:#8793A8;font-size:11px;">
        Periksa dan berikan keputusan terhadap pengajuan izin guru.
    </p>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Guru</th>
                    <th>Jenis Izin</th>
                    <th>Tanggal Izin</th>
                    <th>Alasan</th>
                    <th>Lampiran</th>
                    <th>Keputusan Admin TU</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuanIzin as $item)
                    <tr>
                        <td>
                            {{ $pengajuanIzin->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <div class="leave-teacher">
                                <strong>
                                    {{ $item->user->name ?? 'Guru tidak ditemukan' }}
                                </strong>
                                <span>
                                    {{ $item->user->username ?? '-' }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <span class="status">
                                {{ $item->leave_type }}
                            </span>
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }}
                            <br>
                            sampai
                            <br>
                            {{ \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') }}
                        </td>

                        <td>
                            <div class="leave-reason">
                                {{ $item->reason }}
                            </div>
                        </td>

                        <td>
                            @if($item->attachment)
                                <a
                                    class="leave-attachment"
                                    href="{{ route('admin-tu.pengajuan-izin.attachment', $item->id) }}"
                                    target="_blank"
                                    rel="noopener">
                                    Unduh Lampiran
                                </a>
                            @else
                                <span class="btn btn-gray">
                                    Tidak ada lampiran
                                </span>
                            @endif
                        </td>

                        <td>
                            <form
                                action="{{ route('guru.persetujuan-izin.tu.approve', $item->id) }}"
                                method="POST"
                                class="leave-actions"
                                onsubmit="return confirm('Setujui pengajuan izin guru ini dan teruskan kepada Kepala Sekolah?')">
                                @csrf

                                <textarea
                                    name="tu_note"
                                    maxlength="1000"
                                    placeholder="Catatan Admin TU (opsional)"></textarea>

                                <div class="leave-action-buttons">
                                    <button type="submit" class="btn btn-green">
                                        Setujui
                                    </button>
                                </div>
                            </form>

                            <form
                                action="{{ route('guru.persetujuan-izin.tu.reject', $item->id) }}"
                                method="POST"
                                class="leave-actions"
                                onsubmit="return confirm('Tolak pengajuan izin guru ini?')">
                                @csrf

                                <textarea
                                    name="tu_note"
                                    required
                                    minlength="5"
                                    maxlength="1000"
                                    placeholder="Alasan penolakan wajib diisi"></textarea>

                                <div class="leave-action-buttons">
                                    <button type="submit" class="btn btn-red">
                                        Tolak
                                    </button>
                                </div>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada pengajuan izin yang menunggu verifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengajuanIzin->hasPages())
        <div class="pagination-area">
            {{ $pengajuanIzin->links() }}
        </div>
    @endif

</div>

<div class="dashboard-columns">

    <div class="panel">
        <h3>Aktivitas Presensi Terbaru</h3>

        @forelse($aktivitasPresensi as $aktivitas)
            <div class="activity-row">
                <div>
                    <strong>{{ $aktivitas->name }}</strong>
                    <div style="margin-top:5px;color:#8793A8;">
                        Jam masuk: {{ $aktivitas->check_in ?? '-' }}
                    </div>
                </div>

                <span class="status">
                    {{ $aktivitas->status }}
                </span>
            </div>
        @empty
            <div class="empty">
                Belum ada aktivitas presensi.
            </div>
        @endforelse
    </div>

    <div class="panel" id="riwayat-notifikasi">
        <h3>Riwayat Notifikasi Telegram</h3>

        @forelse($riwayatNotifikasi as $notifikasi)
            <div class="activity-row">
                <div>
                    <strong>{{ $notifikasi->name }}</strong>
                    <div style="margin-top:5px;color:#8793A8;">
                        Pengingat presensi
                    </div>
                </div>

                <span class="status">
                    {{ ucfirst($notifikasi->status) }}
                </span>
            </div>
        @empty
            <div class="empty">
                Belum ada riwayat notifikasi.
            </div>
        @endforelse
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pilihSemua = document.getElementById('pilih-semua');
    const daftarGuru = document.querySelectorAll('.pilih-guru:not(:disabled)');

    if (!pilihSemua) {
        return;
    }

    function perbaruiPilihSemua() {
        pilihSemua.checked = daftarGuru.length > 0 &&
            Array.from(daftarGuru).every(function (checkbox) {
                return checkbox.checked;
            });
    }

    pilihSemua.addEventListener('change', function () {
        daftarGuru.forEach(function (checkbox) {
            checkbox.checked = pilihSemua.checked;
        });
    });

    daftarGuru.forEach(function (checkbox) {
        checkbox.addEventListener('change', perbaruiPilihSemua);
    });

    perbaruiPilihSemua();
});
</script>
@endpush