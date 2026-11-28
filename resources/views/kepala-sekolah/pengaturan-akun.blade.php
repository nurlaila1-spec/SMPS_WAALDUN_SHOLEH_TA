
@extends('layouts.kepala-sekolah')

@section('title', 'Pengaturan Akun')
@section('page-title', 'Pengaturan Akun')

@push('styles')
<style>
    .settings-page {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .settings-heading h2 {
        color: #1E2C48;
        font-size: 24px;
        font-weight: 800;
    }

    .settings-heading p {
        margin-top: 7px;
        color: #8190AC;
        font-size: 13px;
    }

    .settings-card {
        width: 100%;
        padding: 25px 28px;
        border: 1px solid #E5EAF3;
        border-radius: 17px;
        background: #FFFFFF;
        box-shadow: 0 4px 15px rgba(50,75,120,.035);
    }

    .settings-card-header {
        display: flex;
        align-items: center;
        gap: 17px;
    }

    .settings-icon {
        width: 60px;
        height: 60px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 15px;
        color: #5578CE;
        background: #EDF2FF;
        font-size: 25px;
    }

    .settings-card-header h3 {
        color: #263653;
        font-size: 17px;
        font-weight: 800;
    }

    .settings-card-header p {
        margin-top: 6px;
        color: #8793A8;
        font-size: 12px;
        line-height: 1.6;
    }

    .account-security-card {
        min-height: 110px;
        display: flex;
        align-items: center;
    }

    .password-card {
        padding-top: 27px;
    }

    .password-section-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .password-section-header h3 {
        color: #263653;
        font-size: 16px;
        font-weight: 800;
    }

    .password-section-header p {
        margin-top: 5px;
        color: #8793A8;
        font-size: 12px;
    }

    .password-form {
        width: 100%;
    }

    .form-group {
        width: 100%;
        margin-bottom: 21px;
    }

    .form-group label {
        display: block;
        margin-bottom: 10px;
        color: #52617D;
        font-size: 12px;
        font-weight: 700;
    }

    .password-input-wrapper {
        position: relative;
        width: 100%;
    }

    .password-input {
        width: 100%;
        height: 53px;
        padding: 12px 55px 12px 16px;
        border: 1px solid #DFE6F3;
        border-radius: 11px;
        outline: none;
        color: #40516F;
        background: #FAFBFE;
        font-family: inherit;
        font-size: 13px;
        transition: border-color .2s, box-shadow .2s;
    }

    .password-input:focus {
        border-color: #5578CE;
        background: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(85,120,206,.09);
    }

    .password-input::placeholder {
        color: #8995A9;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 15px;
        transform: translateY(-50%);
        width: 27px;
        height: 27px;
        display: grid;
        place-items: center;
        border: none;
        color: #7890B7;
        background: transparent;
        cursor: pointer;
    }

    .toggle-password svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .password-help {
        margin-top: 8px;
        color: #8793A8;
        font-size: 11px;
    }

    .field-error {
        display: block;
        margin-top: 7px;
        color: #D94F61;
        font-size: 11px;
    }

    .alert-success {
        padding: 14px 16px;
        margin-bottom: 20px;
        border: 1px solid #BDE8D2;
        border-radius: 10px;
        color: #237B55;
        background: #EAF8F0;
        font-size: 12px;
    }

    .alert-error {
        padding: 14px 16px;
        margin-bottom: 20px;
        border: 1px solid #F3C6CD;
        border-radius: 10px;
        color: #B33D4D;
        background: #FFF0F2;
        font-size: 12px;
        line-height: 1.7;
    }

    .form-footer {
        display: flex;
        justify-content: flex-end;
        padding-top: 21px;
        margin-top: 8px;
        border-top: 1px solid #E9EDF5;
    }

    .btn-save {
        min-width: 185px;
        min-height: 45px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 0 22px;
        border: none;
        border-radius: 10px;
        color: white;
        background: #5578CE;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-save:hover {
        background: #4267BE;
    }

    @media(max-width: 768px) {
        .settings-card {
            padding: 20px;
        }

        .settings-icon {
            width: 52px;
            height: 52px;
        }

        .form-footer {
            justify-content: stretch;
        }

        .btn-save {
            width: 100%;
        }
    }

    @media(max-width: 480px) {
        .settings-heading h2 {
            font-size: 21px;
        }

        .settings-card {
            padding: 17px;
        }

        .settings-card-header {
            align-items: flex-start;
            gap: 12px;
        }

        .settings-card-header h3 {
            font-size: 15px;
        }

        .settings-card-header p {
            font-size: 11px;
        }

        .password-section-header {
            gap: 12px;
        }
    }
</style>
@endpush

@section('content')

<div class="settings-page">

    {{-- JUDUL HALAMAN --}}
    <div class="settings-heading">
        <h2>Pengaturan Akun</h2>
        <p>Kelola keamanan dan informasi akun Kepala Sekolah.</p>
    </div>

    {{-- INFORMASI KEAMANAN AKUN --}}
    <section class="settings-card account-security-card">

        <div class="settings-card-header">

            <div class="settings-icon">
                <svg width="25" height="25" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"></circle>
                    <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.7 2.94-.08-.02a1.7 1.7 0 0 0-1.76.48l-.06.06h-3.4l-.06-.06a1.7 1.7 0 0 0-1.76-.48l-.08.02-1.7-2.94.06-.06A1.7 1.7 0 0 0 9.6 15l-.02-.08v-3.4l.02-.08a1.7 1.7 0 0 0-.34-1.88l-.06-.06 1.7-2.94.08.02a1.7 1.7 0 0 0 1.76-.48l.06-.06h3.4l.06.06a1.7 1.7 0 0 0 1.76.48l.08-.02 1.7 2.94-.06.06a1.7 1.7 0 0 0-.34 1.88l.02.08v3.4z"></path>
                </svg>
            </div>

            <div>
                <h3>Pengaturan Keamanan Akun</h3>
                <p>
                    Gunakan password yang kuat dan jangan membagikan
                    informasi login kepada orang lain.
                </p>
            </div>

        </div>

    </section>

    {{-- FORM UBAH PASSWORD --}}
    <section class="settings-card password-card">

        <div class="password-section-header">

            <div class="settings-icon">
                <svg width="24" height="24" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="5" y="10" width="14" height="11" rx="2"></rect>
                    <path d="M8 10V7a4 4 0 1 1 8 0v3"></path>
                    <circle cx="12" cy="15" r="1"></circle>
                </svg>
            </div>

            <div>
                <h3>Ubah Password</h3>
                <p>
                    Perbarui password untuk menjaga keamanan akun.
                </p>
            </div>

        </div>

        {{-- NOTIFIKASI BERHASIL --}}
        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI VALIDASI --}}
        @if($errors->any())
            <div class="alert-error">
                <strong>Periksa kembali data yang dimasukkan.</strong>

                <ul style="padding-left:19px; margin-top:7px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            class="password-form"
            action="{{ route('kepala-sekolah.pengaturan-akun.password') }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            {{-- PASSWORD LAMA --}}
            <div class="form-group">

                <label for="current_password">
                    Password Lama
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        class="password-input"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('current_password', this)"
                        aria-label="Tampilkan password"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>

                </div>

                @error('current_password')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>

            {{-- PASSWORD BARU --}}
            <div class="form-group">

                <label for="password">
                    Password Baru
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        class="password-input"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>

                </div>

                <p class="password-help">
                    Password baru minimal 8 karakter.
                </p>

                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror

            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password Baru
                </label>

                <div class="password-input-wrapper">

                    <input
                        type="password"
                        class="password-input"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan password"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>

                </div>

            </div>

            {{-- TOMBOL SIMPAN --}}
            <div class="form-footer">

                <button type="submit" class="btn-save">
                    <span>✓</span>
                    <span>Simpan Perubahan</span>
                </button>

            </div>

        </form>

    </section>

</div>

@endsection

@push('scripts')
<script>
function togglePassword(inputId, button) {

    const input = document.getElementById(inputId);

    if (!input) {
        return;
    }

    if (input.type === 'password') {
        input.type = 'text';
        button.setAttribute('aria-label', 'Sembunyikan password');
    } else {
        input.type = 'password';
        button.setAttribute('aria-label', 'Tampilkan password');
    }
}
</script>
@endpush