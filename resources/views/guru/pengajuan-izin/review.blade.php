
@extends('layouts.guru')

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@push('styles')
<style>
.review-page {
    display: grid;
    gap: 18px;
}

.review-card {
    padding: 18px;
    border: 1px solid #e7eaf3;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 5px 18px rgba(55,79,139,.05);
}

.review-card h3 {
    margin-bottom: 12px;
    color: #1f2a44;
    font-size: 15px;
}

.review-table-wrap {
    overflow-x: auto;
}

.review-table {
    width: 100%;
    min-width: 750px;
    border-collapse: collapse;
}

.review-table th {
    padding: 12px;
    text-align: left;
    color: #3459ad;
    background: #edf2ff;
    font-size: 10px;
}

.review-table td {
    padding: 13px 12px;
    border-bottom: 1px solid #edf0f6;
    color: #52617e;
    vertical-align: top;
    font-size: 11px;
}

.review-note {
    width: 100%;
    min-width: 150px;
    min-height: 65px;
    padding: 9px;
    border: 1px solid #e1e6f1;
    border-radius: 8px;
    resize: vertical;
    font: inherit;
}

.review-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 7px;
    margin-top: 8px;
}

.review-button {
    padding: 8px 11px;
    border: 0;
    border-radius: 7px;
    font-size: 10px;
    font-weight: 700;
    cursor: pointer;
}

.review-approve {
    color: #28765d;
    background: #dff4eb;
}

.review-reject {
    color: #bd5360;
    background: #fce7ea;
}

.review-alert {
    padding: 12px;
    border-radius: 9px;
    color: #28765d;
    background: #dff4eb;
    font-size: 11px;
}

.review-empty {
    padding: 30px;
    text-align: center;
    color: #71809f;
    font-size: 12px;
}
</style>
@endpush

@section('content')
<div class="review-page">

    @if(session('success'))
        <div class="review-alert">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="review-alert" style="color:#bd5360;background:#fce7ea;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="review-card">
        <h3>{{ $pageTitle }}</h3>

        <div class="review-table-wrap">
            <table class="review-table">
                <thead>
                    <tr>
                        <th>GURU</th>
                        <th>JENIS IZIN</th>
                        <th>TANGGAL</th>
                        <th>ALASAN</th>
                        <th>LAMPIRAN</th>
                        <th>KEPUTUSAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->user->name ?? 'Pengguna' }}</strong>
                            </td>
                            <td>{{ $item->leave_type }}</td>
                            <td>
                                {{ $item->start_date->format('d/m/Y') }}
                                sampai
                                {{ $item->end_date->format('d/m/Y') }}
                            </td>
                            <td>{{ $item->reason }}</td>
                            <td>
                                @if($item->attachment)
                                    <a href="{{ route('guru.pengajuan-izin.attachment', $item->id) }}">
                                        Unduh lampiran
                                    </a>
                                @else
                                    Tidak ada
                                @endif
                            </td>
                            <td>
                                @if($stage === 'tu')
                                    <form method="POST"
                                          action="{{ route('guru.persetujuan-izin.tu.approve', $item->id) }}">
                                        @csrf
                                        <textarea class="review-note"
                                                  name="note"
                                                  placeholder="Catatan Kepala TU"></textarea>
                                        <div class="review-actions">
                                            <button class="review-button review-approve" type="submit">
                                                Teruskan ke Kepala Sekolah
                                            </button>
                                        </div>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('guru.persetujuan-izin.tu.reject', $item->id) }}"
                                          onsubmit="return confirm('Tolak pengajuan izin ini?')">
                                        @csrf
                                        <textarea class="review-note"
                                                  name="note"
                                                  required
                                                  minlength="5"
                                                  placeholder="Alasan penolakan"></textarea>
                                        <div class="review-actions">
                                            <button class="review-button review-reject" type="submit">
                                                Tolak
                                            </button>
                                        </div>
                                    </form>
                                @else
                                    <div style="margin-bottom:10px;">
                                        <strong>Pemeriksaan Kepala TU:</strong>
                                        {{ $item->tu_note ?: 'Disetujui tanpa catatan.' }}
                                    </div>

                                    <form method="POST"
                                          action="{{ route('guru.persetujuan-izin.principal.approve', $item->id) }}">
                                        @csrf
                                        <textarea class="review-note"
                                                  name="note"
                                                  placeholder="Catatan Kepala Sekolah"></textarea>
                                        <div class="review-actions">
                                            <button class="review-button review-approve" type="submit">
                                                Setujui Izin
                                            </button>
                                        </div>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('guru.persetujuan-izin.principal.reject', $item->id) }}"
                                          onsubmit="return confirm('Tolak pengajuan izin ini?')">
                                        @csrf
                                        <textarea class="review-note"
                                                  name="note"
                                                  required
                                                  minlength="5"
                                                  placeholder="Alasan penolakan"></textarea>
                                        <div class="review-actions">
                                            <button class="review-button review-reject" type="submit">
                                                Tolak
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="review-empty">
                                    Tidak ada pengajuan izin yang menunggu pemeriksaan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:15px;">
            {{ $requests->links() }}
        </div>
    </div>

</div>
@endsection