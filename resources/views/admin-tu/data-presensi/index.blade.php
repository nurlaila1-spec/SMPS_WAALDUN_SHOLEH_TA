
@extends('layouts.admin-tu')

@section('title', 'Data Presensi')
@section('page-heading', 'Data Presensi')

@push('styles')
<style>
    .page-intro {
        margin-bottom: 20px;
    }

    .page-intro h2 {
        color: #1F2A44;
        font-size: 19px;
        font-weight: 750;
    }

    .page-intro p {
        margin-top: 4px;
        color: #8491AA;
        font-size: 12px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 20px;
    }

    .summary-card {
        min-width: 0;
        min-height: 125px;
        padding: 17px;
        border: 1px solid #E7EAF3;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(55,79,139,.06);
    }

    .summary-icon {
        width: 39px;
        height: 39px;
        display: grid;
        place-items: center;
        margin-bottom: 9px;
        border-radius: 11px;
        font-size: 18px;
    }

    .summary-card strong {
        display: block;
        color: #1F2A44;
        font-size: 24px;
        font-weight: 800;
    }

    .summary-card span {
        display: block;
        margin-top: 3px;
        color: #71809F;
        font-size: 11px;
    }

    .summary-blue .summary-icon {
        color: #4778D5;
        background: #E4ECFF;
    }

    .summary-green .summary-icon {
        color: #28A477;
        background: #DDF5E9;
    }

    .summary-orange .summary-icon {
        color: #D9942E;
        background: #FFF0D9;
    }

    .summary-red .summary-icon {
        color: #DF626D;
        background: #FCE6E9;
    }

    .data-panel {
        padding: 21px;
        margin-bottom: 18px;
        border: 1px solid #E7EAF3;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(55,79,139,.06);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 17px;
        flex-wrap: wrap;
    }

    .panel-heading h3 {
        color: #1F2A44;
        font-size: 15px;
        font-weight: 750;
    }

    .panel-heading p {
        margin-top: 3px;
        color: #8491AA;
        font-size: 11px;
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 15px;
        border: 1px solid #E7EAF3;
        border-radius: 12px;
        background: #F8FAFF;
    }

    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
        min-width: 150px;
    }

    .filter-group label {
        color: #52617D;
        font-size: 10px;
        font-weight: 750;
    }

    .filter-input {
        width: 100%;
        min-height: 39px;
        padding: 9px 11px;
        border: 1px solid #E1E7F1;
        border-radius: 8px;
        outline: none;
        color: #455778;
        background: #fff;
        font-family: inherit;
        font-size: 11px;
    }

    .filter-input:focus {
        border-color: #6688D9;
        box-shadow: 0 0 0 3px rgba(102,136,217,.12);
    }

    .btn-data {
        min-height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 14px;
        border: none;
        border-radius: 8px;
        color: #fff;
        background: #6688D9;
        font-family: inherit;
        font-size: 11px;
        font-weight: 750;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-data:hover {
        color: #fff;
        background: #496FC7;
    }

    .btn-reset {
        color: #496FC7;
        border: 1px solid #DCE5FC;
        background: #EEF3FF;
    }

    .btn-reset:hover {
        color: #3459AD;
        background: #E2EAFE;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #E9EDF5;
        border-radius: 11px;
    }

    .data-table {
        width: 100%;
        min-width: 800px;
        border-collapse: collapse;
    }

    .data-table th {
        padding: 13px 12px;
        color: #64738F;
        background: #F4F7FC;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .data-table td {
        padding: 13px 12px;
        border-top: 1px solid #EDF0F6;
        color: #455570;
        font-size: 11px;
        vertical-align: middle;
    }

    .data-table tbody tr:hover {
        background: #FAFBFF;
    }

    .teacher-info {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .teacher-avatar {
        width: 34px;
        height: 34px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 50%;
        color: #496FC7;
        background: #E7EEFC;
        font-size: 11px;
        font-weight: 800;
    }

    .teacher-info strong {
        display: block;
        color: #334361;
        font-size: 11px;
    }

    .teacher-info span {
        display: block;
        margin-top: 2px;
        color: #8491AA;
        font-size: 10px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 750;
        white-space: nowrap;
    }

    .status-hadir {
        color: #28765D;
        background: #DDF3E8;
    }

    .status-terlambat {
        color: #A87324;
        background: #FFF0DD;
    }

    .status-izin {
        color: #496FC7;
        background: #E7EEFC;
    }

    .status-alpha {
        color: #BD5360;
        background: #FCE7EA;
    }

    .pagination-wrap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 17px;
        color: #8491AA;
        font-size: 11px;
    }

    .pagination-wrap nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrap nav span,
    .pagination-wrap nav a {
        display: inline-block;
        padding: 7px 10px;
        margin-left: 3px;
        border: 1px solid #E7EAF3;
        border-radius: 7px;
        color: #496FC7;
        background: #fff;
        font-size: 11px;
        text-decoration: none;
    }

    .pagination-wrap nav .active span {
        color: #fff;
        background: #6688D9;
    }

    .empty-data {
        padding: 35px 15px;
        color: #8995A9;
        font-size: 12px;
        text-align: center;
    }

    .alert-error-data {
        padding: 12px 15px;
        margin-bottom: 16px;
        border-radius: 10px;
        color: #C8414B;
        background: #FFE8E9;
        font-size: 12px;
    }

    @media(max-width: 1100px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .data-panel {
            padding: 15px;
        }

        .summary-grid {
            gap: 9px;
        }

        .summary-card {
            min-height: 115px;
            padding: 13px;
        }

        .summary-card strong {
            font-size: 21px;
        }

        .filter-form {
            align-items: stretch;
            flex-direction: column;
        }

        .filter-group {
            width: 100%;
        }

        .filter-form .btn-data {
            width: 100%;
        }

        .pagination-wrap {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 360px) {
        .summary-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="page-intro" style="margin-bottom:20px;">
    <h2 style="color:#1F2A44;font-size:19px;font-weight:750;">
        Data Presensi Guru
    </h2>

    <p style="margin-top:4px;color:#8491AA;font-size:12px;">
        Pantau dan periksa riwayat kehadiran seluruh guru.
    </p>
</div>

<div class="summary-grid">

    <div class="summary-card summary-blue">
        <div class="summary-icon">♙</div>
        <strong>{{ $totalGuru }}</strong>
        <span>Total Guru</span>
    </div>

    <div class="summary-card summary-green">
        <div class="summary-icon">✓</div>
        <strong>{{ $tepatWaktuHariIni }}</strong>
        <span>Hadir Tepat Waktu Hari Ini</span>
    </div>

    <div class="summary-card summary-orange">
        <div class="summary-icon">◷</div>
        <strong>{{ $terlambatHariIni }}</strong>
        <span>Terlambat Hari Ini</span>
    </div>

    <div class="summary-card summary-red">
        <div class="summary-icon">✕</div>
        <strong>{{ $belumPresensiHariIni }}</strong>
        <span>Belum Presensi Hari Ini</span>
    </div>

</div>

<div class="data-panel">

    <div class="panel-heading">
        <div>
            <h3>Riwayat Presensi Guru</h3>
            <p>
                Data kehadiran guru yang tercatat dalam sistem.
            </p>
        </div>
    </div>

    <form action="{{ route('admin-tu.data-presensi.index') }}"
          method="GET"
          class="filter-form">

        <div class="filter-group">
            <label for="search">Cari Guru</label>
            <input
                type="text"
                id="search"
                name="search"
                class="filter-input"
                value="{{ request('search') }}"
                placeholder="Nama atau username guru"
            >
        </div>

        <div class="filter-group">
            <label for="tanggal">Tanggal Presensi</label>
            <input
                type="date"
                id="tanggal"
                name="tanggal"
                class="filter-input"
                value="{{ request('tanggal') }}"
            >
        </div>

        <div class="filter-group">
            <label for="status">Status Kehadiran</label>
            <select id="status" name="status" class="filter-input">
                <option value="">Semua Status</option>
                <option value="Tepat Waktu" {{ request('status') === 'Tepat Waktu' ? 'selected' : '' }}>
                    Tepat Waktu
                </option>
                <option value="Terlambat" {{ request('status') === 'Terlambat' ? 'selected' : '' }}>
                    Terlambat
                </option>
            </select>
        </div>

        <button type="submit" class="btn-data">
            🔍 Terapkan
        </button>

        <a href="{{ route('admin-tu.data-presensi.index') }}"
           class="btn-data btn-reset">
            Reset
        </a>

    </form>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Guru</th>
                    <th>Username</th>
                    <th>Tanggal</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($presensi as $index => $item)
                    <tr>
                        <td>{{ $presensi->firstItem() + $index }}</td>

                        <td>
                            <div class="teacher-info">
                                <div class="teacher-avatar">
                                    {{ strtoupper(substr($item->nama_guru, 0, 1)) }}
                                </div>

                                <div>
                                    <strong>{{ $item->nama_guru }}</strong>
                                    <span>Guru SMPS Waladun Sholeh</span>
                                </div>
                            </div>
                        </td>

                        <td>{{ $item->username }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->attendance_date)->locale('id')->translatedFormat('d F Y') }}
                        </td>

                        <td>
                            {{ $item->check_in ?: '-' }}
                        </td>

                        <td>
                            {{ $item->check_out ?? '-' }}
                        </td>

                        <td>
                            @if($item->status === 'Terlambat')
                                <span class="status-badge status-terlambat">
                                    Terlambat
                                </span>
                            @else
                                <span class="status-badge status-hadir">
                                    {{ $item->status ?: 'Hadir' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-data">
                            <div style="font-size:27px;margin-bottom:8px;">▤</div>
                            Belum ada data presensi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span>
            Menampilkan {{ $presensi->firstItem() ?? 0 }}
            sampai {{ $presensi->lastItem() ?? 0 }}
            dari {{ $presensi->total() }} data presensi
        </span>

        {{ $presensi->links() }}
    </div>

</div>

@endsection