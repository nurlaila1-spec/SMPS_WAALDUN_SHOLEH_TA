
@extends('layouts.admin-tu')

@section('title', 'Laporan Presensi Bulanan')
@section('page-heading', 'Laporan Presensi')

@push('styles')
<style>
    .report-page {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .report-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .report-heading h2 {
        color: #25365B;
        font-size: 19px;
        font-weight: 800;
    }

    .report-heading p {
        margin-top: 6px;
        color: #8793A8;
        font-size: 11px;
        line-height: 1.6;
    }

    .panel {
        min-width: 0;
        padding: 21px;
        border: 1px solid #E5EAF3;
        border-radius: 15px;
        background: white;
        box-shadow: 0 3px 12px rgba(40,65,110,.035);
    }

    .panel-heading {
        margin-bottom: 16px;
    }

    .panel-heading h3 {
        color: #25365B;
        font-size: 14px;
        font-weight: 800;
    }

    .panel-heading p {
        margin-top: 5px;
        color: #8793A8;
        font-size: 11px;
    }

    .filter-form {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-field {
        min-width: 150px;
    }

    .filter-field label {
        display: block;
        margin-bottom: 7px;
        color: #65738D;
        font-size: 10px;
        font-weight: 700;
    }

    .filter-field select {
        width: 100%;
        height: 40px;
        padding: 0 11px;
        border: 1px solid #E1E7F1;
        border-radius: 8px;
        outline: none;
        color: #435573;
        background: #FBFCFE;
        font-family: inherit;
        font-size: 11px;
    }

    .btn {
        min-height: 40px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border: 0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-primary {
        color: white;
        background: #5578CE;
    }

    .btn-primary:hover {
        background: #4267BF;
    }

    .btn-secondary {
        color: #526A9D;
        background: #EDF2FC;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .summary-card {
        padding: 17px;
        border: 1px solid #E5EAF3;
        border-radius: 13px;
        background: white;
    }

    .summary-card span {
        display: block;
        color: #8491A8;
        font-size: 10px;
        font-weight: 600;
    }

    .summary-card strong {
        display: block;
        margin-top: 10px;
        color: #25365B;
        font-size: 25px;
        font-weight: 800;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .report-table th {
        padding: 13px 11px;
        color: #52617D;
        background: #F1F4FA;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .report-table td {
        padding: 13px 11px;
        border-bottom: 1px solid #EDF0F6;
        color: #52617D;
        font-size: 11px;
        vertical-align: middle;
    }

    .report-table tbody tr:last-child td {
        border-bottom: 1px solid #DDE4EF;
    }

    .report-table tfoot td {
        padding: 14px 11px;
        color: #25365B;
        background: #F1F4FA;
        font-size: 11px;
        font-weight: 800;
    }

    .teacher-name {
        color: #34496F;
        font-weight: 700;
    }

    .text-center {
        text-align: center !important;
    }

    .report-note {
        margin-top: 14px;
        color: #8793A8;
        font-size: 10px;
        line-height: 1.7;
    }

    .report-identity {
        display: none;
    }

    .empty {
        padding: 30px 15px !important;
        color: #8793A8 !important;
        text-align: center;
    }

    @media(max-width: 1000px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 600px) {
        .summary-grid {
            gap: 9px;
        }

        .summary-card {
            padding: 13px;
        }

        .summary-card strong {
            font-size: 21px;
        }

        .panel {
            padding: 15px;
        }

        .filter-form {
            align-items: stretch;
            flex-direction: column;
        }

        .filter-field {
            width: 100%;
        }

        .filter-form .btn {
            width: 100%;
        }
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            color: #222 !important;
            background: white !important;
            font-family: Arial, sans-serif !important;
        }

        .sidebar,
        .sidebar-overlay,
        .topbar,
        .footer,
        .mobile-toggle,
        .filter-panel,
        .no-print {
            display: none !important;
        }

        .main-area {
            margin: 0 !important;
            min-height: auto !important;
        }

        .content-area {
            padding: 0 !important;
            overflow: visible !important;
        }

        .report-page {
            gap: 12px !important;
        }

        .panel,
        .summary-card {
            padding: 12px !important;
            border: 1px solid #D5D5D5 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            break-inside: avoid;
        }

        .summary-grid {
            grid-template-columns: repeat(4, 1fr) !important;
        }

        .summary-card strong {
            color: #222 !important;
            font-size: 20px !important;
        }

        .report-heading h2 {
            color: #111 !important;
            font-size: 18px !important;
        }

        .report-heading p,
        .report-note {
            color: #444 !important;
        }

        .report-identity {
            display: block !important;
            margin-bottom: 8px;
            text-align: center;
        }

        .report-identity h2 {
            font-size: 16px;
            margin-bottom: 4px;
        }

        .report-identity p {
            font-size: 10px;
            margin: 3px 0;
        }

        .table-wrap {
            overflow: visible !important;
        }

        .report-table {
            min-width: 0 !important;
            width: 100% !important;
        }

        .report-table th,
        .report-table td {
            padding: 8px 6px !important;
            border: 1px solid #BFC5CE !important;
            color: #222 !important;
            font-size: 9px !important;
        }

        .report-table th,
        .report-table tfoot td {
            background: #EAEFF5 !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-table tr {
            break-inside: avoid;
        }
    }
</style>
@endpush

@section('content')
<div class="report-page">

    <div class="report-heading">
        <div>
            <h2>Rekap Laporan Presensi Guru</h2>
            <p>
                Rekapitulasi presensi guru berdasarkan bulan dan tahun yang dipilih.
            </p>
        </div>

        <div class="no-print" style="display:flex;gap:9px;flex-wrap:wrap;">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                🖨 Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="panel filter-panel">
        <div class="panel-heading">
            <h3>Filter Periode Laporan</h3>
            <p>Pilih bulan dan tahun untuk melihat rekap presensi.</p>
        </div>

        <form method="GET" action="{{ route('admin-tu.laporan.index') }}" class="filter-form">

            <div class="filter-field">
                <label for="bulan">Bulan</label>
                <select name="bulan" id="bulan">
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ (int) $bulan === $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->locale('id')->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="filter-field">
                <label for="tahun">Tahun</label>
                <select name="tahun" id="tahun">
                    @for($i = now('Asia/Makassar')->year; $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ (int) $tahun === $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Tampilkan Laporan
            </button>

            <a href="{{ route('admin-tu.laporan.index') }}" class="btn btn-secondary">
                Reset
            </a>

        </form>
    </div>

    <div class="report-identity">
        <h2>SMPS WALADUN SHOLEH</h2>
        <p>SISTEM INFORMASI PRESENSI GURU</p>
        <p>REKAPITULASI LAPORAN PRESENSI BULAN {{ strtoupper($namaBulan) }} {{ $tahun }}</p>
        <p>Periode: {{ $awalBulan->format('d/m/Y') }} sampai {{ $akhirBulan->format('d/m/Y') }}</p>
    </div>

    @if(!$tabelTersedia)
        <div class="panel">
            <p class="empty">
                Tabel atau kolom presensi belum tersedia. Periksa struktur tabel attendances.
            </p>
        </div>
    @else

        <div class="summary-grid">

            <div class="summary-card">
                <span>Total Guru</span>
                <strong>{{ $teachers->count() }}</strong>
            </div>

            <div class="summary-card">
                <span>Total Catatan Presensi</span>
                <strong>{{ $totalCatatan }}</strong>
            </div>

            <div class="summary-card">
                <span>Total Hadir</span>
                <strong>{{ $totalHadir }}</strong>
            </div>

            <div class="summary-card">
                <span>Total Terlambat</span>
                <strong>{{ $totalTerlambat }}</strong>
            </div>

        </div>

        <div class="panel">

            <div class="panel-heading">
                <h3>Rekap Presensi Per Guru</h3>
                <p>
                    Periode {{ $namaBulan }} {{ $tahun }}.
                    Data dihitung berdasarkan catatan presensi dalam database.
                </p>
            </div>

            <div class="table-wrap">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th>Nama Guru</th>
                            <th class="text-center">Total Catatan</th>
                            <th class="text-center">Hadir</th>
                            <th class="text-center">Terlambat</th>
                            <th class="text-center">Izin</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($rekapPresensi as $guru)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="teacher-name">{{ $guru->nama }}</td>
                                <td class="text-center">{{ $guru->total_catatan }}</td>
                                <td class="text-center">{{ $guru->hadir }}</td>
                                <td class="text-center">{{ $guru->terlambat }}</td>
                                <td class="text-center">{{ $guru->izin }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty">
                                    Belum ada data guru untuk ditampilkan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="2">TOTAL</td>
                            <td class="text-center">{{ $totalCatatan }}</td>
                            <td class="text-center">{{ $totalHadir }}</td>
                            <td class="text-center">{{ $totalTerlambat }}</td>
                            <td class="text-center">{{ $totalIzin }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="report-note">
                Keterangan: Hadir dihitung dari catatan dengan waktu check-in
                yang terisi dan status bukan izin atau terlambat.
                Terlambat dan izin dihitung berdasarkan nilai kolom status.
                Laporan ini tidak menghitung ketidakhadiran berdasarkan kalender
                hari kerja.
            </p>

        </div>
    @endif

    <div class="no-print" style="display:flex;justify-content:flex-end;">
        <button type="button" class="btn btn-primary" onclick="window.print()">
            🖨 Cetak Laporan / Simpan PDF
        </button>
    </div>

</div>
@endsection