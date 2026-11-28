
@extends('layouts.admin-tu')

@section('title', 'Pengingat Presensi')
@section('page-heading', 'Pengingat Presensi')

@push('styles')
<style>
    .reminder-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .page-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .page-heading h2 {
        color: #25365B;
        font-size: 19px;
        font-weight: 800;
    }

    .page-heading p {
        margin-top: 6px;
        color: #8793A8;
        font-size: 12px;
        line-height: 1.6;
    }

    .date-label {
        padding: 10px 14px;
        border: 1px solid #E4EAF5;
        border-radius: 10px;
        color: #5275CA;
        background: white;
        font-size: 11px;
        font-weight: 700;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .summary-card {
        padding: 19px;
        border: 1px solid #E5EAF3;
        border-radius: 15px;
        background: white;
        box-shadow: 0 3px 12px rgba(40, 65, 110, .035);
    }

    .summary-card span {
        display: block;
        color: #8491A8;
        font-size: 11px;
        font-weight: 600;
    }

    .summary-card strong {
        display: block;
        margin-top: 12px;
        color: #25365B;
        font-size: 27px;
        font-weight: 800;
    }

    .summary-card small {
        display: block;
        margin-top: 6px;
        color: #98A3B7;
        font-size: 10px;
    }

    .panel {
        padding: 21px;
        border: 1px solid #E5EAF3;
        border-radius: 15px;
        background: white;
        box-shadow: 0 3px 12px rgba(40, 65, 110, .035);
        min-width: 0;
    }

    .panel-heading {
        margin-bottom: 17px;
    }

    .panel-heading h3 {
        color: #25365B;
        font-size: 15px;
        font-weight: 800;
    }

    .panel-heading p {
        margin-top: 6px;
        color: #8793A8;
        font-size: 11px;
        line-height: 1.6;
    }

    .notice {
        padding: 13px 15px;
        margin-bottom: 17px;
        border-radius: 10px;
        font-size: 11px;
        line-height: 1.7;
    }

    .notice-success {
        color: #247A58;
        background: #E8F7EF;
        border: 1px solid #CDEDDD;
    }

    .notice-error {
        color: #B7434C;
        background: #FFF0F1;
        border: 1px solid #F6D4D7;
    }

    .notice-info {
        color: #456FC6;
        background: #EEF3FF;
        border: 1px solid #DCE6FC;
    }

    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }

    .select-all {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #52617D;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .select-all input,
    .teacher-checkbox {
        width: 16px;
        height: 16px;
        accent-color: #5278D0;
        cursor: pointer;
    }

    .btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 16px;
        border: 0;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-primary {
        color: white;
        background: #5578CE;
    }

    .btn-primary:hover {
        background: #4267BF;
    }

    .btn-primary:disabled {
        opacity: .5;
        cursor: not-allowed;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .reminder-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .reminder-table th {
        padding: 13px 12px;
        color: #52617D;
        background: #F1F4FA;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .reminder-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #EDF0F6;
        color: #52617D;
        font-size: 11px;
        vertical-align: middle;
    }

    .reminder-table tr:last-child td {
        border-bottom: 0;
    }

    .teacher-name {
        color: #34496F;
        font-weight: 700;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-red {
        color: #C84B55;
        background: #FDE8EA;
    }

    .badge-green {
        color: #25805B;
        background: #E5F6ED;
    }

    .badge-yellow {
        color: #A87922;
        background: #FFF3D9;
    }

    .badge-gray {
        color: #63738F;
        background: #EDF0F5;
    }

    .empty {
        padding: 30px 15px !important;
        color: #8793A8 !important;
        text-align: center;
    }

    .history-status {
        text-transform: capitalize;
    }

    .bottom-note {
        color: #8793A8;
        font-size: 10px;
        line-height: 1.7;
    }

    @media(max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 550px) {
        .summary-grid {
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .summary-card {
            padding: 14px;
        }

        .summary-card strong {
            font-size: 23px;
        }

        .panel {
            padding: 15px;
        }

        .page-heading h2 {
            font-size: 16px;
        }

        .toolbar {
            align-items: stretch;
        }

        .toolbar .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="reminder-page">

    <div class="page-heading">
        <div>
            <h2>Pengingat Presensi Guru</h2>
            <p>
                Kelola pengiriman pengingat Telegram kepada guru
                yang belum melakukan presensi hari ini.
            </p>
        </div>

        <div class="date-label">
            Tanggal:
            {{ \Carbon\Carbon::parse($today)->locale('id')->translatedFormat('d F Y') }}
            WITA
        </div>
    </div>

    @if(session('success'))
        <div class="notice notice-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="notice notice-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="notice notice-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="summary-grid">

        <div class="summary-card">
            <span>Total Guru</span>
            <strong>{{ $totalGuru }}</strong>
            <small>Guru terdaftar</small>
        </div>

        <div class="summary-card">
            <span>Belum Presensi</span>
            <strong>{{ $totalBelumPresensi }}</strong>
            <small>Belum tercatat hadir hari ini</small>
        </div>

        <div class="summary-card">
            <span>Telegram Terhubung</span>
            <strong>{{ $telegramConnected }}</strong>
            <small>Guru memiliki Chat ID</small>
        </div>

        <div class="summary-card">
            <span>Belum Dikirim</span>
            <strong>{{ $belumDiingatkan }}</strong>
            <small>Memiliki Chat ID dan belum menerima pengingat</small>
        </div>

    </div>

    <div class="panel">

        <div class="panel-heading">
            <h3>Daftar Guru Belum Presensi</h3>
            <p>
                Pilih guru yang akan menerima pengingat melalui Telegram.
                Guru tanpa Chat ID atau yang sudah menerima pengingat tidak dapat dipilih.
            </p>
        </div>

        @if($totalBelumPresensi === 0)
            <div class="notice notice-success">
                Semua guru sudah melakukan presensi hari ini.
            </div>
        @else
            <form
                action="{{ route('admin-tu.kirim-pengingat') }}"
                method="POST"
                id="formPengingat"
            >
                @csrf

                <div class="toolbar">
                    <label class="select-all">
                        <input type="checkbox" id="pilih-semua">
                        Pilih semua guru yang tersedia
                    </label>

                    <button
                        type="submit"
                        class="btn btn-primary"
                        id="btnKirim"
                        disabled
                    >
                        ➤ Kirim Pengingat Telegram
                    </button>
                </div>

                <div class="table-wrap">
                    <table class="reminder-table">
                        <thead>
                            <tr>
                                <th>Pilih</th>
                                <th>No.</th>
                                <th>Nama Guru</th>
                                <th>Status Presensi</th>
                                <th>Status Telegram</th>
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
                                            class="teacher-checkbox pilih-guru"
                                            {{ $teacher->sudah_diingatkan || !$teacher->telegram_chat_id ? 'disabled' : '' }}
                                        >
                                    </td>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <span class="teacher-name">
                                            {{ $teacher->name }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge badge-red">
                                            Belum Presensi
                                        </span>
                                    </td>

                                    <td>
                                        @if($teacher->telegram_chat_id)
                                            <span class="badge badge-green">
                                                Terhubung
                                            </span>
                                        @else
                                            <span class="badge badge-gray">
                                                Chat ID belum tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(!$teacher->telegram_chat_id)
                                            <span class="badge badge-gray">
                                                Tidak dapat dikirim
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
                                    <td colspan="6" class="empty">
                                        Tidak ada data guru yang perlu ditampilkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </form>
        @endif

        <p class="bottom-note" style="margin-top:15px;">
            Guru yang sudah menerima pengingat pada tanggal ini tidak dapat
            menerima pengingat manual kedua melalui halaman ini.
        </p>

    </div>

    <div class="panel">

        <div class="panel-heading">
            <h3>Ringkasan Status Pengingat</h3>
            <p>Informasi pengiriman pengingat kepada guru yang belum presensi.</p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <span class="badge badge-green">
                Sudah dikirim: {{ $sudahDiingatkan }}
            </span>

            <span class="badge badge-yellow">
                Belum dikirim: {{ $belumDiingatkan }}
            </span>

            <span class="badge badge-gray">
                Tanpa Chat ID: {{ $tanpaChatId }}
            </span>
        </div>

    </div>

    <div class="panel">

        <div class="panel-heading">
            <h3>Riwayat Pengiriman Telegram</h3>
            <p>Riwayat pengingat manual yang tercatat di sistem.</p>
        </div>

        <div class="table-wrap">
            <table class="reminder-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>Jenis Notifikasi</th>
                        <th>Status Pengiriman</th>
                        <th>Waktu Pengiriman</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($riwayatNotifikasi as $notifikasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="teacher-name">
                                    {{ $notifikasi->name }}
                                </span>
                            </td>

                            <td>Pengingat Presensi</td>

                            <td>
                                @if(strtolower($notifikasi->status) === 'berhasil')
                                    <span class="badge badge-green">
                                        Berhasil
                                    </span>
                                @else
                                    <span class="badge badge-red">
                                        {{ ucfirst($notifikasi->status) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($notifikasi->sent_at)
                                    {{ \Carbon\Carbon::parse($notifikasi->sent_at)->timezone('Asia/Makassar')->format('d/m/Y H:i') }}
                                    WITA
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada riwayat pengiriman pengingat Telegram.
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
document.addEventListener('DOMContentLoaded', function () {
    const pilihSemua = document.getElementById('pilih-semua');
    const tombolKirim = document.getElementById('btnKirim');
    const formPengingat = document.getElementById('formPengingat');

    const daftarGuru = Array.from(
        document.querySelectorAll('.pilih-guru:not(:disabled)')
    );

    if (!pilihSemua || !tombolKirim) {
        return;
    }

    function perbaruiTampilan() {
        const jumlahDipilih = daftarGuru.filter(function (checkbox) {
            return checkbox.checked;
        }).length;

        tombolKirim.disabled = jumlahDipilih === 0;

        pilihSemua.checked =
            daftarGuru.length > 0 &&
            jumlahDipilih === daftarGuru.length;

        pilihSemua.indeterminate =
            jumlahDipilih > 0 &&
            jumlahDipilih < daftarGuru.length;
    }

    pilihSemua.addEventListener('change', function () {
        daftarGuru.forEach(function (checkbox) {
            checkbox.checked = pilihSemua.checked;
        });

        perbaruiTampilan();
    });

    daftarGuru.forEach(function (checkbox) {
        checkbox.addEventListener('change', perbaruiTampilan);
    });

    if (formPengingat) {
        formPengingat.addEventListener('submit', function (event) {
            const jumlahDipilih = daftarGuru.filter(function (checkbox) {
                return checkbox.checked;
            }).length;

            if (jumlahDipilih === 0) {
                event.preventDefault();
                alert('Pilih minimal satu guru yang akan dikirimi pengingat.');
                return;
            }

            const konfirmasi = confirm(
                'Kirim pengingat Telegram kepada ' +
                jumlahDipilih +
                ' guru yang dipilih?'
            );

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    }

    perbaruiTampilan();
});
</script>
@endpush