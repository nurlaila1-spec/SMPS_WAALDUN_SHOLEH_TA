
@extends('layouts.kepala-sekolah')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
    .profile-page {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .profile-heading h2 {
        color: #1E2C48;
        font-size: 24px;
        font-weight: 800;
    }

    .profile-heading p {
        margin-top: 7px;
        color: #8190AC;
        font-size: 13px;
    }

    /* KARTU IDENTITAS UTAMA */
    .profile-hero {
        width: 100%;
        min-height: 210px;
        display: flex;
        align-items: center;
        gap: 27px;
        padding: 35px;
        border-radius: 17px;
        color: white;
        background: linear-gradient(115deg, #6385E5, #A9A0EE);
        box-shadow: 0 5px 16px rgba(72,103,183,.09);
    }

    .profile-avatar {
        width: 114px;
        height: 114px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border: 5px solid rgba(255,255,255,.95);
        border-radius: 50%;
        color: #5578CE;
        background: white;
        font-size: 29px;
        font-weight: 800;
    }

    .profile-hero-info {
        min-width: 0;
    }

    .profile-hero-info h3 {
        color: white;
        font-size: 25px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .profile-hero-info p {
        margin-top: 7px;
        color: rgba(255,255,255,.94);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        margin-top: 13px;
        padding: 8px 16px;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 25px;
        color: white;
        background: rgba(255,255,255,.17);
        font-size: 11px;
        font-weight: 700;
    }

    /* KARTU INFORMASI */
    .profile-information-card {
        width: 100%;
        padding: 27px 30px;
        border: 1px solid #E5EAF3;
        border-radius: 17px;
        background: #FFFFFF;
        box-shadow: 0 4px 15px rgba(50,75,120,.035);
    }

    .profile-card-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 27px;
    }

    .profile-card-icon {
        width: 55px;
        height: 55px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 14px;
        color: #5578CE;
        background: #EDF2FF;
        font-size: 22px;
    }

    .profile-card-header h3 {
        color: #263653;
        font-size: 17px;
        font-weight: 800;
    }

    .profile-card-header p {
        margin-top: 5px;
        color: #8793A8;
        font-size: 12px;
        line-height: 1.6;
    }

    .profile-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px 25px;
    }

    .profile-field {
        min-width: 0;
    }

    .profile-field label {
        display: block;
        margin-bottom: 10px;
        color: #71809F;
        font-size: 12px;
        font-weight: 600;
    }

    .profile-value {
        min-height: 53px;
        display: flex;
        align-items: center;
        padding: 12px 17px;
        border: 1px solid #DFE6F3;
        border-radius: 11px;
        color: #263653;
        background: #F8FAFE;
        font-size: 13px;
        font-weight: 500;
        overflow-wrap: anywhere;
    }

    .profile-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-top: 25px;
        padding: 16px 18px;
        border: 1px solid #DCE7FC;
        border-radius: 11px;
        color: #63779F;
        background: #EDF3FF;
        font-size: 11px;
        line-height: 1.7;
    }

    .profile-note-icon {
        flex-shrink: 0;
        color: #5578CE;
        font-size: 16px;
    }

    .profile-action {
        display: flex;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .profile-action a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 43px;
        padding: 0 19px;
        border-radius: 9px;
        color: white;
        background: #5578CE;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: background .2s;
    }

    .profile-action a:hover {
        background: #4267BE;
    }

    @media(max-width: 768px) {
        .profile-hero {
            min-height: 175px;
            gap: 18px;
            padding: 24px;
        }

        .profile-avatar {
            width: 90px;
            height: 90px;
            font-size: 24px;
        }

        .profile-hero-info h3 {
            font-size: 20px;
        }

        .profile-information-card {
            padding: 22px;
        }

        .profile-grid {
            gap: 17px;
        }
    }

    @media(max-width: 560px) {
        .profile-heading h2 {
            font-size: 21px;
        }

        .profile-hero {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            padding: 22px;
        }

        .profile-avatar {
            width: 82px;
            height: 82px;
            font-size: 22px;
        }

        .profile-hero-info h3 {
            font-size: 19px;
        }

        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-information-card {
            padding: 18px;
        }

        .profile-card-header {
            gap: 12px;
        }

        .profile-card-header h3 {
            font-size: 15px;
        }

        .profile-action a {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="profile-page">

    {{-- JUDUL HALAMAN --}}
    <div class="profile-heading">
        <h2>Profil Saya</h2>
        <p>Informasi identitas dan akun Kepala Sekolah.</p>
    </div>

    {{-- IDENTITAS KEPALA SEKOLAH --}}
    <section class="profile-hero">

        <div class="profile-avatar">
            {{ $profile['initials'] ?: 'KS' }}
        </div>

        <div class="profile-hero-info">

            <h3>{{ $profile['name'] }}</h3>

            <p>{{ $profile['email'] ?: '-' }}</p>

            <span class="profile-role">
                Kepala Sekolah
            </span>

        </div>

    </section>

    {{-- INFORMASI IDENTITAS --}}
    <section class="profile-information-card">

        <div class="profile-card-header">

            <div class="profile-card-icon">
                ♙
            </div>

            <div>
                <h3>Informasi Pribadi</h3>
                <p>
                    Informasi identitas pengguna yang terdaftar dalam sistem.
                </p>
            </div>

        </div>

        <div class="profile-grid">

            <div class="profile-field">
                <label>Nama Lengkap</label>
                <div class="profile-value">
                    {{ $profile['name'] ?: '-' }}
                </div>
            </div>

            <div class="profile-field">
                <label>Username</label>
                <div class="profile-value">
                    {{ $profile['username'] ?: '-' }}
                </div>
            </div>

            <div class="profile-field">
                <label>Alamat Email</label>
                <div class="profile-value">
                    {{ $profile['email'] ?: '-' }}
                </div>
            </div>

            <div class="profile-field">
                <label>Jabatan / Role</label>
                <div class="profile-value">
                    {{ $profile['role'] ?: 'Kepala Sekolah' }}
                </div>
            </div>

            <div class="profile-field">
                <label>Tanggal Akun Dibuat</label>
                <div class="profile-value">
                    {{ $profile['created_at'] ?: '-' }}
                </div>
            </div>

        </div>

        <div class="profile-note">
            <span class="profile-note-icon">ⓘ</span>

            <span>
                Informasi profil ini diambil dari data akun yang
                tersimpan pada sistem. Perubahan password dapat
                dilakukan melalui menu Pengaturan Akun.
            </span>
        </div>

        <div class="profile-action">
            <a href="{{ route('kepala-sekolah.pengaturan-akun') }}">
                <span>⚙</span>
                <span>Pengaturan Akun</span>
            </a>
        </div>

    </section>

</div>

@endsection