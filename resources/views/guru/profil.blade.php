@extends('layouts.guru')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@push('styles')
<style>
    .account-page {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: #263653;
    }

    .account-heading h2 {
        margin-bottom: 7px;
        color: #1E2C48;
        font-size: 23px;
        font-weight: 800;
    }

    .account-heading p {
        color: #8190AC;
        font-size: 12px;
        line-height: 1.6;
    }

    .profile-banner {
        width: 100%;
        min-height: 175px;
        display: flex;
        align-items: center;
        gap: 23px;
        padding: 30px;
        border-radius: 17px;
        color: white;
        background: linear-gradient(110deg, #6688E5, #AAA5EF);
    }

    .profile-avatar {
        width: 95px;
        height: 95px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border: 4px solid rgba(255,255,255,.5);
        border-radius: 50%;
        color: #5578CE;
        background: white;
        font-size: 30px;
        font-weight: 800;
    }

    .profile-identity {
        min-width: 0;
    }

    .profile-identity h3 {
        margin-bottom: 7px;
        color: white;
        font-size: 22px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .profile-identity p {
        margin-bottom: 13px;
        color: rgba(255,255,255,.92);
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .role-label {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        border: 1px solid rgba(255,255,255,.25);
        border-radius: 20px;
        color: white;
        background: rgba(255,255,255,.2);
        font-size: 10px;
        font-weight: 700;
    }

    .account-panel {
        width: 100%;
        padding: 25px;
        border: 1px solid #E5EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 5px 18px rgba(55,79,139,.04);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 25px;
    }

    .panel-icon {
        width: 46px;
        height: 46px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 12px;
        color: #5278D5;
        background: #EDF2FF;
        font-size: 19px;
    }

    .panel-heading h3 {
        margin-bottom: 5px;
        color: #263653;
        font-size: 15px;
        font-weight: 800;
    }

    .panel-heading p {
        color: #8793A8;
        font-size: 11px;
        line-height: 1.5;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 24px;
    }

    .profile-field {
        min-width: 0;
    }

    .profile-field label {
        display: block;
        margin-bottom: 9px;
        color: #8190AC;
        font-size: 11px;
        font-weight: 600;
    }

    .profile-value {
        min-height: 52px;
        display: flex;
        align-items: center;
        padding: 13px 16px;
        border: 1px solid #E5EAF3;
        border-radius: 11px;
        color: #263653;
        background: #F7F9FE;
        font-size: 12px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .account-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #25845F;
        font-weight: 700;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #35B783;
    }

    @media(max-width: 900px) {
        .account-page {
            gap: 17px;
        }

        .account-panel {
            padding: 21px;
        }
    }

    @media(max-width: 650px) {
        .profile-grid {
            grid-template-columns: minmax(0, 1fr);
            gap: 17px;
        }

        .profile-banner {
            align-items: flex-start;
            gap: 16px;
            padding: 21px;
        }

        .profile-avatar {
            width: 68px;
            height: 68px;
            font-size: 22px;
        }

        .profile-identity h3 {
            font-size: 17px;
        }

        .account-heading h2 {
            font-size: 20px;
        }

        .account-panel {
            padding: 18px;
        }

        .panel-heading {
            margin-bottom: 20px;
        }
    }

    @media(max-width: 380px) {
        .profile-banner {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

@php
    $username = $user->username ?? explode('@', $user->email)[0];
    $role = $user->role ?? 'Guru';
@endphp

<div class="account-page">

    <div class="account-heading">
        <h2>Profil Saya</h2>
        <p>Informasi identitas dan akun pengguna sistem presensi.</p>
    </div>

    <section class="profile-banner">

        <div class="profile-avatar">
            {{ strtoupper(substr($user->name ?? 'A', 0, 2)) }}
        </div>

        <div class="profile-identity">
            <h3>{{ $user->name }}</h3>

            <p>{{ $user->email }}</p>

            <span class="role-label">
                {{ $role }}
            </span>
        </div>

    </section>

    <section class="account-panel">

        <div class="panel-heading">
            <div class="panel-icon">♙</div>

            <div>
                <h3>Informasi Pribadi</h3>
                <p>Informasi identitas pengguna yang terdaftar dalam sistem.</p>
            </div>
        </div>

        <div class="profile-grid">

            <div class="profile-field">
                <label>Nama Lengkap</label>
                <div class="profile-value">
                    {{ $user->name }}
                </div>
            </div>

            <div class="profile-field">
                <label>Username</label>
                <div class="profile-value">
                    {{ $username }}
                </div>
            </div>

            <div class="profile-field">
                <label>Alamat Email</label>
                <div class="profile-value">
                    {{ $user->email }}
                </div>
            </div>

            <div class="profile-field">
                <label>Jabatan / Role</label>
                <div class="profile-value">
                    {{ $role }}
                </div>
            </div>

            <div class="profile-field">
                <label>ID Pengguna</label>
                <div class="profile-value">
                    {{ $user->id }}
                </div>
            </div>

            <div class="profile-field">
                <label>Status Akun</label>
                <div class="profile-value">
                    <span class="account-status">
                        <span class="status-dot"></span>
                        Aktif
                    </span>
                </div>
            </div>

        </div>

    </section>

    <section class="account-panel">

        <div class="panel-heading">
            <div class="panel-icon">▤</div>

            <div>
                <h3>Informasi Akun</h3>
                <p>Informasi tanggal pembuatan dan pembaruan akun.</p>
            </div>
        </div>

        <div class="profile-grid">

            <div class="profile-field">
                <label>Tanggal Bergabung</label>

                <div class="profile-value">
                    {{ $user->created_at
                        ? $user->created_at->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </div>
            </div>

            <div class="profile-field">
                <label>Terakhir Diperbarui</label>

                <div class="profile-value">
                    {{ $user->updated_at
                        ? $user->updated_at->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </div>
            </div>

        </div>

    </section>

</div>

@endsection