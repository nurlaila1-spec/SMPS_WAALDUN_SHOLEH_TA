
@extends('layouts.kepala-sekolah')

@section('title', 'Laporan Presensi')
@section('page-title', 'Laporan Presensi')

@push('styles')
<style>
    .report-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #263653;
    }

    .report-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
    }

    .report-heading h2 {
        color: #1E2C48;
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .report-heading p {
        color: #8190AC;
        font-size: 12px;
    }

    .report-date {
        padding: 12px 16px;
        border: 1px solid #E3E9F4;
        border-radius: 11px;
        color: #52617D;
        background: white;
        font-size: 11px;
        font-weight: 600;
    }

    .filter-card,
    .content-card,
    .table-card {
        min-width: 0;
        padding: 23px;
        border: 1px solid #E5EAF3;
        border-radius: 17px;
        background: white;
        box-shadow: 0 4px 14px rgba(50,75,120,.04);
    }

    .section-heading {
        margin-bottom: 20px;
    }

    .section-heading h3 {
        color: #263653;
        font-size: 15px;
        font-weight: 800;
    }

    .section-heading p {
        margin-top: 6px;
        color: #8793A8;
        font-size: 11px;
    }

    .filter-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto auto;
        align-items: end;
        gap: 12px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #52617D;
        font-size: 11px;
        font-weight: 600;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        height: 44px;
        padding: 10px 12px;
        border: 1px solid #E1E7F2;
        border-radius: 9px;
        color: #40516F;
        background: #FAFBFE;
        font-family: inherit;
        font-size: 11px;
    }

    .btn-filter,
    .btn-reset,
    .btn-print {
        min-height: 44px;
        padding: 0 18px;
        border: 0;
        border-radius: 9px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-filter,
    .btn-print {
        color: white;
        background: #5278D5;
    }

    .btn-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #52617D;
        background: #EDF1FA;
        text-decoration: none;
    }

    .report-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .info-item {
        padding: 13px 17px;
        border-radius: 11px;
        background: #F8FAFE;
    }

    .info-item span {
        display: block;
        margin-bottom: 7px;
        color: #8793A8;
        font-size: 11px;
    }

    .info-item strong {
        color: #263D70;
        font-size: 12px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
    }

    .stat-card {
        min-width: 0;
        padding: 21px;
        border: 1px solid #E5EAF3;
        border-bottom: 3px solid transparent;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 14px rgba(50,75,120,.04);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        margin-bottom: 16px;
        border-radius: 14px;
        font-size: 21px;
    }

    .stat-card strong {
        display: block;
        margin-bottom: 7px;
        font-size: 29px;
        font-weight: 800;
    }

    .stat-card span {
        color: #71809F;
        font-size: 11px;
    }

    .stat-hadir {
        border-bottom-color: #36B88A;
    }

    .stat-hadir .stat-icon {
        color: #24976B;
        background: #E1F6E9;
    }

    .stat-hadir strong {
        color: #24976B;
    }

    .stat-terlambat {
        border-bottom-color: #F39A38;
    }

    .stat-terlambat .stat-icon {
        color: #E68B25;
        background: #FFF0D9;
    }

    .stat-terlambat strong {
        color: #E68B25;
    }

    .stat-izin {
        border-bottom-color: #668BE5;
    }

    .stat-izin .stat-icon {
        color: #4777D8;
        background: #E7EEFF;
    }

    .stat-izin strong {
        color: #4777D8;
    }

    .stat-sakit {
        border-bottom-color: #E66B83;
    }

    .stat-sakit .stat-icon {
        color: #D85D68;
        background: #FFE8EC;
    }

    .stat-sakit strong {
        color: #D85D68;
    }

    .stat-dinas {
        border-bottom-color: #9466D7;
    }

    .stat-dinas .stat-icon {
        color: #9466D7;
        background: #F0E8FF;
    }

    .stat-dinas strong {
        color: #9466D7;
    }

    .analysis-grid {
        display: grid;
        grid-template-columns: 1.15fr 1fr;
        gap: 20px;
    }

    .chart-layout {
        min-height: 260px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
    }

    .donut-chart {
        width: 205px;
        height: 205px;
        display: grid;
        place-items: center;
        position: relative;
        flex-shrink: 0;
        border-radius: 50%;
        background: conic-gradient(
            #4777D8 0% {{ $grafik['hadir'] }}%,
            #F39A38 {{ $grafik['hadir'] }}% {{ $grafik['hadir'] + $grafik['terlambat'] }}%,
            #4B9BE8 {{ $grafik['hadir'] + $grafik['terlambat'] }}% {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] }}%,
            #E66B83 {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] }}% {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] + $grafik['sakit'] }}%,
            #9466D7 {{ $grafik['hadir'] + $grafik['terlambat'] + $grafik['izin'] + $grafik['sakit'] }}% 100%
        );
    }

    .donut-chart.empty {
        background: #E9EDF5;
    }

    .donut-chart::before {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: white;
    }

    .donut-center {
        z-index: 1;
        text-align: center;
    }

    .donut-center strong {
        display: block;
        color: #172B50;
        font-size: 30px;
    }

    .donut-center span {
        color: #8190AC;
        font-size: 11px;
    }

    .chart-legend {
        display: flex;
        flex-direction: column;
        gap: 15px;
        min-width: 160px;
    }

    .legend-item {
        display: grid;
        grid-template-columns: 12px 1fr auto;
        align-items: center;
        gap: 10px;
        color: #52617D;
        font-size: 11px;
    }

    .legend-dot {
        width: 12px;
        height: 12px;
        border-radius: 4px;
    }

    .legend-item strong {
        color: #263653;
    }

    .period-summary {
        padding: 17px;
        border: 1px solid #DCE7FC;
        border-radius: 13px;
        background: #EDF3FF;
    }

    .period-summary h4 {
        margin-bottom: 8px;
        color: #263D70;
        font-size: 13px;
    }

    .period-summary p {
        color: #63779F;
        font-size: 11px;
        line-height: 1.7;
    }

    .table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 19px;
    }

    .table-heading h3 {
        color: #263653;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .table-heading p,
    .data-count {
        color: #8793A8;
        font-size: 11px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .report-table thead th {
        padding: 14px 12px;
        color: #4B5D84;
        background: #EAF0FF;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .report-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #EEF0F6;
        color: #53617D;
        font-size: 11px;
    }

    .report-table tbody tr:hover {
        background: #F8FAFF;
    }

    .report-table tfoot th {
        padding: 14px 12px;
        color: #263653;
        background: #F0F4FC;
        text-align: left;
        font-size: 11px;
    }

    .empty-row {
        padding: 28px !important;
        color: #8793A8 !important;
        text-align: center;
    }

    @media(max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .analysis-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 850px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-card strong {
            font-size: 24px;
        }

        .filter-grid,
        .report-info {
            grid-template-columns: 1fr;
        }

        .filter-card,
        .content-card,
        .table-card {
            padding: 16px;
        }

        .chart-layout {
            gap: 20px;
        }

        .donut-chart {
            width: 175px;
            height: 175px;
        }

        .donut-chart::before {
            width: 110px;
            height: 110px;
        }
    }

    @media print {
        .sidebar,
        .topbar,
        .main-footer,
        .filter-card,
        .btn-print {
            display: none !important;
        }

        .main-content {
            width: 100% !important;
            margin: 0 !important;
        }

        .content-wrapper {
            padding: 0 !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .report-table {
            min-width: 100% !important;
        }

        body {
            background: white !important;
        }

        .stat-card,
        .content-card,
        .table-card {
            box-shadow: none !important;
            break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')

<div class="report-page">

    <div class="report-heading">
        <div>
            <h2>Laporan Presensi Guru</h2>
            <p>Ringkasan dan laporan kehadiran guru berdasarkan periode tertentu.</p>
        </div>

        <div class="report-date">
            ▦ {{ now('Asia/Makassar')->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <section class="filter-card">

        <div class="section-heading">
            <h3>Filter Laporan Presensi</h3>
            <p>Pilih rentang tanggal dan status untuk melihat laporan.</p>
        </div>

        <form action="{{ route('kepala-sekolah.laporan-presensi') }}"
              method="GET">

            <div class="filter-grid">

                <div class="form-group">
                    <label for="start_date">Tanggal Awal</label>
                    <input type="date"
                           id="start_date"
                           name="start_date"
                           value="{{ $startDate }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="end_date">Tanggal Akhir</label>
                    <input type="date"
                           id="end_date"
                           name="end_date"
                           value="{{ $endDate }}"
                           min="{{ $startDate }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="status">Status Presensi</label>
                    <select id="status" name="status">
                        <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>
                            Semua Status
                        </option>
                        <option value="hadir" {{ $statusFilter === 'hadir' ? 'selected' : '' }}>
                            Hadir
                        </option>
                        <option value="terlambat" {{ $statusFilter === 'terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>
                        <option value="izin" {{ $statusFilter === 'izin' ? 'selected' : '' }}>
                            Izin
                        </option>
                        <option value="sakit" {{ $statusFilter === 'sakit' ? 'selected' : '' }}>
                            Sakit
                        </option>
                        <option value="dinas luar" {{ $statusFilter === 'dinas luar' ? 'selected' : '' }}>
                            Dinas Luar
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    Tampilkan
                </button>

                <a href="{{ route('kepala-sekolah.laporan-presensi') }}"
                   class="btn-reset">
                    Reset
                </a>

            </div>

        </form>

    </section>

    <div class="report-info">

        <div class="info-item">
            <span>Nama Pengguna</span>
            <strong>{{ auth()->user()->name }}</strong>
        </div>

        <div class="info-item">
            <span>Periode Laporan</span>
            <strong>{{ $namaPeriode }}</strong>
        </div>

    </div>

    <section class="stats-grid">

        <div class="stat-card stat-hadir">
            <div class="stat-icon">♟</div>
            <strong>{{ $totalHadir }}</strong>
            <span>Guru Hadir</span>
        </div>

        <div class="stat-card stat-terlambat">
            <div class="stat-icon">◷</div>
            <strong>{{ $totalTerlambat }}</strong>
            <span>Guru Terlambat</span>
        </div>

        <div class="stat-card stat-izin">
            <div class="stat-icon">▤</div>
            <strong>{{ $totalIzin }}</strong>
            <span>Guru Izin</span>
        </div>

        <div class="stat-card stat-sakit">
            <div class="stat-icon">♥</div>
            <strong>{{ $totalSakit }}</strong>
            <span>Guru Sakit</span>
        </div>

        <div class="stat-card stat-dinas">
            <div class="stat-icon">▣</div>
            <strong>{{ $totalDinasLuar }}</strong>
            <span>Dinas Luar</span>
        </div>

    </section>

    <div class="analysis-grid">

        <section class="content-card">

            <div class="section-heading">
                <h3>▥ Distribusi Status Kehadiran</h3>
                <p>Persentase rekapitulasi kehadiran guru.</p>
            </div>

            <div class="chart-layout">

                <div class="donut-chart {{ $totalKategori === 0 ? 'empty' : '' }}">
                    <div class="donut-center">
                        <strong>{{ $totalKategori }}</strong>
                        <span>Total Catatan</span>
                    </div>
                </div>

                <div class="chart-legend">

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#4777D8;"></span>
                        <span>Hadir</span>
                        <strong>{{ $totalHadir }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#F39A38;"></span>
                        <span>Terlambat</span>
                        <strong>{{ $totalTerlambat }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#4B9BE8;"></span>
                        <span>Izin</span>
                        <strong>{{ $totalIzin }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#E66B83;"></span>
                        <span>Sakit</span>
                        <strong>{{ $totalSakit }}</strong>
                    </div>

                    <div class="legend-item">
                        <span class="legend-dot" style="background:#9466D7;"></span>
                        <span>Dinas Luar</span>
                        <strong>{{ $totalDinasLuar }}</strong>
                    </div>

                </div>

            </div>

        </section>

        <section class="content-card">

            <div class="section-heading">
                <h3>▦ Ringkasan Laporan</h3>
                <p>Informasi hasil rekapitulasi berdasarkan filter.</p>
            </div>

            <div class="period-summary">
                <h4>ⓘ Laporan Periode</h4>
                <p>
                    Periode laporan: {{ $namaPeriode }}.
                    Total guru terdaftar: {{ $totalGuru }} orang.
                    Total catatan kehadiran: {{ $totalKategori }}.
                </p>
            </div>

            <div style="margin-top:15px;">
                <button type="button"
                        class="btn-print"
                        onclick="window.print()">
                    Cetak Laporan
                </button>
            </div>

        </section>

    </div>

    <section class="table-card">

        <div class="table-heading">

            <div>
                <h3>▤ Rincian Laporan Presensi Guru</h3>
                <p>Daftar rekapitulasi kehadiran setiap guru.</p>
            </div>

            <span class="data-count">
                {{ $rekapGuru->count() }} guru ditemukan
            </span>

        </div>

        <div class="table-responsive">

            <table class="report-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Guru</th>
                        <th>Hadir</th>
                        <th>Terlambat</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Dinas Luar</th>
                        <th>Total Catatan</th>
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
                            <td><strong>{{ $guru->name }}</strong></td>
                            <td>{{ $guru->hadir }}</td>
                            <td>{{ $guru->terlambat }}</td>
                            <td>{{ $guru->izin }}</td>
                            <td>{{ $guru->sakit }}</td>
                            <td>{{ $guru->dinas_luar }}</td>
                            <td><strong>{{ $jumlahStatus }}</strong></td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-row">
                                Belum ada data guru pada periode yang dipilih.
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
                        <th>{{ $totalKategori }}</th>
                    </tr>
                </tfoot>

            </table>

        </div>

    </section>

</div>

@endsection