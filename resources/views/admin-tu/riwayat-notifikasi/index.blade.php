
@extends('layouts.admin-tu')

@section('title', 'Riwayat Notifikasi')
@section('page-heading', 'Riwayat Notifikasi')

@push('styles')
<style>
    .history-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .history-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .history-heading h2 {
        color: #25365B;
        font-size: 19px;
        font-weight: 800;
    }

    .history-heading p {
        margin-top: 6px;
        color: #8793A8;
        font-size: 11px;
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
        grid-template-columns: repeat(3, minmax(0, 1fr));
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

    .panel {
        min-width: 0;
        padding: 21px;
        border: 1px solid #E5EAF3;
        border-radius: 15px;
        background: white;
        box-shadow: 0 3px 12px rgba(40, 65, 110, .035);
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

    .filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
        align-items: end;
        gap: 11px;
    }

    .filter-field label {
        display: block;
        margin-bottom: 7px;
        color: #65738D;
        font-size: 10px;
        font-weight: 700;
    }

    .filter-field input,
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

    .filter-field input:focus,
    .filter-field select:focus {
        border-color: #7898E8;
    }

    .btn {
        min-height: 40px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 10px 15px;
        border: 0;
        border-radius: 8px;
        font-family: inherit;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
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

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
    }

    .history-table th {
        padding: 13px 12px;
        color: #52617D;
        background: #F1F4FA;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
    }

    .history-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #EDF0F6;
        color: #52617D;
        font-size: 11px;
        vertical-align: middle;
    }

    .history-table tr:last-child td {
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

    .badge-green {
        color: #25805B;
        background: #E5F6ED;
    }

    .badge-red {
        color: #C84B55;
        background: #FDE8EA;
    }

    .badge-gray {
        color: #63738F;
        background: #EDF0F5;
    }

    .empty {
        padding: 35px 15px !important;
        color: #8793A8 !important;
        text-align: center;
    }

    .pagination-wrap {
        margin-top: 17px;
    }

    .pagination-wrap nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pagination-wrap nav div {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .pagination-wrap a,
    .pagination-wrap span {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #E3E9F3;
        border-radius: 7px;
        color: #526A9D;
        background: white;
        font-size: 10px;
        text-decoration: none;
    }

    .pagination-wrap span[aria-current="page"] span {
        color: white;
        border-color: #5578CE;
        background: #5578CE;
    }

    .notice {
        padding: 13px 15px;
        border: 1px solid #DCE6FC;
        border-radius: 10px;
        color: #456FC6;
        background: #EEF3FF;
        font-size: 11px;
        line-height: 1.7;
    }

    @media(max-width: 1100px) {
        .filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 650px) {
        .summary-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .summary-card {
            padding: 15px;
        }

        .summary-card strong {
            font-size: 23px;
        }

        .filter-grid {
            grid-template-columns: 1fr;
        }

        .panel {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="history-page">

    <div class="history-heading">
        <div>
            <h2>Riwayat Notifikasi Telegram</h2>
            <p>
                Pantau seluruh catatan pengiriman notifikasi Telegram
                kepada guru melalui sistem presensi.
            </p>
        </div>

        <div class="date-label">
            {{ \Illuminate\Support\Carbon::now('Asia/Makassar')->locale('id')->translatedFormat('d F Y') }}
            WITA
        </div>
    </div>

    <div class="summary-grid">
        <div class="summary-card">
            <span>Total Notifikasi</span>
            <strong>{{ $totalNotifikasi }}</strong>
        </div>

        <div class="summary-card">
            <span>Pengiriman Berhasil</span>
            <strong>{{ $totalBerhasil }}</strong>
        </div>

        <div class="summary-card">
            <span>Pengiriman Gagal</span>
            <strong>{{ $totalGagal }}</strong>
        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h3>Filter Riwayat</h3>
            <p>Gunakan pencarian dan filter untuk menemukan catatan pengiriman.</p>
        </div>

        <form method="GET" action="{{ route('admin-tu.riwayat-notifikasi.index') }}">
            <div class="filter-grid">

                <div class="filter-field">
                    <label for="search">Nama Guru</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Cari nama guru..."
                    >
                </div>

                <div class="filter-field">
                    <label for="status">Status</label>
                    <select name="status" id="status">
                        <option value="">Semua status</option>
                        <option value="berhasil" {{ $status === 'berhasil' ? 'selected' : '' }}>
                            Berhasil
                        </option>
                        <option value="gagal" {{ $status === 'gagal' ? 'selected' : '' }}>
                            Gagal
                        </option>
                    </select>
                </div>

                <div class="filter-field">
                    <label for="tanggal_mulai">Dari Tanggal</label>
                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ $tanggalMulai }}"
                    >
                </div>

                <div class="filter-field">
                    <label for="tanggal_selesai">Sampai Tanggal</label>
                    <input
                        type="date"
                        name="tanggal_selesai"
                        id="tanggal_selesai"
                        value="{{ $tanggalSelesai }}"
                    >
                </div>

                <button type="submit" class="btn btn-primary">
                    Cari Data
                </button>

                <a
                    href="{{ route('admin-tu.riwayat-notifikasi.index') }}"
                    class="btn btn-secondary"
                >
                    Reset
                </a>

            </div>
        </form>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h3>Daftar Riwayat Pengiriman</h3>
            <p>
                Catatan pengiriman Telegram yang tersimpan di database.
            </p>
        </div>

        @if(!$tableReady)
            <div class="notice">
                Tabel atau kolom riwayat notifikasi belum tersedia atau belum sesuai
                dengan struktur yang digunakan aplikasi.
            </div>
        @else
            <div class="table-wrap">
                <table class="history-table">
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
                                <td>
                                    {{ $riwayatNotifikasi->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="teacher-name">
                                        {{ $notifikasi->name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $notifikasi->notification_type === 'manual_reminder'
                                        ? 'Pengingat Presensi'
                                        : ucfirst(str_replace('_', ' ', $notifikasi->notification_type)) }}
                                </td>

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
                                    @php
                                        $waktu = $notifikasi->sent_at ?: $notifikasi->created_at;
                                    @endphp

                                    @if($waktu)
                                        {{ \Illuminate\Support\Carbon::parse($waktu)->timezone('Asia/Makassar')->format('d/m/Y H:i') }}
                                        WITA
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty">
                                    Belum ada riwayat notifikasi yang sesuai dengan pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($riwayatNotifikasi instanceof \Illuminate\Contracts\Pagination\Paginator && $riwayatNotifikasi->hasPages())
                <div class="pagination-wrap">
                    {{ $riwayatNotifikasi->links() }}
                </div>
            @endif
        @endif
    </div>

</div>
@endsection