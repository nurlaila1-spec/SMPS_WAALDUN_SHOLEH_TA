
@extends('layouts.admin-tu')

@section('title', 'Pengajuan Izin Guru')
@section('page-heading', 'Pengajuan Izin Guru')

@push('styles')
<style>
    .page-header {
        padding: 22px;
        margin-bottom: 20px;
        border-radius: 15px;
        color: white;
        background: linear-gradient(110deg, #6688E5, #A9A5F0);
    }

    .page-header h2 {
        margin-bottom: 7px;
        color: white;
        font-size: 21px;
    }

    .page-header p {
        color: white;
        font-size: 12px;
    }

    .panel {
        padding: 20px;
        border: 1px solid #E6EAF2;
        border-radius: 15px;
        background: white;
    }

    .panel h3 {
        margin-bottom: 8px;
        color: #263653;
        font-size: 16px;
    }

    .panel-description {
        margin-bottom: 18px;
        color: #8793A8;
        font-size: 12px;
    }

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    th {
        padding: 13px 12px;
        color: #66758F;
        background: #F3F6FC;
        font-size: 11px;
        text-align: left;
        white-space: nowrap;
    }

    td {
        padding: 13px 12px;
        border-bottom: 1px solid #EDF0F5;
        color: #4B5B76;
        font-size: 11px;
        vertical-align: top;
    }

    .teacher-name {
        color: #263653;
        font-weight: 700;
    }

    .teacher-username {
        display: block;
        margin-top: 4px;
        color: #8793A8;
    }

    .status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        color: #A87324;
        background: #FFF0D9;
        font-size: 10px;
        font-weight: 700;
    }

    .reason {
        max-width: 220px;
        white-space: normal;
        line-height: 1.6;
    }

    .attachment {
        color: #4778D5;
        font-weight: 700;
        text-decoration: none;
    }

    .attachment:hover {
        text-decoration: underline;
    }

    .action-form {
        display: grid;
        gap: 8px;
        min-width: 180px;
        margin-bottom: 12px;
    }

    .action-form textarea {
        width: 100%;
        min-height: 55px;
        padding: 9px;
        border: 1px solid #DDE3ED;
        border-radius: 7px;
        font-family: inherit;
        font-size: 11px;
        resize: vertical;
    }

    .btn {
        padding: 9px 13px;
        border: 0;
        border-radius: 7px;
        color: white;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-approve {
        background: #2BA879;
    }

    .btn-reject {
        background: #DB626C;
    }

    .btn-back {
        display: inline-block;
        padding: 9px 13px;
        margin-bottom: 15px;
        border-radius: 7px;
        color: white;
        background: #6688D9;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .empty {
        padding: 35px 15px;
        color: #8793A8;
        text-align: center;
    }

    .alert {
        padding: 12px 15px;
        margin-bottom: 15px;
        border-radius: 8px;
        font-size: 12px;
    }

    .alert-success {
        color: #23774D;
        background: #E2F5E9;
    }

    .alert-danger {
        color: #B83F4C;
        background: #FFE8E9;
    }

    .pagination-area {
        margin-top: 18px;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h2>Pengajuan Izin Guru</h2>
    <p>Kelola pemeriksaan dan persetujuan pengajuan izin guru SMPS Waladun Sholeh.</p>
</div>

<a href="{{ route('admin-tu.dashboard') }}" class="btn-back">
    Kembali ke Dashboard
</a>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="panel">
    <h3>Daftar Pengajuan Izin</h3>

    <p class="panel-description">
        Pengajuan berikut menunggu pemeriksaan Admin TU.
    </p>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Guru</th>
                    <th>Jenis Izin</th>
                    <th>Tanggal Izin</th>
                    <th>Alasan</th>
                    <th>Lampiran</th>
                    <th>Status</th>
                    <th>Keputusan Admin TU</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuanIzin as $item)
                    <tr>
                        <td>
                            {{ $pengajuanIzin->firstItem() + $loop->index }}
                        </td>

                        <td>
                            <span class="teacher-name">
                                {{ $item->user->name ?? 'Guru tidak ditemukan' }}
                            </span>

                            <span class="teacher-username">
                                {{ $item->user->username ?? '-' }}
                            </span>
                        </td>

                        <td>
                            {{ $item->leave_type }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->start_date)->format('d/m/Y') }}
                            <br>
                            sampai
                            <br>
                            {{ \Carbon\Carbon::parse($item->end_date)->format('d/m/Y') }}
                        </td>

                        <td>
                            <div class="reason">
                                {{ $item->reason }}
                            </div>
                        </td>

                        <td>
                            @if($item->attachment)
                                <a
                                    href="{{ route('admin-tu.pengajuan-izin.attachment', $item->id) }}"
                                    class="attachment"
                                    target="_blank"
                                    rel="noopener">
                                    Unduh Lampiran
                                </a>
                            @else
                                Tidak ada lampiran
                            @endif
                        </td>

                        <td>
                            <span class="status">
                                Menunggu TU
                            </span>
                        </td>

                        <td>
                            <form
                                action="{{ route('guru.persetujuan-izin.tu.approve', $item->id) }}"
                                method="POST"
                                class="action-form"
                                onsubmit="return confirm('Setujui pengajuan dan teruskan kepada Kepala Sekolah?')">
                                @csrf

                                <textarea
                                    name="tu_note"
                                    maxlength="1000"
                                    placeholder="Catatan Admin TU (opsional)"></textarea>

                                <button type="submit" class="btn btn-approve">
                                    Setujui
                                </button>
                            </form>

                            <form
                                action="{{ route('guru.persetujuan-izin.tu.reject', $item->id) }}"
                                method="POST"
                                class="action-form"
                                onsubmit="return confirm('Tolak pengajuan izin ini?')">
                                @csrf

                                <textarea
                                    name="tu_note"
                                    required
                                    minlength="5"
                                    maxlength="1000"
                                    placeholder="Alasan penolakan"></textarea>

                                <button type="submit" class="btn btn-reject">
                                    Tolak
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada pengajuan izin yang menunggu pemeriksaan Admin TU.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengajuanIzin->hasPages())
        <div class="pagination-area">
            {{ $pengajuanIzin->links() }}
        </div>
    @endif
</div>

@endsection