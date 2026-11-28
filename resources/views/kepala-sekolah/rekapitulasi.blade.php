
@extends('layouts.kepala-sekolah')

@section('title', 'Rekapitulasi Presensi')
@section('page-title', 'Rekapitulasi Presensi')

@push('styles')
<style>
    .rekap-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: #263653;
    }

    .rekap-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .rekap-heading h2 {
        color: #1E2C48;
        font-size: 22px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .rekap-heading p {
        color: #8190AC;
        font-size: 12px;
    }

    .btn-print {
        padding: 12px 19px;
        border: 0;
        border-radius: 10px;
        color: white;
        background: #5278D5;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .filter-card,
    .summary-card,
    .table-card {
        padding: 23px;
        border: 1px solid #E5EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 4px 14px rgba(50,75,120,.04);
    }

    .section-title {
        margin-bottom: 20px;
    }

    .section-title h3 {
        color: #263653;
        font-size: 15px;
        font-weight: 800;
    }

    .section-title p {
        margin-top: 5px;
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
        height: 43px;
        padding: 10px 12px;
        border: 1px solid #E1E7F2;
        border-radius: 9px;
        color: #40516F;
        background: #FAFBFE;
        font-family: inherit;
        font-size: 11px;
    }

    .btn-filter,
    .btn-reset {
        height: 43px;
        padding: 0 19px;
        border: 0;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-filter {
        color: white;
        background: #5278D5;
    }

    .btn-reset {
        color: #52617D;
        background: #EDF1FA;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
    }

    .summary-item {
        padding: 17px;
        border: 1px solid #E5EAF3;
        border-radius: 12px;
        background: #FFFFFF;
    }

    .summary-item span {
        display: block;
        margin-bottom: 9px;
        color: #8190AC;
        font-size: 11px;
    }

    .summary-item strong {
        font-size: 25px;
        font-weight: 800;
    }

    .summary-hadir strong {
        color: #24976B;
    }

    .summary-terlambat strong {
        color: #E68B25;
    }

    .summary-izin strong {
        color: #4777D8;
    }

    .summary-sakit strong {
        color: #D85D68;
    }

    .summary-dinas strong {
        color: #9466D7;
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

    .table-heading p {
        color: #8793A8;
        font-size: 11px;
    }

    .total-data {
        color: #8190AC;
        font-size: 11px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .rekap-table {
        width: 100%;
        min-width: 850px;
        border-collapse: collapse;
    }

    .rekap-table thead th {
        padding: 14px 13px;
        color: #4B5D84;
        background: #EAF0FF;
        text-align: left;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .rekap-table tbody td {
        padding: 14px 13px;
        border-bottom: 1px solid #EEF0F6;
        color: #53617D;
        font-size: 11px;
    }

    .rekap-table tbody tr:hover {
        background: #F8FAFF;
    }

    .rekap-table tfoot th {
        padding: 14px 13px;
        color: #263653;
        background: #F0F4FC;
        font-size: 11px;
        text-align: left;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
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

    .badge-kosong {
        color: #71809F;
        background: #EDF1F7;
    }

    .empty-row {
        padding: 30px !important;
        color: #8793A8 !important;
        text-align: center;
    }

    .period-information {
        padding: 16px 18px;
        border: 1px solid #DCE7FC;
        border-radius: 12px;
        background: #EDF3FF;
        color: #63779F;
        font-size: 11px;
        line-height: 1.7;
    }

    .period-information strong {
        color: #263D70;
    }

    @media(max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .summary-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .filter-grid {
            grid-template-columns: 1fr;
        }

        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .filter-card,
        .summary-card,
        .table-card {
            padding: 16px;
        }

        .rekap-heading h2 {
            font-size: 19px;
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

        .rekap-table {
            min-width: 100% !important;
        }

        body {
            background: white !important;
        }
    }
</style>
@endpush

@section('content')

<div class="rekap-page">

    <div class="rekap-heading">
        <div>
            <h2>Rekapitulasi Presensi Guru</h2>
            <p>Rekap data kehadiran seluruh guru SMPS Waladun Sholeh.</p>
        </div>

        <button type="button" class="btn-print" onclick="window.print()">
            Cetak Rekapitulasi
        </button>
    </div>

    <section class="filter-card">

        <div class="section-title">
            <h3>Filter Rekapitulasi Presensi</h3>
            <p>Pilih periode tanggal untuk menampilkan data kehadiran guru.</p>
        </div>

        <form action="{{ route('kepala-sekolah.rekapitulasi') }}"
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
                        <option value="semua" {{ ($statusFilter ?? 'semua') === 'semua' ? 'selected' : '' }}>
                            Semua Status
                        </option>
                        <option value="hadir" {{ ($statusFilter ?? '') === 'hadir' ? 'selected' : '' }}>
                            Hadir
                        </option>
                        <option value="terlambat" {{ ($statusFilter ?? '') === 'terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>
                        <option value="izin" {{ ($statusFilter ?? '') === 'izin' ? 'selected' : '' }}>
                            Izin
                        </option>
                        <option value="sakit" {{ ($statusFilter ?? '') === 'sakit' ? 'selected' : '' }}>
                            Sakit
                        </option>
                        <option value="dinas luar" {{ ($statusFilter ?? '') === 'dinas luar' ? 'selected' : '' }}>
                            Dinas Luar
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn-filter">
                    Tampilkan
                </button>

                <a href="{{ route('kepala-sekolah.rekapitulasi') }}"
                   class="btn-reset"
                   style="display:grid;place-items:center;text-decoration:none;">
                    Reset
                </a>

            </div>

        </form>

    </section>

    <section class="summary-card">

        <div class="section-title">
            <h3>Ringkasan Kehadiran</h3>
            <p>Jumlah status presensi pada periode yang dipilih.</p>
        </div>

        <div class="summary-grid">

            <div class="summary-item summary-hadir">
                <span>Hadir</span>
                <strong>{{ $totalHadir }}</strong>
            </div>

            <div class="summary-item summary-terlambat">
                <span>Terlambat</span>
                <strong>{{ $totalTerlambat }}</strong>
            </div>

            <div class="summary-item summary-izin">
                <span>Izin</span>
                <strong>{{ $totalIzin }}</strong>
            </div>

            <div class="summary-item summary-sakit">
                <span>Sakit</span>
                <strong>{{ $totalSakit }}</strong>
            </div>

            <div class="summary-item summary-dinas">
                <span>Dinas Luar</span>
                <strong>{{ $totalDinasLuar }}</strong>
            </div>

        </div>

    </section>

    <div class="period-information">
        <strong>Periode laporan:</strong> {{ $namaPeriode }}.
        <strong>Total guru:</strong> {{ $totalGuru }} orang.
        <strong>Total catatan:</strong> {{ $totalKategori }}.
        Data izin, sakit, dan dinas luar hanya dihitung setelah disetujui Kepala Sekolah.
    </div>

    <section class="table-card">

        <div class="table-heading">

            <div>
                <h3>Rincian Rekapitulasi Presensi</h3>
                <p>Daftar status kehadiran masing-masing guru.</p>
            </div>

            <span class="total-data">
                {{ $rekapGuru->count() }} guru ditemukan
            </span>

        </div>

        <div class="table-responsive">

            <table class="rekap-table">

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

                            <td><strong>{{ $jumlahStatus }}</strong></td>

                            <td>
                                @if($jumlahStatus === 0)
                                    <span class="status-badge badge-kosong">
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
                            <td colspan="9" class="empty-row">
                                Belum ada data guru pada periode ini.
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
                        <th>{{ $totalGuru }} Guru</th>
                    </tr>
                </tfoot>

            </table>

        </div>

    </section>

</div>

@endsection