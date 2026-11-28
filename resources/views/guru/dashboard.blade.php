@extends('layouts.guru')

@section('title', 'Dashboard Guru')
@section('page-heading', 'Dashboard Guru')

@push('styles')
<style>
    .guru-dashboard {
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: #263653;
    }

    .welcome-card {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        padding: 28px;
        border-radius: 20px;
        color: white;
        background: linear-gradient(115deg, #6688E5, #A9A5F0);
    }

    .welcome-card h2 {
        color: white;
        font-size: 23px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .welcome-card p {
        color: rgba(255,255,255,.9);
        font-size: 13px;
    }

    .welcome-date {
        padding: 14px 18px;
        min-width: 190px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 13px;
        background: rgba(255,255,255,.13);
        font-size: 12px;
    }

    .welcome-date strong {
        display: block;
        margin-top: 6px;
        color: white;
        font-size: 13px;
    }

    .section-title {
        margin-bottom: 13px;
    }

    .section-title h3 {
        font-size: 16px;
        font-weight: 750;
        color: #263653;
    }

    .section-title p {
        margin-top: 4px;
        font-size: 11px;
        color: #8491AA;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 13px;
    }

    .summary-card {
        padding: 19px;
        min-height: 135px;
        border: 1px solid #E7EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 5px 18px rgba(55,79,139,.05);
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        margin-bottom: 12px;
        border-radius: 12px;
        font-size: 20px;
    }

    .summary-card h3 {
        color: #263653;
        font-size: 24px;
        font-weight: 800;
    }

    .summary-card p {
        margin-top: 4px;
        color: #8491AA;
        font-size: 11px;
    }

    .blue .summary-icon {
        color: #4778D5;
        background: #E4ECFF;
    }

    .green .summary-icon {
        color: #28A477;
        background: #DDF5E9;
    }

    .orange .summary-icon {
        color: #D9942E;
        background: #FFF0D9;
    }

    .purple .summary-icon {
        color: #8868D8;
        background: #EEE8FF;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .panel {
        min-width: 0;
        padding: 21px;
        border: 1px solid #E7EAF3;
        border-radius: 17px;
        background: white;
        box-shadow: 0 5px 18px rgba(55,79,139,.05);
    }

    .panel-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 17px;
        color: #263653;
        font-size: 15px;
        font-weight: 750;
    }

    .panel-icon {
        width: 35px;
        height: 35px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        color: #4778D5;
        background: #E9EFFF;
        font-size: 17px;
    }

    .attendance-status {
        padding: 18px;
        border: 1px solid #DFE8FA;
        border-radius: 13px;
        background: #F5F8FF;
    }

    .status-label {
        color: #8491AA;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .status-value {
        display: inline-flex;
        padding: 7px 13px;
        border-radius: 20px;
        color: #A87324;
        background: #FFF0DD;
        font-size: 12px;
        font-weight: 750;
    }

    .attendance-times {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 18px;
    }

    .time-box {
        padding: 14px;
        border-radius: 11px;
        background: white;
        border: 1px solid #E8EDF6;
    }

    .time-box span {
        display: block;
        color: #8491AA;
        font-size: 10px;
        margin-bottom: 6px;
    }

    .time-box strong {
        color: #263653;
        font-size: 19px;
    }

    .schedule-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #EDF0F6;
    }

    .schedule-item:last-child {
        border-bottom: none;
    }

    .schedule-item strong {
        display: block;
        color: #334361;
        font-size: 12px;
    }

    .schedule-item span {
        display: block;
        margin-top: 4px;
        color: #8491AA;
        font-size: 10px;
    }

    .schedule-time {
        color: #4778D5;
        font-size: 12px;
        font-weight: 750;
        white-space: nowrap;
    }

    .chart-container {
        display: flex;
        align-items: flex-end;
        gap: 9px;
        min-height: 190px;
        padding: 15px 5px 5px;
        overflow-x: auto;
    }

    .chart-column {
        flex: 1;
        min-width: 25px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        gap: 7px;
        height: 160px;
    }

    .chart-bar {
        width: 100%;
        max-width: 30px;
        min-height: 3px;
        border-radius: 7px 7px 2px 2px;
        background: linear-gradient(180deg, #7898E8, #A9B9F2);
    }

    .chart-number {
        color: #536482;
        font-size: 9px;
        font-weight: 700;
    }

    .chart-date {
        color: #8491AA;
        font-size: 9px;
        white-space: nowrap;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #E9EDF5;
        border-radius: 10px;
    }

    table {
        width: 100%;
        min-width: 520px;
        border-collapse: collapse;
    }

    th {
        padding: 12px;
        color: #64738F;
        background: #F4F7FC;
        font-size: 10px;
        text-align: left;
        white-space: nowrap;
    }

    td {
        padding: 12px;
        border-top: 1px solid #EDF0F6;
        color: #455570;
        font-size: 11px;
    }

    .badge {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 750;
        white-space: nowrap;
    }

    .badge-green {
        color: #28765D;
        background: #DDF3E8;
    }

    .badge-yellow {
        color: #A87324;
        background: #FFF0DD;
    }

    .badge-red {
        color: #BD5360;
        background: #FCE7EA;
    }

    .empty-state {
        padding: 25px 10px;
        color: #8995A9;
        font-size: 11px;
        text-align: center;
    }

    @media(max-width: 1000px) {
        .summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .welcome-card {
            align-items: flex-start;
            flex-direction: column;
            padding: 21px;
        }

        .welcome-card h2 {
            font-size: 19px;
        }

        .welcome-date {
            width: 100%;
        }

        .summary-grid {
            gap: 9px;
        }

        .summary-card {
            padding: 13px;
            min-height: 120px;
        }

        .summary-card h3 {
            font-size: 21px;
        }

        .panel {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="guru-dashboard">

    <div class="welcome-card">
        <div>
            <h2>Selamat Datang, {{ $teacher['name'] ?? 'Guru' }}!</h2>
            <p>Selamat bekerja. Pantau presensi dan jadwal kerja kamu melalui dashboard ini.</p>
        </div>

        <div class="welcome-date">
            📅 Hari Ini
            <strong>
                {{ $today->locale('id')->translatedFormat('l, d F Y') }}
            </strong>
        </div>
    </div>

    <div>
        <div class="section-title">
            <h3>Ringkasan Kehadiran</h3>
            <p>Informasi rekapitulasi presensi kamu</p>
        </div>

        <div class="summary-grid">
            <div class="summary-card blue">
                <div class="summary-icon">▤</div>
                <h3>{{ $attendanceSummary['total'] ?? 0 }}</h3>
                <p>Total Hari Kerja</p>
            </div>

            <div class="summary-card green">
                <div class="summary-icon">✓</div>
                <h3>{{ $attendanceSummary['on_time'] ?? 0 }}</h3>
                <p>Hadir Tepat Waktu</p>
            </div>

            <div class="summary-card orange">
                <div class="summary-icon">◷</div>
                <h3>{{ $attendanceSummary['late'] ?? 0 }}</h3>
                <p>Terlambat</p>
            </div>

            <div class="summary-card purple">
                <div class="summary-icon">▧</div>
                <h3>{{ $attendanceSummary['leave'] ?? 0 }}</h3>
                <p>Pengajuan Izin</p>
            </div>
        </div>
    </div>

    <div class="content-grid">

        <div class="panel">
            <h3 class="panel-title">
                <span class="panel-icon">◷</span>
                Presensi Hari Ini
            </h3>

            <div class="attendance-status">
                <div class="status-label">Status Kehadiran</div>

                @php
                    $status = $todayAttendance['status'] ?? 'Belum Presensi';
                @endphp

                <span class="status-value">
                    {{ $status }}
                </span>

                <div class="attendance-times">
                    <div class="time-box">
                        <span>Jam Masuk</span>
                        <strong>{{ $todayAttendance['check_in'] ?? '-' }}</strong>
                    </div>

                    <div class="time-box">
                        <span>Jam Pulang</span>
                        <strong>{{ $todayAttendance['check_out'] ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <h3 class="panel-title">
                <span class="panel-icon">▦</span>
                Jadwal Kerja
            </h3>

            @forelse($schedules as $schedule)
                <div class="schedule-item">
                    <div>
                        <strong>{{ $schedule['name'] }}</strong>
                        <span>{{ $schedule['description'] }}</span>
                    </div>

                    <div class="schedule-time">
                        {{ $schedule['time'] }}
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    Belum ada jadwal kerja.
                </div>
            @endforelse
        </div>

    </div>

    <div class="panel">
        <h3 class="panel-title">
            <span class="panel-icon">▥</span>
            Grafik Kehadiran 30 Hari
        </h3>

        <div class="chart-container">
            @php
                $maxAttendance = max(
                    collect($dailyAttendance)->max('total') ?? 0,
                    1
                );
            @endphp

            @forelse($dailyAttendance as $day)
                <div class="chart-column">
                    <span class="chart-number">{{ $day['total'] }}</span>

                    <div class="chart-bar"
                         style="height: {{ max(($day['total'] / $maxAttendance) * 125, 3) }}px;">
                    </div>

                    <span class="chart-date">{{ $day['date'] }}</span>
                </div>
            @empty
                <div class="empty-state">
                    Belum ada data kehadiran.
                </div>
            @endforelse
        </div>

        <p style="margin-top:10px;color:#8491AA;font-size:10px;">
            Periode {{ $startDate->format('d/m/Y') }} sampai {{ $endDate->format('d/m/Y') }}
        </p>
    </div>

    <div class="panel">
        <h3 class="panel-title">
            <span class="panel-icon">▤</span>
            Riwayat Presensi Terbaru
        </h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($recentAttendances as $attendance)
                        <tr>
                            <td>{{ $attendance['date'] }}</td>
                            <td>{{ $attendance['check_in'] ?? '-' }}</td>
                            <td>{{ $attendance['check_out'] ?? '-' }}</td>
                            <td>
                                @if($attendance['status'] === 'Hadir')
                                    <span class="badge badge-green">Hadir</span>
                                @elseif($attendance['status'] === 'Terlambat')
                                    <span class="badge badge-yellow">Terlambat</span>
                                @else
                                    <span class="badge badge-red">
                                        {{ $attendance['status'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                Belum ada riwayat presensi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection