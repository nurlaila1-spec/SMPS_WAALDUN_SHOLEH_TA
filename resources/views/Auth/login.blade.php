
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Presensi Guru dan Tendik</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #173b70;
            --blue: #3778d8;
            --light-blue: #eaf2ff;
            --text: #233b60;
            --muted: #8292aa;
        }

        body {
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #eef5ff 0%, #e5edff 55%, #f7f9ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
            overflow-x: hidden;
            position: relative;
        }

        .background-shape {
            position: fixed;
            pointer-events: none;
            z-index: 0;
        }

        .shape-one {
            width: 450px;
            height: 450px;
            border: 1px solid rgba(91, 145, 224, .18);
            border-radius: 50%;
            top: -230px;
            left: -130px;
        }

        .shape-two {
            width: 350px;
            height: 350px;
            border: 1px solid rgba(91, 145, 224, .2);
            border-radius: 50%;
            bottom: -190px;
            right: -100px;
        }

        .shape-three {
            width: 180px;
            height: 180px;
            background: rgba(116, 160, 232, .12);
            border-radius: 50%;
            top: 12%;
            right: 8%;
            filter: blur(2px);
        }

        .dot-pattern {
            position: fixed;
            width: 110px;
            height: 100px;
            background-image: radial-gradient(#6e9ee8 2px, transparent 2px);
            background-size: 19px 19px;
            opacity: .55;
            pointer-events: none;
        }

        .dots-top {
            top: 8%;
            right: 5%;
        }

        .dots-bottom {
            bottom: 8%;
            left: 5%;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1120px;
            min-height: 650px;
            display: grid;
            grid-template-columns: .95fr 1.05fr;
            background: #fff;
            border-radius: 28px;
            overflow: hidden;
            position: relative;
            z-index: 2;
            box-shadow: 0 25px 80px rgba(37, 78, 139, .15);
            border: 1px solid rgba(255, 255, 255, .9);
        }

        .brand-panel {
            background: linear-gradient(145deg, #24599c 0%, #173e77 65%, #102f60 100%);
            color: white;
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 470px;
            height: 470px;
            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;
            top: -180px;
            right: -260px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            background: rgba(86, 151, 239, .12);
            border-radius: 50%;
            bottom: -230px;
            left: -120px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .brand-symbol {
            width: 78px;
            height: 78px;
            background: rgba(255, 255, 255, .13);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            color: #d9eaff;
            margin-bottom: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
        }

        .system-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #b9d7ff;
            margin-bottom: 17px;
        }

        .brand-panel h1 {
            font-size: clamp(29px, 3vw, 38px);
            line-height: 1.35;
            font-weight: 800;
            letter-spacing: -1.2px;
            max-width: 400px;
        }

        .brand-panel h1 span {
            color: #9ccaff;
        }

        .brand-line {
            width: 55px;
            height: 4px;
            border-radius: 10px;
            background: #8dc0ff;
            margin: 28px 0;
        }

        .school-name {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 38px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            color: #edf5ff;
            font-size: 14px;
            font-weight: 500;
        }

        .feature-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: rgba(255,255,255,.14);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b9d9ff;
            font-size: 16px;
        }

        .brand-footer {
            position: absolute;
            bottom: 30px;
            left: 55px;
            color: rgba(255,255,255,.55);
            font-size: 10px;
            letter-spacing: .5px;
            z-index: 2;
        }

        .form-panel {
            padding: 75px 75px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            background: #fff;
        }

        .form-heading {
            margin-bottom: 38px;
        }

        .welcome-label {
            display: inline-block;
            padding: 8px 14px;
            background: #edf4ff;
            border-radius: 30px;
            color: #4678c2;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .form-heading h2 {
            font-size: 31px;
            color: #193961;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .form-heading p {
            color: #8795aa;
            font-size: 13px;
            line-height: 1.8;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #405675;
            margin-bottom: 10px;
        }

        .input-box {
            position: relative;
        }

        .input-box .input-icon {
            position: absolute;
            top: 50%;
            left: 17px;
            transform: translateY(-50%);
            color: #8ba3c7;
            font-size: 15px;
        }

        .input-box input {
            width: 100%;
            height: 55px;
            border: 1.5px solid #e1e9f4;
            background: #f9fbff;
            border-radius: 13px;
            padding: 0 48px;
            font-family: inherit;
            font-size: 13px;
            color: #314969;
            outline: none;
            transition: .25s ease;
        }

        .input-box input:focus {
            border-color: #6595e4;
            background: white;
            box-shadow: 0 0 0 4px rgba(101,149,228,.11);
        }

        .input-box input::placeholder {
            color: #a6b2c5;
        }

        .password-toggle {
            position: absolute;
            right: 17px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8ba3c7;
            cursor: pointer;
            font-size: 15px;
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 28px;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #61738e;
        }

        .remember input {
            accent-color: #3778d8;
            width: 15px;
            height: 15px;
        }

        .login-button {
            width: 100%;
            height: 56px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(110deg, #3988e9, #2459c5);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 9px 20px rgba(48, 105, 201, .22);
            transition: .25s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 13px 25px rgba(48, 105, 201, .3);
        }

        .login-button i {
            margin-right: 10px;
        }

        .error-message {
            color: #d95364;
            font-size: 11px;
            margin-top: 8px;
        }

        .general-error {
            background: #fff0f1;
            color: #c34250;
            border: 1px solid #ffd7db;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .account-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 15px;
            border-radius: 12px;
            background: #f0f5ff;
            color: #647b9d;
            font-size: 11px;
            line-height: 1.7;
            margin-top: 28px;
        }

        .account-note i {
            color: #4b82d5;
            margin-top: 2px;
        }

        .form-footer {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #edf1f7;
            text-align: center;
            color: #a1adbd;
            font-size: 10px;
        }

        @media (max-width: 900px) {
            .login-wrapper {
                max-width: 600px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                padding: 40px;
            }

            .brand-panel h1 {
                font-size: 29px;
            }

            .brand-symbol {
                width: 60px;
                height: 60px;
                font-size: 25px;
                margin-bottom: 22px;
            }

            .feature-list,
            .brand-footer {
                display: none;
            }

            .school-name {
                margin-bottom: 0;
            }

            .brand-line {
                margin: 18px 0;
            }

            .form-panel {
                padding: 45px 40px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                border-radius: 20px;
            }

            .brand-panel {
                padding: 30px 25px;
            }

            .brand-panel h1 {
                font-size: 25px;
            }

            .form-panel {
                padding: 35px 25px;
            }

            .form-heading h2 {
                font-size: 26px;
            }

            .form-options {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>
    <div class="background-shape shape-three"></div>
    <div class="dot-pattern dots-top"></div>
    <div class="dot-pattern dots-bottom"></div>

    <main class="login-wrapper">

        <section class="brand-panel">
            <div class="brand-content">

                <div class="brand-symbol">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>

                <div class="system-label">
                    <i class="fa-solid fa-circle"></i>
                    SISTEM INFORMASI SEKOLAH
                </div>

                <h1>
                    Sistem Presensi
                    <span>Guru dan Tendik</span>
                </h1>

                <div class="brand-line"></div>

                <div class="school-name">
                    <i class="fa-solid fa-school"></i>
                    SMPS Waladun Sholeh
                </div>

                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <span>Kelola Data Presensi</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-solid fa-chart-column"></i>
                        </div>
                        <span>Monitoring Kehadiran Guru</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fa-brands fa-telegram"></i>
                        </div>
                        <span>Notifikasi Telegram</span>
                    </div>
                </div>

            </div>

            <div class="brand-footer">
                © {{ date('Y') }} SMPS Waladun Sholeh
            </div>
        </section>

        <section class="form-panel">

            <div class="form-heading">
                <span class="welcome-label">
                    <i class="fa-solid fa-sparkles"></i>
                    PORTAL LOGIN
                </span>

                <h2>Selamat Datang!</h2>

                <p>
                    Silakan masuk ke akun Anda untuk mengakses
                    sistem presensi dan monitoring kehadiran.
                </p>
            </div>

            @if ($errors->any())
                <div class="general-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.authenticate') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="identity">Username atau Email</label>

                    <div class="input-box">
                        <i class="fa-regular fa-user input-icon"></i>

                        <input
                            type="text"
                            id="identity"
                            name="identity"
                            value="{{ old('identity') }}"
                            placeholder="Masukkan username atau email"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    @error('identity')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-box">
                        <i class="fa-solid fa-lock input-icon"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                        >
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="login-button">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    Masuk ke Sistem
                </button>

            </form>

            <div class="account-note">
                <i class="fa-solid fa-circle-info"></i>
                <span>
                    Gunakan akun yang telah diberikan oleh administrator
                    sekolah untuk masuk ke sistem.
                </span>
            </div>

            <div class="form-footer">
                Sistem Presensi Guru dan Tendik
                <br>
                SMPS Waladun Sholeh
            </div>

        </section>

    </main>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            this.innerHTML = isPassword
                ? '<i class="fa-regular fa-eye-slash"></i>'
                : '<i class="fa-regular fa-eye"></i>';
        });
    </script>

</body>
</html>