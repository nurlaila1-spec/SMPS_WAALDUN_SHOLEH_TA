
@extends('layouts.guru')

@section('title', 'Pengajuan Izin')
@section('page-title', 'Pengajuan Izin')

@push('styles')
<style>
.leave-page {
    display: grid;
    gap: 20px;
}

.leave-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.leave-heading h2 {
    font-size: 19px;
    color: #1f2a44;
}

.leave-heading p {
    color: #71809f;
    margin-top: 5px;
    font-size: 12px;
}

.leave-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
}

.leave-stat,
.leave-card {
    background: #fff;
    border: 1px solid #e7eaf3;
    border-radius: 15px;
    padding: 18px;
    box-shadow: 0 5px 18px rgba(55,79,139,.05);
}

.leave-stat span {
    display: block;
    color: #71809f;
    font-size: 11px;
}

.leave-stat strong {
    display: block;
    margin-top: 8px;
    color: #1f2a44;
    font-size: 25px;
}

.leave-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.1fr) minmax(320px, .9fr);
    gap: 18px;
    align-items: start;
}

.leave-card h3 {
    font-size: 15px;
    margin-bottom: 7px;
}

.leave-description {
    color: #71809f;
    font-size: 11px;
    margin-bottom: 18px;
}

.leave-form {
    display: grid;
    gap: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 7px;
    color: #435477;
    font-size: 11px;
    font-weight: 700;
}

.form-control {
    width: 100%;
    min-height: 42px;
    padding: 10px 12px;
    border: 1px solid #e1e6f1;
    border-radius: 9px;
    outline: none;
    background: #fbfcff;
    color: #263653;
    font: inherit;
}

.form-control:focus {
    border-color: #6688d9;
    box-shadow: 0 0 0 3px rgba(102,136,217,.10);
}

textarea.form-control {
    min-height: 110px;
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

.form-error {
    display: block;
    color: #bd5360;
    margin-top: 5px;
    font-size: 10px;
}

.btn-primary,
.btn-secondary,
.btn-danger {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    min-height: 41px;
    padding: 10px 16px;
    border: 0;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
}

.btn-primary {
    color: #fff;
    background: linear-gradient(110deg, #557bd8, #7894e8);
}

.btn-secondary {
    color: #3459ad;
    background: #eaf0ff;
}

.btn-danger {
    color: #b94e5c;
    background: #fce7ea;
}

.btn-primary:hover {
    filter: brightness(.96);
}

.alert {
    padding: 12px 15px;
    border-radius: 10px;
    font-size: 12px;
}

.alert-success {
    color: #28765d;
    background: #dff4eb;
}

.alert-danger {
    color: #bd5360;
    background: #fce7ea;
}

.calendar-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 15px;
}

.calendar-header strong {
    color: #273b60;
    font-size: 13px;
}

.calendar-nav {
    display: flex;
    gap: 7px;
}

.calendar-nav button {
    width: 30px;
    height: 30px;
    border: 1px solid #e4e9f4;
    border-radius: 8px;
    color: #3459ad;
    background: #f7f9ff;
}

.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 5px;
}

.calendar-day-name {
    padding: 8px 0;
    text-align: center;
    color: #71809f;
    font-size: 10px;
    font-weight: 700;
}

.calendar-date {
    position: relative;
    min-height: 39px;
    display: grid;
    place-items: center;
    border: 1px solid transparent;
    border-radius: 8px;
    color: #435477;
    background: #f7f9ff;
    font-size: 11px;
}

.calendar-date.empty {
    background: transparent;
}

.calendar-date.past {
    color: #b7bdca;
    background: #f1f2f5;
}

.calendar-date.sunday,
.calendar-date.holiday {
    color: #c34f5c;
    background: #fff0f1;
}

.calendar-date.selected {
    color: #fff;
    background: #6688d9;
    border-color: #496fc7;
}

.calendar-date.today {
    border-color: #6688d9;
    font-weight: 800;
}

.calendar-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 15px;
    color: #71809f;
    font-size: 10px;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
}

.legend-color {
    width: 9px;
    height: 9px;
    border-radius: 3px;
}

.holiday-info {
    margin-top: 13px;
    padding: 10px;
    border-radius: 8px;
    color: #a74753;
    background: #fff0f1;
    font-size: 10px;
}

.leave-table-wrap {
    overflow-x: auto;
}

.leave-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

.leave-table th {
    padding: 12px;
    text-align: left;
    color: #3459ad;
    background: #edf2ff;
    font-size: 10px;
}

.leave-table td {
    padding: 13px 12px;
    border-bottom: 1px solid #edf0f6;
    color: #52617e;
    font-size: 11px;
}

.status-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.status-pending {
    color: #a96b22;
    background: #fff0dd;
}

.status-approved {
    color: #28765d;
    background: #dff4eb;
}

.status-rejected {
    color: #bd5360;
    background: #fce7ea;
}

.status-principal {
    color: #5c54a5;
    background: #eeebff;
}

@media(max-width: 900px) {
    .leave-layout {
        grid-template-columns: 1fr;
    }

    .leave-stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 520px) {
    .leave-stat,
    .leave-card {
        padding: 13px;
    }

    .form-row {
        grid-template-columns: 1fr;
    }

    .calendar-date {
        min-height: 34px;
    }
}
</style>
@endpush

@section('content')
<div class="leave-page">

    <div class="leave-heading">
        <div>
            <h2>Pengajuan Izin Guru</h2>
            <p>Ajukan izin dan pantau proses persetujuan dari Kepala TU hingga Kepala Sekolah.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="leave-stats">
        <div class="leave-stat">
            <span>Total Pengajuan</span>
            <strong>{{ $summary['total'] }}</strong>
        </div>
        <div class="leave-stat">
            <span>Menunggu Persetujuan</span>
            <strong>{{ $summary['pending'] }}</strong>
        </div>
        <div class="leave-stat">
            <span>Disetujui</span>
            <strong>{{ $summary['approved'] }}</strong>
        </div>
        <div class="leave-stat">
            <span>Ditolak</span>
            <strong>{{ $summary['rejected'] }}</strong>
        </div>
    </div>

    <div class="leave-layout">

        <div class="leave-card">
            <h3>Formulir Pengajuan Izin</h3>
            <p class="leave-description">Lengkapi data pengajuan dengan benar.</p>

            <form class="leave-form"
                  action="{{ route('guru.pengajuan-izin.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="leave_type">Jenis Izin</label>
                    <select name="leave_type" id="leave_type" class="form-control" required>
                        <option value="">Pilih jenis izin</option>
                        @foreach(['Sakit', 'Izin Pribadi', 'Dinas', 'Keperluan Keluarga', 'Lainnya'] as $type)
                            <option value="{{ $type }}" @selected(old('leave_type') === $type)>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date"
                               name="start_date"
                               id="start_date"
                               class="form-control"
                               min="{{ now('Asia/Makassar')->toDateString() }}"
                               value="{{ old('start_date') }}"
                               required>
                    </div>

                    <div class="form-group">
                        <label for="end_date">Tanggal Selesai</label>
                        <input type="date"
                               name="end_date"
                               id="end_date"
                               class="form-control"
                               min="{{ now('Asia/Makassar')->toDateString() }}"
                               value="{{ old('end_date') }}"
                               required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="reason">Alasan Pengajuan</label>
                    <textarea name="reason"
                              id="reason"
                              class="form-control"
                              placeholder="Tuliskan alasan pengajuan izin secara jelas..."
                              required>{{ old('reason') }}</textarea>
                </div>

                <div class="form-group">
                    <label for="attachment">Lampiran Surat Pendukung</label>
                    <input type="file"
                           name="attachment"
                           id="attachment"
                           class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small style="color:#71809f;font-size:10px;">
                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    </small>
                </div>

                <button type="submit" class="btn-primary">
                    Kirim Pengajuan Izin
                </button>
            </form>
        </div>

        <div class="leave-card">
            <h3>Kalender Hari dan Tanggal</h3>
            <p class="leave-description">Tanggal merah menandakan hari Minggu atau hari libur yang tercatat.</p>

            <div class="calendar-header">
                <strong id="calendarMonth"></strong>
                <div class="calendar-nav">
                    <button type="button" id="previousMonth">‹</button>
                    <button type="button" id="nextMonth">›</button>
                </div>
            </div>

            <div class="calendar-grid" id="calendarGrid"></div>

            <div class="calendar-legend">
                <div class="legend-item">
                    <span class="legend-color" style="background:#fff0f1;"></span>
                    Hari libur
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background:#6688d9;"></span>
                    Tanggal dipilih
                </div>
                <div class="legend-item">
                    <span class="legend-color" style="background:#f1f2f5;"></span>
                    Tanggal lewat
                </div>
            </div>

            <div class="holiday-info" id="holidayInfo">
                Pilih tanggal pada kalender untuk melihat informasinya.
            </div>
        </div>

    </div>

    <div class="leave-card">
        <h3>Riwayat Pengajuan Izin</h3>
        <p class="leave-description">Daftar pengajuan izin milik akunmu.</p>

        <div class="leave-table-wrap">
            <table class="leave-table">
                <thead>
                    <tr>
                        <th>JENIS IZIN</th>
                        <th>TANGGAL</th>
                        <th>ALASAN</th>
                        <th>STATUS</th>
                        <th>CATATAN</th>
                        <th>LAMPIRAN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $item)
                        <tr>
                            <td>{{ $item->leave_type }}</td>
                            <td>
                                {{ $item->start_date->format('d/m/Y') }}
                                sampai
                                {{ $item->end_date->format('d/m/Y') }}
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($item->reason, 55) }}</td>
                            <td>
                                @if($item->status === 'pending_tu')
                                    <span class="status-badge status-pending">Menunggu Kepala TU</span>
                                @elseif($item->status === 'pending_principal')
                                    <span class="status-badge status-principal">Menunggu Kepala Sekolah</span>
                                @elseif($item->status === 'approved')
                                    <span class="status-badge status-approved">Disetujui</span>
                                @else
                                    <span class="status-badge status-rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->principal_note ?: $item->tu_note ?: '-' }}
                            </td>
                            <td>
                                @if($item->attachment)
                                    <a class="btn-secondary"
                                       href="{{ route('guru.pengajuan-izin.attachment', $item->id) }}">
                                        Unduh
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada pengajuan izin.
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const grid = document.getElementById('calendarGrid');
    const monthLabel = document.getElementById('calendarMonth');
    const holidayInfo = document.getElementById('holidayInfo');
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');

    const holidays = @json(config('holidays', []));
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    let currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    let selectedDates = [];

    const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    function dateKey(year, month, day) {
        return year + '-' +
            String(month + 1).padStart(2, '0') + '-' +
            String(day).padStart(2, '0');
    }

    function renderCalendar() {
        grid.innerHTML = '';

        monthLabel.textContent = currentMonth.toLocaleDateString('id-ID', {
            month: 'long',
            year: 'numeric'
        });

        dayNames.forEach(day => {
            const el = document.createElement('div');
            el.className = 'calendar-day-name';
            el.textContent = day;
            grid.appendChild(el);
        });

        const year = currentMonth.getFullYear();
        const month = currentMonth.getMonth();
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            const empty = document.createElement('div');
            empty.className = 'calendar-date empty';
            grid.appendChild(empty);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const key = dateKey(year, month, day);
            const isSunday = date.getDay() === 0;
            const holidayName = holidays[key];
            const isPast = date < today;
            const isSelected = selectedDates.includes(key);

            const cell = document.createElement('button');
            cell.type = 'button';
            cell.className = 'calendar-date';
            cell.textContent = day;

            if (isSunday) cell.classList.add('sunday');
            if (holidayName) cell.classList.add('holiday');
            if (isPast) cell.classList.add('past');
            if (isSelected) cell.classList.add('selected');
            if (date.getTime() === today.getTime()) cell.classList.add('today');

            if (holidayName) {
                cell.title = holidayName;
            } else if (isSunday) {
                cell.title = 'Hari Minggu';
            }

            cell.addEventListener('click', function () {
                if (isPast) {
                    holidayInfo.textContent = 'Tanggal yang sudah lewat tidak dapat dipilih.';
                    return;
                }

                if (selectedDates.length >= 2) {
                    selectedDates = [];
                }

                selectedDates.push(key);
                selectedDates.sort();

                if (selectedDates.length === 1) {
                    startInput.value = selectedDates[0];
                    endInput.value = '';
                } else {
                    startInput.value = selectedDates[0];
                    endInput.value = selectedDates[1];
                }

                if (holidayName) {
                    holidayInfo.textContent = holidayName + '. Tanggal merah.';
                } else if (isSunday) {
                    holidayInfo.textContent = 'Hari Minggu.';
                } else {
                    holidayInfo.textContent = 'Tanggal ' + date.toLocaleDateString('id-ID') + ' dipilih.';
                }

                renderCalendar();
            });

            grid.appendChild(cell);
        }
    }

    document.getElementById('previousMonth').addEventListener('click', function () {
        currentMonth.setMonth(currentMonth.getMonth() - 1);
        renderCalendar();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        currentMonth.setMonth(currentMonth.getMonth() + 1);
        renderCalendar();
    });

    startInput.addEventListener('change', function () {
        endInput.min = startInput.value;
        selectedDates = [startInput.value];

        if (endInput.value && endInput.value >= startInput.value) {
            selectedDates.push(endInput.value);
        }

        renderCalendar();
    });

    endInput.addEventListener('change', function () {
        if (startInput.value && endInput.value < startInput.value) {
            endInput.value = '';
            return;
        }

        selectedDates = [startInput.value, endInput.value].filter(Boolean);
        renderCalendar();
    });

    renderCalendar();
});
</script>
@endpush