
@extends('layouts.admin-tu')

@section('title', 'Data Guru')
@section('page-heading', 'Data Guru')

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

    .summary-card {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 19px;
        margin-bottom: 20px;
        border: 1px solid #E7EAF3;
        border-radius: 16px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(55,79,139,.06);
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        color: #4778D5;
        background: #E4ECFF;
        font-size: 21px;
    }

    .summary-card strong {
        display: block;
        color: #1F2A44;
        font-size: 23px;
        font-weight: 800;
    }

    .summary-card span {
        color: #71809F;
        font-size: 11px;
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

    .import-box {
        padding: 19px;
        border: 1px dashed #A9BCEB;
        border-radius: 13px;
        background: #F7F9FF;
    }

    .import-box p {
        margin-bottom: 12px;
        color: #64738F;
        font-size: 12px;
        line-height: 1.7;
    }

    .import-form {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .file-input {
        max-width: 100%;
        padding: 9px;
        border: 1px solid #E1E7F1;
        border-radius: 9px;
        background: #fff;
        color: #52617D;
        font-size: 11px;
    }

    .search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .search-input {
        width: 260px;
        max-width: 100%;
        min-height: 40px;
        padding: 9px 12px;
        border: 1px solid #E1E7F1;
        border-radius: 9px;
        outline: none;
        color: #455778;
        background: #fff;
        font-family: inherit;
        font-size: 11px;
    }

    .search-input:focus {
        border-color: #6688D9;
        box-shadow: 0 0 0 3px rgba(102,136,217,.12);
    }

    .btn-data {
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 14px;
        border: none;
        border-radius: 9px;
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

    .btn-template {
        color: #496FC7;
        border: 1px solid #DCE5FC;
        background: #EEF3FF;
    }

    .btn-template:hover {
        color: #3459AD;
        background: #E2EAFE;
    }

    .data-table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #E9EDF5;
        border-radius: 11px;
    }

    .data-table {
        width: 100%;
        min-width: 700px;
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

    .teacher-info {
        display: flex;
        align-items: center;
        gap: 10px;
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

    .status-active {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        color: #28765D;
        background: #DDF3E8;
        font-size: 9px;
        font-weight: 750;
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

    .alert-data {
        padding: 12px 15px;
        margin-bottom: 16px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 650;
    }

    .alert-success-data {
        color: #25784D;
        background: #E2F5E9;
    }

    .alert-error-data {
        color: #C8414B;
        background: #FFE8E9;
    }

    .error-list {
        margin-top: 8px;
        padding-left: 18px;
        font-size: 11px;
        line-height: 1.8;
    }

    .empty-data {
        padding: 35px 15px;
        color: #8995A9;
        font-size: 12px;
        text-align: center;
    }

    @media(max-width: 600px) {
        .data-panel {
            padding: 15px;
        }

        .search-form {
            width: 100%;
        }

        .search-input {
            width: 100%;
            flex: 1;
        }

        .import-form {
            align-items: stretch;
            flex-direction: column;
        }

        .import-form .btn-data {
            width: 100%;
        }

        .pagination-wrap {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="page-intro">
    <h2>Data Guru</h2>
    <p>Kelola informasi akun guru SMPS Waladun Sholeh.</p>
</div>

@if(session('success'))
    <div class="alert-data alert-success-data">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-data alert-error-data">
        {{ session('error') }}
    </div>
@endif

@if(session('import_errors'))
    <div class="alert-data alert-error-data">
        <strong>Beberapa data tidak berhasil diimpor:</strong>
        <ul class="error-list">
            @foreach(session('import_errors') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="summary-card">
    <div class="summary-icon">♙</div>
    <div>
        <strong>{{ $totalGuru }}</strong>
        <span>Total Guru Terdaftar</span>
    </div>
</div>

<div class="data-panel">
    <div class="panel-heading">
        <div>
            <h3>Import Data Guru</h3>
            <p>Masukkan data guru melalui file CSV dari Excel.</p>
        </div>

        <a href="{{ route('admin-tu.data-guru.template') }}" class="btn-data btn-template">
            ↓ Unduh Template CSV
        </a>
    </div>

    <div class="import-box">
        <p>
            Gunakan file CSV dengan kolom ID Guru, NIP/NUPTK, Nama Guru,
            Jenis Guru, Email, No. HP, dan Status Akun.
            Username dan password awal akun guru menggunakan NIP/NUPTK.
            Jenis Guru digunakan untuk menentukan kelompok jadwal Reguler atau Piket.
        </p>

        <form action="{{ route('admin-tu.data-guru.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="import-form">
            @csrf

            <input
                type="file"
                name="file"
                class="file-input"
                accept=".csv,text/csv"
                required
            >

            <button type="submit"
                class="btn-data"
                onclick="return confirm('Impor data guru dari file CSV ini?')">
                ↑ Import Data Guru
            </button>
        </form>

        @error('file')
            <div style="margin-top:10px;color:#C8414B;font-size:11px;">
                {{ $message }}
            </div>
        @enderror
    </div>
</div>

<div class="data-panel">
    <div class="panel-heading">
        <div>
            <h3>Daftar Guru</h3>
            <p>Informasi seluruh guru yang terdaftar dalam sistem.</p>
        </div>

        <form action="{{ route('admin-tu.data-guru.index') }}"
              method="GET"
              class="search-form">

            <input
                type="text"
                name="search"
                class="search-input"
                value="{{ request('search') }}"
                placeholder="Cari nama, username, atau email..."
            >

            <button type="submit" class="btn-data">
                🔍 Cari
            </button>

            @if(request('search'))
                <a href="{{ route('admin-tu.data-guru.index') }}"
                   class="btn-data btn-template">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="data-table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Guru</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Chat ID Telegram</th>
                    <th>Role</th>
                </tr>
            </thead>

            <tbody>
                @forelse($guru as $index => $teacher)
                    <tr>
                        <td>{{ $guru->firstItem() + $index }}</td>

                        <td>
                            <div class="teacher-info">
                                <div class="teacher-avatar">
                                    {{ strtoupper(substr($teacher->name, 0, 1)) }}
                                </div>

                                <div>
                                    <strong>{{ $teacher->name }}</strong>
                                    <span>Guru SMPS Waladun Sholeh</span>
                                </div>
                            </div>
                        </td>

                        <td>{{ $teacher->username }}</td>

                        <td>{{ $teacher->email }}</td>

                        <td>
                            {{ $teacher->telegram_chat_id ?: 'Belum terhubung' }}
                        </td>

                        <td>
                            <span class="status-active">Guru</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-data">
                            Belum ada data guru yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        <span>
            Menampilkan {{ $guru->firstItem() ?? 0 }}
            sampai {{ $guru->lastItem() ?? 0 }}
            dari {{ $guru->total() }} guru
        </span>

        {{ $guru->links() }}
    </div>
</div>

@endsection