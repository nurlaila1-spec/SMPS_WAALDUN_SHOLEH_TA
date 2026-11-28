
@extends('layouts.guru')

@section('title', 'Riwayat Presensi')
@section('page-title', 'Riwayat Presensi')

@push('styles')
<style>
    .history-page {
        width: 100%;
        max-width: 1250px;
        margin: 0 auto;
    }

    .history-heading {
        margin-bottom: 20px;
    }

    .history-heading h2 {
        color: #24314E;
        font-size: 19px;
        margin-bottom: 5px;
    }

    .history-heading p {
        color: #8290AA;
        font-size: 12px;
    }

    .history-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .summary-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        min-width: 0;
        padding: 18px;
        border: 1px solid var(--border);
        border-radius: 15px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }

    .summary-card span {
        display: block;
        margin-bottom: 8px;
        color: #8290AA;
        font-size: 11px;
    }

    .summary-card strong {
        color: #24314E;
        font-size: 25px;
    }

    .summary-icon {
        width: 43px;
        height: 43px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: #416AC3;
        background: #E7EEFC;
        font-size: 19px;
    }

    .history-card {
        padding: 21px;
        border: 1px solid var(--border);
        border-radius: 16px;
        background: var(--surface);
        box-shadow: var(--shadow);
    }

    .history-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .history-card-header h3 {
        color: #24314E;
        font-size: 15px;
    }

    .history-card-header p {
        margin-top: 4px;
        color: #8290AA;
        font-size: 11px;
    }

    .history-count {
        padding: 7px 12px;
        border-radius: 20px;
        color: #365FB6;
        background: #E8EEFF;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .history-filter {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 10px;
        margin-bottom: 18px;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .filter-group label {
        color: #647491;
        font-size: 11px;
        font-weight: 600;
    }

    .filter-group input,
    .filter-group select {
        min-height: 39px;
        min-width: 145px;
        padding: 8px 11px;
        border: 1px solid var(--border);
        border-radius: 9px;
        outline: none;
        color: #344565;
        background: #fff;
        font-size: 11px;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: #7898E8;
    }

    .filter-button {
        min-height: 39px;
        padding: 8px 15px;
        border: 0;
        border-radius: 9px;
        color: #fff;
        background: #5279D6;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .reset-button {
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        padding: 8px 13px;
        border-radius: 9px;
        color: #4969AE;
        background: #E8EEFF;
        font-size: 11px;
        font-weight: 700;
    }

    .history-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #E9EDF5;
        border-radius: 11px;
    }

    .history-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .history-table thead {
        background: #EAF0FF;
    }

    .history-table th {
        padding: 14px 13px;
        color: #455D91;
        text-align: left;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .history-table td {
        padding: 14px 13px;
        border-top: 1px solid #EEF0F6;
        color: #53617D;
        font-size: 11px;
        white-space: nowrap;
    }

    .history-table tbody tr:hover {
        background: #F8FAFF;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
    }

    .status-hadir {
        color: #28765D;
        background: #DDF3E9;
    }

    .status-terlambat {
        color: #B96A22;
        background: #FFF0DD;
    }

    .status-izin {
        color: #6956AD;
        background: #EEE9FC;
    }

    .status-tidak-hadir {
        color: #BD5360;
        background: #FCE7EA;
    }

    .status-default {
        color: #647491;
        background: #EEF1F7;
    }

    .empty-history {
        padding: 45px 15px;
        text-align: center;
    }

    .empty-history-icon {
        width: 58px;
        height: 58px;
        display: grid;
        place-items: center;
        margin: 0 auto 13px;
        border-radius: 17px;
        color: #5279D6;
        background: #E8EEFF;
        font-size: 25px;
    }

    .empty-history h4 {
        margin-bottom: 6px;
        color: #344565;
        font-size: 14px;
    }

    .empty-history p {
        color: #8290AA;
        font-size: 11px;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 18px;
        color: #8290AA;
        font-size: 11px;
    }

    .pagination-wrapper nav {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pagination-wrapper nav a,
    .pagination-wrapper nav span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        min-height: 30px;
        padding: 5px 9px;
        border: 1px solid var(--border);
        border-radius: 7px;
        color: #4969AE;
        background: #fff;
        font-size: 11px;
    }

    .pagination-wrapper nav span[aria-current="page"] {
        color: #fff;
        border-color: #5279D6;
        background: #5279D6;
    }

    .pagination-wrapper nav span[aria-disabled="true"] {
        color: #AAB3C4;
        background: #F5F6FA;
    }

    .history-note {
        margin-top: 16px;
        padding: 12px 14px;
        border-radius: 10px;
        color: #536A9A;
        background: #F1F5FF;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 700px) {
        .history-summary {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .summary-card {
            padding: 14px;
        }

        .summary-card strong {
            font-size: 22px;
        }

        .history-card {
            padding: 14px;
        }

        .history-card-header {
            align-items: flex-start;
        }

        .history-filter {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .filter-group input,
        .filter-group select {
            width: 100%;
            min-width: 0;
        }

        .filter-button,
        .reset-button {
            justify-content: center;
        }

        .pagination-wrapper {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media print {
        .sidebar,
        .topbar,
        .main-footer,
        .history-filter,
        .pagination-wrapper,
        .history-heading a {
            display: none !important;
        }

        .main-content {
            margin-left: 0 !important;
        }

        .content-wrapper {
            padding: 0 !important;
        }

        .history-card,
        .summary-card {
            box-shadow: none;
        }
    }
</style>
@endpush

@section('content')

@php
    $records = $attendances->getCollection();

    $totalRecords = $attendances->total();

    $totalHadir = $records->where('status', 'Hadir')->count();

    $totalTerlambat = $records->where('status', 'Terlambat')->count();

    $statusClass = function ($status) {
        return match (strtolower($status ?? '')) {
            'hadir' => 'status-hadir',
            'terlambat' => 'status-terlambat',
            'izin' => 'status-izin',
            'tidak hadir' => 'status-tidak-hadir',
            default => 'status-default',
        };
    };
@endphp

<div class="history-page">

    <div class="history-heading">
        <h2>Riwayat Presensi Guru</h2>
        <p>Informasi lengkap catatan kehadiran dan waktu presensi milikmu.</p>
    </div>

    <div class="history-summary">

        <div class="summary-card">
            <div>
                <span>Total Catatan Presensi</span>
                <strong>{{ $totalRecords }}</strong>
            </div>
            <div class="summary-icon">▤</div>
        </div>

        <div class="summary-card">
            <div>
                <span>Hadir Tepat Waktu</span>
                <strong>{{ $totalHadir }}</strong>
            </div>
            <div class="summary-icon">✓</div>
        </div>

        <div class="summary-card">
            <div>
                <span>Terlambat</span>
                <strong>{{ $totalTerlambat }}</strong>
            </div>
            <div class="summary-icon">◷</div>
        </div>

    </div>

    <div class="history-card">

        <div class="history-card-header">
            <div>
                <h3>Daftar Riwayat Kehadiran</h3>
                <p>Data presensi yang tercatat dalam sistem.</p>
            </div>

            <span class="history-count">
                {{ $totalRecords }} Data
            </span>
        </div>

        <form action="{{ route('guru.riwayat-presensi') }}"
              method="GET"
              class="history-filter">

            <div class="filter-group">
                <label for="start_date">Dari Tanggal</label>
                <input
                    type="date"
                    id="start_date"
                    name="start_date"
                    value="{{ request('start_date') }}"
                >
            </div>

            <div class="filter-group">
                <label for="end_date">Sampai Tanggal</label>
                <input
                    type="date"
                    id="end_date"
                    name="end_date"
                    value="{{ request('end_date') }}"
                >
            </div>

            <div class="filter-group">
                <label for="status">Status Kehadiran</label>
                <select name="status" id="status">
                    <option value="">Semua Status</option>
                    <option value="Hadir" {{ request('status') === 'Hadir' ? 'selected' : '' }}>
                        Hadir
                    </option>
                    <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>
                        Terlambat
                    </option>
                    <option value="Izin" {{ request('status') === 'Izin' ? 'selected' : '' }}>
                        Izin
                    </option>
                    <option value="Tidak Hadir" {{ request('status') === 'Tidak Hadir' ? 'selected' : '' }}>
                        Tidak Hadir
                    </option>
                </select>
            </div>

            <button type="submit" class="filter-button">
                Terapkan Filter
            </button>

            <a href="{{ route('guru.riwayat-presensi') }}" class="reset-button">
                Reset
            </a>

        </form>

        <div class="history-table-wrapper">

            <table class="history-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Hari</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($attendances as $index => $attendance)

                        <tr>
                            <td>
                                {{ $attendances->firstItem() + $index }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($attendance->attendance_date)->translatedFormat('d F Y') }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($attendance->attendance_date)->translatedFormat('l') }}
                            </td>

                            <td>
                                {{ $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') . ' WITA' : '--:--' }}
                            </td>

                            <td>
                                {{ $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') . ' WITA' : '--:--' }}
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass($attendance->status) }}">
                                    {{ $attendance->status }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-history">
                                    <div class="empty-history-icon">▤</div>
                                    <h4>Belum Ada Riwayat Presensi</h4>
                                    <p>Data kehadiranmu akan ditampilkan setelah melakukan presensi.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($attendances->hasPages())
            <div class="pagination-wrapper">

                <span>
                    Menampilkan {{ $attendances->firstItem() }}
                    sampai {{ $attendances->lastItem() }}
                    dari {{ $attendances->total() }} data
                </span>

                {{ $attendances->withQueryString()->links() }}

            </div>
        @endif

        <div class="history-note">
            Riwayat presensi menampilkan data berdasarkan akun guru yang sedang login.
            Waktu presensi menggunakan zona waktu WITA.
        </div>

    </div>

</div>

@endsection