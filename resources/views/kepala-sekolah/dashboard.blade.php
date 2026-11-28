
@extends('layouts.kepala-sekolah')

@section('title', 'Dashboard Kepala Sekolah')
@section('page-title', 'Dashboard Kepala Sekolah')

@push('styles')
<style>
    .principal-dashboard {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #263653;
        min-width: 0;
    }

    .dashboard-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .dashboard-heading h2 {
        font-size: 22px;
        font-weight: 800;
        color: #1E2C48;
        margin-bottom: 6px;
    }

    .dashboard-heading p {
        font-size: 12px;
        color: #8190AC;
    }

    .date-badge {
        padding: 12px 16px;
        background: white;
        border: 1px solid #E3E9F4;
        border-radius: 12px;
        color: #52617D;
        font-size: 11px;
        font-weight: 600;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
    }

    .stat-card {
        min-width: 0;
        padding: 19px;
        border: 1px solid #E5EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 14px rgba(50,75,120,.045);
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        margin-bottom: 13px;
        font-size: 21px;
    }

    .stat-card h3 {
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .stat-card p {
        color: #75829A;
        font-size: 11px;
        font-weight: 600;
    }

    .stat-green .stat-icon {
        background: #E1F6E9;
        color: #24976B;
    }

    .stat-green h3 {
        color: #24976B;
    }

    .stat-orange .stat-icon {
        background: #FFF0D9;
        color: #E68B25;
    }

    .stat-orange h3 {
        color: #E68B25;
    }

    .stat-blue .stat-icon {
        background: #E7EEFF;
        color: #4777D8;
    }

    .stat-blue h3 {
        color: #4777D8;
    }

    .stat-red .stat-icon {
        background: #FFE8EC;
        color: #D85D68;
    }

    .stat-red h3 {
        color: #D85D68;
    }

    .stat-purple .stat-icon {
        background: #F0E8FF;
        color: #9466D7;
    }

    .stat-purple h3 {
        color: #9466D7;
    }

    .dashboard-middle {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 20px;
        min-width: 0;
    }

    .content-card,
    .table-card {
        min-width: 0;
        padding: 23px;
        border: 1px solid #E5EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 14px rgba(50,75,120,.04);
    }

    .card-heading {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 22px;
    }

    .card-heading h3 {
        font-size: 15px;
        font-weight: 800;
        color: #263653;
    }

    .card-heading p {
        margin-top: 5px;
        color: #8793A8;
        font-size: 11px;
    }

    .chart-layout {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 28px;
        flex-wrap: wrap;
    }

    .donut-chart {
        width: 190px;
        height: 190px;
        flex-shrink: 0;
        position: relative;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: conic-gradient(
            #4777D8 0% {{ $grafik['hadir'] }}%,
            #F39A38 {{ $grafik['hadir'] }}% {{ $grafik['hadir'] + $grafik['terlambat'] }}%,
            #4B9BE8 {{ $grafik['hadir'] + $grafik['terlambat'] }}% {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] }}%,
            #E66B83 {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] }}% {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] + $grafik['sakit'] }}%,
            #9466D7 {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] + $grafik['sakit'] }}% 100%
        );
    }

    .donut-chart::before {
        content: "";
        position: absolute;
        width: 116px;
        height: 116px;
        border-radius: 50%;
        background: white;
    }

    .donut-center {
        z-index: 1;
        text-align: center;
    }

    .donut-center strong {
        display: block;
        font-size: 27px;
        color: #172B50;
    }

    .donut-center span {
        color: #8190AC;
        font-size: 11px;
    }

    .legend {
        display: flex;
        flex-direction: column;
        gap: 14px;
        min-width: 150px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 11px;
        color: #52617D;
    }

    .legend-dot {
        width: 11px;
        height: 11px;
        border-radius: 3px;
        flex-shrink: 0;
    }

    .legend-item strong {
        margin-left: auto;
        color: #263653;
        white-space: nowrap;
    }

    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .filter-options {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 7px;
    }

    .filter-option {
        min-height: 39px;
        display: grid;
        place-items: center;
        padding: 8px 5px;
        border: 1px solid #E3E9F4;
        border-radius: 9px;
        color: #647493;
        background: #F8FAFE;
        text-decoration: none;
        font-size: 10px;
        font-weight: 700;
        text-align: center;
    }

    .filter-option.active {
        color: white;
        background: #5278D5;
        border-color: #5278D5;
    }

    .filter-dates {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .filter-dates input {
        width: 100%;
        min-width: 0;
        height: 43px;
        padding: 10px;
        border: 1px solid #E3E9F4;
        border-radius: 9px;
        color: #52617D;
        background: #FAFBFE;
        font-family: inherit;
        font-size: 11px;
    }

    .btn-filter {
        min-height: 43px;
        padding: 10px 15px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: #5278D5;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .summary-box {
        margin-top: 20px;
        padding: 18px;
        border: 1px solid #DCE7FC;
        border-radius: 13px;
        background: #EDF3FF;
    }

    .summary-box strong {
        display: block;
        margin-bottom: 6px;
        color: #263D70;
        font-size: 13px;
    }

    .summary-box p {
        color: #63779F;
        font-size: 11px;
        line-height: 1.6;
    }

    .table-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .table-header h3 {
        color: #263653;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .table-header p {
        color: #8793A8;
        font-size: 11px;
    }

    .table-actions {
        display: flex;
        gap: 8px;
    }

    .btn-print {
        min-height: 38px;
        padding: 9px 14px;
        border: 1px solid #DCE5F5;
        border-radius: 9px;
        color: #4166B8;
        background: white;
        font-size: 10px;
        font-weight: 700;
        cursor: pointer;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .attendance-table {
        width: 100%;
        min-width: 750px;
        border-collapse: collapse;
    }

    .attendance-table th {
        padding: 13px 12px;
        color: #4B5D84;
        background: #F0F4FC;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .attendance-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #EEF0F6;
        color: #53617D;
        font-size: 11px;
    }

    .attendance-table tbody tr:hover {
        background: #FAFBFE;
    }

    .attendance-table tfoot th {
        padding: 13px 12px;
        color: #263653;
        background: #F0F4FC;
        font-size: 11px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge-hadir {
        color: #218052;
        background: #E0F5E8;
    }

    .badge-terlambat {
        color: #B87519;
        background: #FFF0D2;
    }

    .badge-izin {
        color: #416FC9;
        background: #E5EEFF;
    }

    .badge-sakit {
        color: #C94C65;
        background: #FFE6EC;
    }

    .badge-dinas {
        color: #8354C3;
        background: #F0E7FF;
    }

    .empty-row {
        padding: 25px !important;
        color: #8793A8 !important;
        text-align: center;
    }

    @media(max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .dashboard-middle {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 700px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 14px;
        }

        .stat-card h3 {
            font-size: 24px;
        }

        .content-card,
        .table-card {
            padding: 17px;
        }

        .filter-options {
            grid-template-columns: repeat(2, 1fr);
        }

        .filter-dates {
            grid-template-columns: 1fr;
        }

        .chart-layout {
            gap: 20px;
        }
    }

    @media(max-width: 400px) {
        .stat-card h3 {
            font-size: 21px;
        }

        .stat-card p {
            font-size: 10px;
        }

        .dashboard-heading h2 {
            font-size: 19px;
        }
    }

    @media print {
        .sidebar,
        .topbar,
        .main-footer,
        .filter-form,
        .table-actions {
            display: none !important;
        }

        .main-content {
            width: 100% !important;
            margin: 0 !important;
        }

        .content-wrapper {
            padding: 0 !important;
        }

        body {
            background: white !important;
        }

        .content-card,
        .table-card,
        .stat-card {
            box-shadow: none !important;
            break-inside: avoid;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .attendance-table {
            min-width: 100% !important;
        }
    }
</style>
@endpush

@section('content')

<div class="principal-dashboard">

    <div class="dashboard-heading">
        <div>
            <h2>Dashboard Kepala Sekolah</h2>
            <p>Ringkasan rekapitulasi kehadiran guru SMPS Waladun Sholeh.</p>
        </div>

        <div class="date-badge">
            ▦ {{ now('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card stat-green">
            <div class="stat-icon">♟</div>
            <h3>{{ $totalHadir }}</h3>
            <p>Guru Hadir</p>
        </div>

        <div class="stat-card stat-orange">
            <div class="stat-icon">◷</div>
            <h3>{{ $totalTerlambat }}</h3>
            <p>Guru Terlambat</p>
        </div>

        <div class="stat-card stat-blue">
            <div class="stat-icon">▤</div>
            <h3>{{ $totalIzin }}</h3>
            <p>Guru Izin</p>
        </div>

        <div class="stat-card stat-red">
            <div class="stat-icon">♥</div>
            <h3>{{ $totalSakit }}</h3>
            <p>Guru Sakit</p>
        </div>

        <div class="stat-card stat-purple">
            <div class="stat-icon">▣</div>
            <h3>{{ $totalDinasLuar }}</h3>
            <p>Dinas Luar</p>
        </div>

    </div>

    <div class="dashboard-middle">

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h3>▥ Distribusi Status Kehadiran</h3>
                    <p>Persentase rekapitulasi kehadiran guru.</p>
                </div>
            </div>

            <div class="chart-layout">

                <div class="donut-chart">
                    <div class="donut-center">
                        <strong>{{ $totalKategori }}</strong>
                        <span>Total Catatan</span>
                    </div>
                </div>

                <div class="legend">

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#4777D8;"></span>
                        Hadir
                        <strong>{{ $totalHadir }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#F39A38;"></span>
                        Terlambat
                        <strong>{{ $totalTerlambat }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#4B9BE8;"></span>
                        Izin
                        <strong>{{ $totalIzin }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#E66B83;"></span>
                        Sakit
                        <strong>{{ $totalSakit }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#9466D7;"></span>
                        Dinas Luar
                        <strong>{{ $totalDinasLuar }}</strong>
                    </div>

                </div>

            </div>

        </section>

        <section class="content-card">

            <div class="card-heading">
                <div>
                    <h3>▦ Filter Periode Laporan</h3>
                    <p>Pilih periode untuk melihat rekapitulasi.</p>
                </div>
            </div>

            <form action="{{ route('kepala-sekolah.dashboard') }}"
                  method="GET"
                  class="filter-form">

                <div class="filter-options">

                    <a href="{{ route('kepala-sekolah.dashboard', ['periode' => 'harian']) }}"
                       class="filter-option {{ $periode === 'harian' ? 'active' : '' }}">
                        Harian
                    </a>

                    <a href="{{ route('kepala-sekolah.dashboard', ['periode' => 'mingguan']) }}"
                       class="filter-option {{ $periode === 'mingguan' ? 'active' : '' }}">
                        Mingguan
                    </a>

                    <a href="{{ route('kepala-sekolah.dashboard', ['periode' => 'bulanan']) }}"
                       class="filter-option {{ $periode === 'bulanan' ? 'active' : '' }}">
                        Bulanan
                    </a>

                    <a href="#filter-tanggal"
                       class="filter-option {{ $periode === 'rentang' ? 'active' : '' }}">
                        Rentang Tanggal
                    </a>

                </div>

                <input type="hidden" name="periode" value="rentang">

                <div class="filter-dates" id="filter-tanggal">

                    <input type="date"
                           name="start_date"
                           value="{{ $startDate }}"
                           required>

                    <input type="date"
                           name="end_date"
                           value="{{ $endDate }}"
                           required>

                </div>

                <button type="submit" class="btn-filter">
                    Tampilkan Laporan
                </button>

            </form>

            <div class="summary-box">
                <strong>ⓘ Rekapitulasi Periode</strong>
                <p>
                    Periode laporan: {{ $namaPeriode }}.
                    Total guru terdaftar: {{ $totalGuru }} orang.
                    Total catatan kehadiran: {{ $totalKategori }}.
                </p>
            </div>

        </section>

    </div>

    <section class="table-card" id="rekapitulasi-presensi">

        <div class="table-header">

            <div>
                <h3>▤ Rekapitulasi Kehadiran per Guru</h3>
                <p>Rincian status kehadiran guru pada {{ $namaPeriode }}.</p>
            </div>

            <div class="table-actions">
                <button type="button"
                        class="btn-print"
                        onclick="window.print()">
                    Cetak Laporan
                </button>
            </div>

        </div>

        <div class="table-responsive">

            <table class="attendance-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>Hadir</th>
                        <th>Terlambat</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Dinas Luar</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rekapGuru as $guru)

                        @php
                            $jumlahStatus = $guru->hadir
                                + $guru->terlambat
                                + $guru->izin
                                + $guru->sakit
                                + $guru->dinas_luar;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $guru->name }}</strong>
                            </td>

                            <td>{{ $guru->hadir }}</td>
                            <td>{{ $guru->terlambat }}</td>
                            <td>{{ $guru->izin }}</td>
                            <td>{{ $guru->sakit }}</td>
                            <td>{{ $guru->dinas_luar }}</td>

                            <td>
                                @if($jumlahStatus === 0)

                                    <span class="status-badge badge-izin">
                                        Belum ada data
                                    </span>

                                @elseif($guru->terlambat > 0)

                                    <span class="status-badge badge-terlambat">
                                        Terlambat
                                    </span>

                                @elseif($guru->sakit > 0)

                                    <span class="status-badge badge-sakit">
                                        Sakit
                                    </span>

                                @elseif($guru->dinas_luar > 0)

                                    <span class="status-badge badge-dinas">
                                        Dinas Luar
                                    </span>

                                @elseif($guru->izin > 0)

                                    <span class="status-badge badge-izin">
                                        Izin
                                    </span>

                                @else

                                    <span class="status-badge badge-hadir">
                                        Hadir
                                    </span>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-row">
                                Belum ada data guru.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="2">TOTAL</th>
                        <th>{{ $totalHadir }}</th>
                        <th>{{ $totalTerlambat }}</th>
                        <th>{{ $totalIzin }}</th>
                        <th>{{ $totalSakit }}</th>
                        <th>{{ $totalDinasLuar }}</th>
                        <th>{{ $totalGuru }} Guru</th>
                    </tr>
                </tfoot>

            </table>

        </div>

    </section>

</div>

@endsection