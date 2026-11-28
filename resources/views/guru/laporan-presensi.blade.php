@extends('layouts.guru')

@section('content')

<style>
    .report-page {
        color: #263b63;
        padding: 10px 0 30px;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .report-title h2 {
        font-size: 22px;
        font-weight: 700;
        margin: 0 0 6px;
        color: #19345f;
    }

    .report-title p {
        margin: 0;
        font-size: 13px;
        color: #8292b0;
    }

    .report-button {
        border: none;
        border-radius: 10px;
        padding: 11px 17px;
        background: #587fe0;
        color: white;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .report-button:hover {
        background: #4169cf;
        color: white;
    }

    .filter-card,
    .summary-card,
    .table-card {
        background: #ffffff;
        border: 1px solid #e5eaf5;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(45, 75, 130, 0.04);
    }

    .filter-card {
        padding: 20px;
        margin-bottom: 20px;
    }

    .section-heading {
        font-size: 15px;
        font-weight: 700;
        color: #263b63;
        margin-bottom: 16px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #7183a5;
        margin-bottom: 7px;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        height: 42px;
        border: 1px solid #dfe6f3;
        border-radius: 9px;
        padding: 0 11px;
        color: #354a70;
        background: #fbfcff;
        font-size: 13px;
        outline: none;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: #7898e8;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
    }

    .filter-actions .report-button {
        height: 42px;
        justify-content: center;
    }

    .reset-button {
        background: #edf1fa;
        color: #52688e;
    }

    .reset-button:hover {
        background: #e1e8f7;
        color: #354a70;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .summary-card {
        padding: 18px;
        min-height: 112px;
    }

    .summary-label {
        font-size: 12px;
        color: #8493af;
        margin-bottom: 12px;
    }

    .summary-number {
        font-size: 25px;
        font-weight: 700;
        color: #294575;
    }

    .summary-total {
        border-bottom: 3px solid #7898e8;
    }

    .summary-hadir {
        border-bottom: 3px solid #45b99b;
    }

    .summary-terlambat {
        border-bottom: 3px solid #f1a13c;
    }

    .summary-izin {
        border-bottom: 3px solid #9179d9;
    }

    .summary-absent {
        border-bottom: 3px solid #e16b7a;
    }

    .table-card {
        padding: 20px;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
    }

    .table-header h3 {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 5px;
        color: #263b63;
    }

    .table-header p {
        font-size: 12px;
        color: #8493af;
        margin: 0;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .report-table thead {
        background: #e9efff;
    }

    .report-table th {
        padding: 13px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        color: #49628e;
        text-transform: uppercase;
    }

    .report-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #edf0f7;
        font-size: 12px;
        color: #5c6f91;
    }

    .report-table tbody tr:hover {
        background: #fafbff;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .status-hadir {
        color: #16866d;
        background: #d9f3eb;
    }

    .status-terlambat {
        color: #bd7017;
        background: #fff0dc;
    }

    .status-izin {
        color: #7255bd;
        background: #eee9ff;
    }

    .status-tidak-hadir {
        color: #c84e61;
        background: #ffe5e9;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #8b9ab5;
        font-size: 13px;
    }

    .employee-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .employee-item {
        padding: 13px 15px;
        background: #f7f9ff;
        border-radius: 10px;
    }

    .employee-item span {
        display: block;
        color: #8493af;
        font-size: 11px;
        margin-bottom: 5px;
    }

    .employee-item strong {
        color: #354d77;
        font-size: 13px;
    }

    .print-only {
        display: none;
    }

    @media (max-width: 1000px) {
        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-form,
        .employee-info {
            grid-template-columns: 1fr;
        }

        .filter-actions {
            flex-wrap: wrap;
        }
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        body {
            background: white !important;
        }

        .sidebar,
        .sidebar-overlay,
        .topbar,
        .filter-card,
        .no-print,
        .report-button,
        button {
            display: none !important;
        }

        .main-content,
        .content,
        .report-page {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
        }

        .print-only {
            display: block !important;
        }

        .summary-grid {
            grid-template-columns: repeat(5, 1fr);
            gap: 7px;
        }

        .summary-card {
            min-height: auto;
            padding: 10px;
            box-shadow: none;
            border: 1px solid #dce3ef;
        }

        .summary-number {
            font-size: 18px;
        }

        .summary-label {
            font-size: 9px;
        }

        .table-card {
            padding: 0;
            border: none;
            box-shadow: none;
        }

        .report-table {
            min-width: 0;
        }

        .report-table th,
        .report-table td {
            padding: 9px 7px;
            font-size: 9px;
            border: 1px solid #dfe5ef;
        }

        .report-table thead {
            background: #e9efff !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .status-badge {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-header {
            margin-bottom: 15px;
        }

        .report-title h2 {
            font-size: 18px;
        }

        .employee-item {
            border: 1px solid #e2e8f2;
        }

        .report-table tr {
            page-break-inside: avoid;
        }
    }
</style>

<div class="report-page">

    <div class="report-header">
        <div class="report-title">
            <h2>Laporan Presensi Pribadi</h2>
            <p>Rekapitulasi kehadiran guru berdasarkan periode tertentu.</p>
        </div>

        <button type="button" class="report-button no-print" onclick="window.print()">
            Cetak Laporan
        </button>
    </div>

    @if(session('success'))
        <div style="padding:12px 15px; background:#d9f3eb; color:#16866d; border-radius:10px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="padding:12px 15px; background:#ffe5e9; color:#c84e61; border-radius:10px; margin-bottom:15px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="filter-card no-print">
        <div class="section-heading">Filter Laporan Presensi</div>

        <form action="{{ route('guru.laporan-presensi') }}" method="GET" class="filter-form">

            <div class="filter-group">
                <label for="start_date">Tanggal Awal</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ $startDate }}"
                >
            </div>

            <div class="filter-group">
                <label for="end_date">Tanggal Akhir</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ $endDate }}"
                >
            </div>

            <div class="filter-group">
                <label for="status">Status Presensi</label>
                <select name="status" id="status">
                    <option value="">Semua Status</option>
                    <option value="Hadir" @selected($selectedStatus === 'Hadir')>Hadir</option>
                    <option value="Terlambat" @selected($selectedStatus === 'Terlambat')>Terlambat</option>
                    <option value="Izin" @selected($selectedStatus === 'Izin')>Izin</option>
                    <option value="Tidak Hadir" @selected($selectedStatus === 'Tidak Hadir')>Tidak Hadir</option>
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="report-button">
                    Tampilkan
                </button>

                <a href="{{ route('guru.laporan-presensi') }}" class="report-button reset-button">
                    Reset
                </a>
            </div>

        </form>
    </div>

    <div class="print-only" style="text-align:center; margin-bottom:20px;">
        <h2 style="margin-bottom:5px;">LAPORAN PRESENSI GURU</h2>
        <p style="font-size:12px; margin:0;">SMPS Waladun Sholeh</p>
        <p style="font-size:11px; margin-top:5px;">Periode: {{ $periodLabel }}</p>
    </div>

    <div class="employee-info">
        <div class="employee-item">
            <span>Nama Guru</span>
            <strong>{{ $user->name }}</strong>
        </div>

        <div class="employee-item">
            <span>Periode Laporan</span>
            <strong>{{ $periodLabel }}</strong>
        </div>
    </div>

    <div class="summary-grid">

        <div class="summary-card summary-total">
            <div class="summary-label">Total Presensi</div>
            <div class="summary-number">{{ $summary['total'] }}</div>
        </div>

        <div class="summary-card summary-hadir">
            <div class="summary-label">Hadir</div>
            <div class="summary-number">{{ $summary['hadir'] }}</div>
        </div>

        <div class="summary-card summary-terlambat">
            <div class="summary-label">Terlambat</div>
            <div class="summary-number">{{ $summary['terlambat'] }}</div>
        </div>

        <div class="summary-card summary-izin">
            <div class="summary-label">Izin</div>
            <div class="summary-number">{{ $summary['izin'] }}</div>
        </div>

        <div class="summary-card summary-absent">
            <div class="summary-label">Tidak Hadir</div>
            <div class="summary-number">{{ $summary['tidak_hadir'] }}</div>
        </div>

    </div>

    <div class="table-card">

        <div class="table-header">
            <div>
                <h3>Rincian Riwayat Presensi</h3>
                <p>Daftar catatan presensi pribadi guru.</p>
            </div>

            <div class="no-print" style="font-size:12px; color:#8493af;">
                {{ $attendances->count() }} data ditemukan
            </div>
        </div>

        <div class="table-responsive">
            <table class="report-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($attendances as $attendance)
                        @php
                            $statusClass = match($attendance->status) {
                                'Hadir' => 'status-hadir',
                                'Terlambat' => 'status-terlambat',
                                'Izin' => 'status-izin',
                                'Tidak Hadir' => 'status-tidak-hadir',
                                default => 'status-hadir',
                            };
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $attendance->attendance_date->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                {{ $attendance->check_in
                                    ? substr($attendance->check_in, 0, 5) . ' WITA'
                                    : '-' }}
                            </td>

                            <td>
                                {{ $attendance->check_out
                                    ? substr($attendance->check_out, 0, 5) . ' WITA'
                                    : '-' }}
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada data presensi pada periode yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    <div class="print-only" style="margin-top:35px; text-align:right;">
        <p style="font-size:11px;">
            Dicetak pada {{ now('Asia/Makassar')->translatedFormat('d F Y H:i') }} WITA
        </p>
        <br><br>
        <p style="font-size:12px; margin-right:35px;">Guru yang bersangkutan,</p>
        <br><br><br>
        <p style="font-size:12px; margin-right:35px;">
            <strong>{{ $user->name }}</strong>
        </p>
    </div>

</div>

@endsection