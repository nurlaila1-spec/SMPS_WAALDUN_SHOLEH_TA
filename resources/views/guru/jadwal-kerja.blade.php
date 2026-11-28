@extends('layouts.guru')

@section('title', 'Jadwal Kerja')
@section('page-heading', 'Jadwal Kerja Guru')

@push('styles')
<style>
    .schedule-page {
        width: 100%;
        min-width: 0;
        color: #263653;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .schedule-header {
        padding: 25px 28px;
        border-radius: 16px;
        color: white;
        background: linear-gradient(110deg, #6688E5, #AAA5EF);
    }

    .schedule-header h2 {
        margin-bottom: 8px;
        color: white;
        font-size: 21px;
        font-weight: 800;
    }

    .schedule-header p {
        color: rgba(255,255,255,.95);
        font-size: 12px;
        line-height: 1.7;
    }

    .schedule-date {
        margin-top: 13px;
        color: white;
        font-size: 11px;
        font-weight: 600;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
    }

    .summary-card {
        min-width: 0;
        padding: 20px;
        border: 1px solid #E5EAF3;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 18px rgba(55,79,139,.04);
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        margin-bottom: 15px;
        border-radius: 12px;
        color: #5278D5;
        background: #EDF2FF;
        font-size: 19px;
    }

    .summary-card span {
        display: block;
        margin-bottom: 7px;
        color: #8190AC;
        font-size: 11px;
    }

    .summary-card strong {
        display: block;
        color: #263653;
        font-size: 23px;
        font-weight: 800;
    }

    .summary-card small {
        display: block;
        margin-top: 7px;
        color: #8A97AC;
        font-size: 10px;
        line-height: 1.5;
    }

    .schedule-panel {
        padding: 22px;
        border: 1px solid #E5EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 5px 18px rgba(55,79,139,.04);
    }

    .panel-title {
        margin-bottom: 8px;
        color: #263653;
        font-size: 15px;
        font-weight: 800;
    }

    .panel-description {
        margin-bottom: 20px;
        color: #8793A8;
        font-size: 11px;
        line-height: 1.7;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .schedule-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .schedule-table th {
        padding: 14px;
        color: #647493;
        background: #F2F5FC;
        font-size: 11px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
    }

    .schedule-table th:first-child {
        border-radius: 8px 0 0 8px;
    }

    .schedule-table th:last-child {
        border-radius: 0 8px 8px 0;
    }

    .schedule-table td {
        padding: 16px 14px;
        border-bottom: 1px solid #EDF0F5;
        color: #53627C;
        font-size: 11px;
        vertical-align: middle;
    }

    .schedule-table tbody tr:last-child td {
        border-bottom: none;
    }

    .schedule-table tbody tr:hover {
        background: #FAFBFE;
    }

    .teacher-name {
        color: #263653;
        font-weight: 700;
    }

    .number-cell {
        color: #8190AC;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        color: #5275CA;
        background: #EDF2FF;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-badge.success {
        color: #28765D;
        background: #DDF3E8;
    }

    .status-badge.pending {
        color: #A87324;
        background: #FFF0D9;
    }

    .empty-state {
        padding: 35px 15px !important;
        color: #8793A8 !important;
        text-align: center;
        line-height: 1.8;
    }

    .table-footer {
        margin-top: 16px;
        color: #8793A8;
        font-size: 11px;
    }

    .table-footer strong {
        color: #263653;
    }

    .schedule-rules {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-top: 18px;
    }

    .rule-item {
        padding: 14px;
        border-radius: 10px;
        background: #F5F7FC;
    }

    .rule-item strong {
        display: block;
        margin-bottom: 5px;
        color: #34476B;
        font-size: 11px;
    }

    .rule-item span {
        color: #7D8AA3;
        font-size: 10px;
        line-height: 1.6;
    }

    @media(max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .schedule-header {
            padding: 20px;
        }

        .schedule-header h2 {
            font-size: 18px;
        }

        .schedule-panel {
            padding: 16px;
        }

        .schedule-rules {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="schedule-page">

    <div class="schedule-header">
        <h2>Jadwal Kerja Guru</h2>

        <p>
            Pemantauan kategori jadwal berdasarkan presensi wajah
            guru SMPS Waladun Sholeh.
        </p>

        <div class="schedule-date">
            {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            | Waktu Indonesia Tengah (WITA)
        </div>
    </div>

    <div class="summary-grid">

        <div class="summary-card">
            <div class="summary-icon">◷</div>
            <span>Total Guru Sudah Presensi</span>
            <strong>{{ $totalPresensi }}</strong>
            <small>Presensi masuk hari ini</small>
        </div>

        <div class="summary-card">
            <div class="summary-icon">♙</div>
            <span>Guru Piket</span>
            <strong>{{ $totalPiket }}</strong>
            <small>Presensi pukul 07.00–07.10 WITA</small>
        </div>

        <div class="summary-card">
            <div class="summary-icon">▦</div>
            <span>Guru Reguler</span>
            <strong>{{ $totalReguler }}</strong>
            <small>Presensi pukul 07.30 WITA atau setelahnya</small>
        </div>

        <div class="summary-card">
            <div class="summary-icon">!</div>
            <span>Di Luar Jadwal</span>
            <strong>{{ $totalDiLuarJadwal }}</strong>
            <small>Presensi di luar rentang jadwal yang ditentukan</small>
        </div>

    </div>

    <div class="schedule-panel">

        <h3 class="panel-title">
            Daftar Guru yang Sudah Presensi
        </h3>

        <p class="panel-description">
            Data nama guru, kelompok jadwal, jam masuk, dan status
            diambil dari catatan presensi hari ini.
        </p>

        <div class="table-wrap">

            <table class="schedule-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>Kelompok Jadwal</th>
                        <th>Jam Masuk</th>
                        <th>Ketentuan</th>
                        <th>Status Jadwal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($attendances as $attendance)

                        <tr>
                            <td class="number-cell">
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <span class="teacher-name">
                                    {{ $attendance['nama'] }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge">
                                    {{ $attendance['kelompok'] }}
                                </span>
                            </td>

                            <td>
                                <strong>
                                    {{ $attendance['jam_masuk'] }} WITA
                                </strong>
                            </td>

                            <td>
                                {{ $attendance['ketentuan'] }}
                            </td>

                            <td>
                                <span class="status-badge {{ $attendance['status_class'] }}">
                                    {{ $attendance['status'] }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="empty-state">
                                <strong>Belum Ada Guru yang Melakukan Presensi</strong>
                                <br>
                                Nama guru akan muncul otomatis setelah
                                presensi wajah berhasil dilakukan hari ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="table-footer">
            Total guru yang sudah presensi:
            <strong>{{ $totalPresensi }} orang</strong>
        </div>

    </div>

    <div class="schedule-panel">

        <h3 class="panel-title">Ketentuan Jadwal Kerja</h3>

        <p class="panel-description">
            Pengelompokan waktu berdasarkan ketentuan jadwal kerja guru.
        </p>

        <div class="schedule-rules">

            <div class="rule-item">
                <strong>Guru Piket</strong>
                <span>Jam mulai tugas pukul 07.00 WITA dengan rentang identifikasi 07.00–07.10 WITA.</span>
            </div>

            <div class="rule-item">
                <strong>Guru Reguler</strong>
                <span>Jam masuk wajib pukul 07.30 WITA.</span>
            </div>

            <div class="rule-item">
                <strong>Di Luar Jadwal</strong>
                <span>Presensi sebelum pukul 07.00 atau pada rentang 07.11–07.29 WITA.</span>
            </div>

        </div>

    </div>

</div>

@endsection