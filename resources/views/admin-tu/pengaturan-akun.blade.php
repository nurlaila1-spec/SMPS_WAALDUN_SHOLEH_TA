
@extends('layouts.admin-tu')

@section('title', 'Pengaturan Akun')
@section('page-heading', 'Pengaturan Akun')

@push('styles')
<style>
    .settings-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
        color: #263653;
    }

    .settings-heading h2 {
        margin-bottom: 7px;
        font-size: 23px;
        font-weight: 800;
    }

    .settings-heading p {
        color: #8190AC;
        font-size: 12px;
    }

    .settings-banner {
        display: flex;
        align-items: center;
        gap: 17px;
        padding: 22px 25px;
        border: 1px solid #E5EAF3;
        border-radius: 15px;
        background: white;
    }

    .settings-banner-icon {
        width: 52px;
        height: 52px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
        border-radius: 14px;
        color: #5278D5;
        background: #EDF2FF;
        font-size: 23px;
    }

    .settings-banner h3 {
        margin-bottom: 6px;
        font-size: 15px;
        font-weight: 800;
    }

    .settings-banner p {
        color: #8793A8;
        font-size: 11px;
        line-height: 1.6;
    }

    .settings-panel {
        padding: 25px;
        border: 1px solid #E5EAF3;
        border-radius: 16px;
        background: white;
        box-shadow: 0 5px 18px rgba(55,79,139,.04);
    }

    .panel-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        margin-bottom: 24px;
    }

    .panel-icon {
        width: 44px;
        height: 44px;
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
        font-size: 15px;
        font-weight: 800;
    }

    .panel-heading p {
        color: #8793A8;
        font-size: 11px;
    }

    .settings-field {
        margin-bottom: 20px;
    }

    .settings-field label {
        display: block;
        margin-bottom: 9px;
        color: #647493;
        font-size: 11px;
        font-weight: 700;
    }

    .settings-field input {
        width: 100%;
        min-height: 48px;
        padding: 12px 15px;
        border: 1px solid #DFE6F2;
        border-radius: 10px;
        outline: none;
        color: #263653;
        background: #FAFBFE;
        font-size: 12px;
        transition: border-color .2s, box-shadow .2s;
    }

    .settings-field input:focus {
        border-color: #7898E8;
        box-shadow: 0 0 0 3px rgba(120,152,232,.13);
    }

    .field-error {
        display: block;
        margin-top: 7px;
        color: #D84D5B;
        font-size: 11px;
    }

    .field-help {
        display: block;
        margin-top: 7px;
        color: #8793A8;
        font-size: 10px;
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper input {
        padding-right: 48px;
    }

    .toggle-password {
        position: absolute;
        top: 50%;
        right: 13px;
        transform: translateY(-50%);
        border: 0;
        color: #8190AC;
        background: transparent;
        cursor: pointer;
        font-size: 17px;
    }

    .settings-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #EDF0F5;
    }

    .btn-save {
        min-height: 43px;
        padding: 11px 20px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: #6385DB;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s;
    }

    .btn-save:hover {
        background: #4F72CA;
    }

    .alert-success {
        padding: 14px 17px;
        border: 1px solid #BCE8D3;
        border-radius: 10px;
        color: #267451;
        background: #EAF8F0;
        font-size: 12px;
    }

    .alert-error {
        margin-bottom: 18px;
        padding: 13px 16px;
        border: 1px solid #F3C6CA;
        border-radius: 10px;
        color: #B83F4A;
        background: #FFF0F1;
        font-size: 11px;
    }

    .account-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .info-item {
        padding: 16px;
        border: 1px solid #E9EDF5;
        border-radius: 11px;
        background: #FAFBFE;
    }

    .info-item span {
        display: block;
        margin-bottom: 7px;
        color: #8793A8;
        font-size: 10px;
    }

    .info-item strong {
        color: #263653;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    @media(max-width: 600px) {
        .settings-panel {
            padding: 18px;
        }

        .account-info-grid {
            grid-template-columns: 1fr;
        }

        .settings-heading h2 {
            font-size: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="settings-page">

    <div class="settings-heading">
        <h2>Pengaturan Akun</h2>
        <p>Kelola keamanan dan informasi akun Admin TU.</p>
    </div>

    <section class="settings-banner">
        <div class="settings-banner-icon">⚙</div>
        <div>
            <h3>Pengaturan Keamanan Akun</h3>
            <p>
                Gunakan password yang kuat dan jangan membagikan
                informasi login kepada orang lain.
            </p>
        </div>
    </section>

    @if(session('success'))
        <div class="alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data yang kamu masukkan.</strong>
            <ul style="margin:8px 0 0 18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="settings-panel">
        <div class="panel-heading">
            <div class="panel-icon">♧</div>
            <div>
                <h3>Ubah Password</h3>
                <p>Perbarui password untuk menjaga keamanan akun.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin-tu.pengaturan-akun.password') }}">
            @csrf
            @method('PUT')

            <div class="settings-field">
                <label for="current_password">Password Lama</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        placeholder="Masukkan password lama"
                        autocomplete="current-password"
                        required>
                    <button type="button" class="toggle-password"
                        onclick="togglePassword('current_password', this)"
                        aria-label="Tampilkan password">◉</button>
                </div>
                @error('current_password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="settings-field">
                <label for="password">Password Baru</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password baru"
                        autocomplete="new-password"
                        required>
                    <button type="button" class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Tampilkan password">◉</button>
                </div>
                <span class="field-help">
                    Password baru minimal 8 karakter.
                </span>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="settings-field">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                        required>
                    <button type="button" class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Tampilkan password">◉</button>
                </div>
            </div>

            <div class="settings-actions">
                <button type="submit" class="btn-save">
                    Simpan Password Baru
                </button>
            </div>
        </form>
    </section>

    <section class="settings-panel">
        <div class="panel-heading">
            <div class="panel-icon">▤</div>
            <div>
                <h3>Informasi Akun</h3>
                <p>Identitas akun yang sedang digunakan.</p>
            </div>
        </div>

        <div class="account-info-grid">
            <div class="info-item">
                <span>Nama Pengguna</span>
                <strong>{{ $user->name }}</strong>
            </div>

            <div class="info-item">
                <span>Email</span>
                <strong>{{ $user->email }}</strong>
            </div>

            <div class="info-item">
                <span>Hak Akses</span>
                <strong>Kepala TU</strong>
            </div>

            <div class="info-item">
                <span>Status Akun</span>
                <strong style="color:#25845F;">Aktif</strong>
            </div>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
function togglePassword(id, button) {
    const input = document.getElementById(id);

    if (!input) return;

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = '◎';
    } else {
        input.type = 'password';
        button.textContent = '◉';
    }
}
</script>
@endpush