@extends('layouts.guru')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')

@section('content')

<style>
    .settings-page {
        color: #263b63;
        padding-bottom: 25px;
    }

    .settings-heading {
        margin-bottom: 22px;
    }

    .settings-heading h2 {
        font-size: 21px;
        font-weight: 700;
        color: #19345f;
        margin-bottom: 5px;
    }

    .settings-heading p {
        font-size: 12px;
        color: #8493af;
    }

    .settings-profile {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 24px;
        margin-bottom: 20px;
        border-radius: 16px;
        background: linear-gradient(120deg, #6688D9, #8CA7EC);
        color: white;
    }

    .settings-avatar {
        width: 70px;
        height: 70px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: white;
        color: #496FC7;
        font-size: 21px;
        font-weight: 800;
        border: 4px solid rgba(255,255,255,.3);
    }

    .settings-profile h3 {
        font-size: 18px;
        margin-bottom: 4px;
    }

    .settings-profile p {
        font-size: 12px;
        opacity: .9;
    }

    .settings-role {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 12px;
        border-radius: 20px;
        background: rgba(255,255,255,.2);
        font-size: 11px;
        font-weight: 600;
    }

    .settings-card {
        background: white;
        border: 1px solid #e5eaf5;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 5px 20px rgba(45,75,130,.04);
    }

    .settings-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .settings-icon {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        background: #e9efff;
        color: #587fe0;
        font-size: 18px;
    }

    .settings-card-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #263b63;
    }

    .settings-card-header p {
        margin-top: 3px;
        font-size: 11px;
        color: #8493af;
    }

    .account-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .account-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 11px;
        font-weight: 600;
        color: #8493af;
    }

    .account-value {
        min-height: 43px;
        display: flex;
        align-items: center;
        padding: 11px 13px;
        border: 1px solid #e8edf7;
        border-radius: 9px;
        background: #f7f9ff;
        color: #354d77;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .account-status {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        background: #d9f3eb;
        color: #16866d;
        font-size: 11px;
        font-weight: 600;
    }

    .password-form {
        display: flex;
        flex-direction: column;
        gap: 17px;
    }

    .password-field label {
        display: block;
        margin-bottom: 7px;
        color: #7183a5;
        font-size: 12px;
        font-weight: 600;
    }

    .password-input-wrapper {
        position: relative;
    }

    .password-input-wrapper input {
        width: 100%;
        height: 45px;
        padding: 0 48px 0 13px;
        border: 1px solid #dfe6f3;
        border-radius: 9px;
        outline: none;
        background: #fbfcff;
        color: #354d77;
        font-size: 13px;
        transition: border .2s;
    }

    .password-input-wrapper input:focus {
        border-color: #7898e8;
        box-shadow: 0 0 0 3px rgba(120,152,232,.12);
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #8493af;
        font-size: 17px;
        cursor: pointer;
    }

    .field-error {
        display: block;
        margin-top: 6px;
        color: #c84e61;
        font-size: 11px;
    }

    .password-hint {
        padding: 13px 15px;
        border-radius: 9px;
        background: #f0f4ff;
        color: #61769e;
        font-size: 11px;
        line-height: 1.8;
    }

    .settings-submit {
        min-height: 43px;
        padding: 11px 18px;
        border: none;
        border-radius: 9px;
        background: #587fe0;
        color: white;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s;
    }

    .settings-submit:hover {
        background: #4169cf;
    }

    .settings-alert {
        padding: 13px 16px;
        margin-bottom: 18px;
        border-radius: 10px;
        font-size: 12px;
    }

    .settings-alert.success {
        background: #d9f3eb;
        color: #16866d;
    }

    .settings-alert.error {
        background: #ffe5e9;
        color: #c84e61;
    }

    .settings-note {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 15px;
        border-radius: 10px;
        background: #edf2ff;
        color: #49628e;
        font-size: 11px;
        line-height: 1.7;
    }

    .settings-note-icon {
        width: 27px;
        height: 27px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #d7e3ff;
        color: #496fc7;
        font-weight: 700;
    }

    @media (max-width: 600px) {
        .account-grid {
            grid-template-columns: 1fr;
        }

        .settings-profile {
            padding: 18px;
        }

        .settings-avatar {
            width: 58px;
            height: 58px;
            font-size: 18px;
        }

        .settings-profile h3 {
            font-size: 15px;
        }

        .settings-card {
            padding: 17px;
        }
    }
</style>

@php
    $name = $user->name ?? 'Nama belum tersedia';

    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');
@endphp

<div class="settings-page">

    <div class="settings-heading">
        <h2>Pengaturan Akun</h2>
        <p>Kelola informasi akun dan keamanan kata sandi milikmu.</p>
    </div>

    @if(session('success'))
        <div class="settings-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="settings-alert error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="settings-alert error">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul style="padding-left:18px; margin-top:6px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="settings-profile">

        <div class="settings-avatar">
            {{ $initials ?: 'US' }}
        </div>

        <div>
            <h3>{{ $name }}</h3>
            <p>{{ $user->email ?? '-' }}</p>

            <span class="settings-role">
                {{ $user->role ?? 'Guru' }}
            </span>
        </div>

    </div>

    <div class="settings-card">

        <div class="settings-card-header">
            <div class="settings-icon">♙</div>

            <div>
                <h3>Informasi Akun</h3>
                <p>Informasi akun yang sedang digunakan.</p>
            </div>
        </div>

        <div class="account-grid">

            <div class="account-field">
                <label>Nama Lengkap</label>
                <div class="account-value">
                    {{ $user->name ?? '-' }}
                </div>
            </div>

            <div class="account-field">
                <label>Username</label>
                <div class="account-value">
                    {{ $user->username ?? '-' }}
                </div>
            </div>

            <div class="account-field">
                <label>Email</label>
                <div class="account-value">
                    {{ $user->email ?? '-' }}
                </div>
            </div>

            <div class="account-field">
                <label>Hak Akses</label>
                <div class="account-value">
                    {{ $user->role ?? '-' }}
                </div>
            </div>

            <div class="account-field">
                <label>Status Akun</label>
                <div class="account-value">
                    <span class="account-status">Aktif</span>
                </div>
            </div>

            <div class="account-field">
                <label>Tanggal Pembuatan Akun</label>
                <div class="account-value">
                    {{ $user->created_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                </div>
            </div>

        </div>

    </div>

    <div class="settings-card">

        <div class="settings-card-header">
            <div class="settings-icon">♧</div>

            <div>
                <h3>Keamanan Akun</h3>
                <p>Perbarui kata sandi untuk menjaga keamanan akun.</p>
            </div>
        </div>

        <form
            action="{{ route('guru.pengaturan-akun.password') }}"
            method="POST"
            class="password-form"
        >
            @csrf
            @method('PUT')

            <div class="password-field">
                <label for="current_password">Kata Sandi Lama</label>

                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan kata sandi lama"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="current_password"
                        aria-label="Tampilkan kata sandi"
                    >
                        ◉
                    </button>
                </div>

                @error('current_password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="password-field">
                <label for="password">Kata Sandi Baru</label>

                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                        aria-label="Tampilkan kata sandi"
                    >
                        ◉
                    </button>
                </div>

                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="password-field">
                <label for="password_confirmation">Konfirmasi Kata Sandi Baru</label>

                <div class="password-input-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi kata sandi baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password_confirmation"
                        aria-label="Tampilkan kata sandi"
                    >
                        ◉
                    </button>
                </div>
            </div>

            <div class="password-hint">
                Ketentuan kata sandi:
                <br>
                • Minimal 8 karakter.
                <br>
                • Mengandung huruf.
                <br>
                • Mengandung angka.
                <br>
                • Berbeda dari kata sandi lama.
            </div>

            <div>
                <button type="submit" class="settings-submit">
                    Simpan Kata Sandi Baru
                </button>
            </div>

        </form>

    </div>

    <div class="settings-note">
        <div class="settings-note-icon">i</div>

        <div>
            <strong>Keamanan Akun</strong>
            <p>
                Jangan membagikan kata sandi kepada orang lain.
                Gunakan kata sandi yang berbeda dari akun pribadi lainnya.
                Setelah perubahan berhasil, gunakan kata sandi baru saat login berikutnya.
            </p>
        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.toggle-password').forEach(function (button) {

        button.addEventListener('click', function () {

            const input = document.getElementById(
                button.getAttribute('data-target')
            );

            if (!input) {
                return;
            }

            if (input.type === 'password') {
                input.type = 'text';
                button.textContent = '◎';
                button.setAttribute('aria-label', 'Sembunyikan kata sandi');
            } else {
                input.type = 'password';
                button.textContent = '◉';
                button.setAttribute('aria-label', 'Tampilkan kata sandi');
            }

        });

    });

});
</script>

@endsection