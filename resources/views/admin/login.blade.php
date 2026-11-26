
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Lintas Raas</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            background: #edf2f8;
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(8, 29, 55, .12);
        }

        .brand-panel {
            position: relative;
            overflow: hidden;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            color: white;
            background: linear-gradient(145deg, #07172c, #103b65);
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -150px;
            top: 100px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255,255,255,.10);
            border-radius: 50%;
            right: -95px;
            top: 155px;
        }

        .brand-top,
        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 2;
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-icon {
            width: 49px;
            height: 49px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: rgba(255,255,255,.13);
            font-size: 25px;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand-small {
            font-size: 11px;
            color: #b8c9dc;
            margin-top: 5px;
        }

        .brand-content {
            margin-top: 70px;
            margin-bottom: 65px;
        }

        .eyebrow {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 30px;
            background: rgba(255,255,255,.12);
            color: #dceafa;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 24px;
        }

        .brand-content h1 {
            font-size: 37px;
            line-height: 1.35;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .brand-content h1 span {
            color: #77b9f2;
        }

        .brand-content p {
            max-width: 360px;
            color: #c1d0df;
            font-size: 13px;
            line-height: 1.9;
        }

        .route-info {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-top: 35px;
        }

        .route-line {
            width: 45px;
            height: 2px;
            background: #70b9f5;
        }

        .route-info span {
            color: #e1edf8;
            font-size: 11px;
            font-weight: 700;
        }

        .brand-footer {
            color: #9fb4ca;
            font-size: 11px;
        }

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px;
        }

        .form-heading {
            margin-bottom: 38px;
        }

        .welcome {
            color: #3275ad;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin-bottom: 13px;
        }

        .form-heading h2 {
            color: #10243c;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .form-heading p {
            color: #8390a0;
            font-size: 13px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 23px;
        }

        .form-group label {
            display: block;
            color: #263b52;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .input-box {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8495a8;
        }

        .input-box input {
            width: 100%;
            height: 53px;
            padding: 0 16px 0 47px;
            border: 1px solid #dce4ed;
            border-radius: 11px;
            outline: none;
            background: #f9fbfd;
            color: #142b44;
            font-size: 13px;
            font-family: inherit;
            transition: .25s;
        }

        .input-box input:focus {
            background: white;
            border-color: #28689f;
            box-shadow: 0 0 0 4px rgba(40,104,159,.09);
        }

        .login-btn {
            width: 100%;
            height: 54px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(100deg, #0b2340, #174d7c);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 9px;
            box-shadow: 0 8px 18px rgba(11,35,64,.17);
            transition: .25s;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(11,35,64,.23);
        }

        .error {
            padding: 13px 15px;
            margin-bottom: 22px;
            border-radius: 10px;
            background: #fff0f0;
            border: 1px solid #ffd4d4;
            color: #bd3434;
            font-size: 12px;
            line-height: 1.6;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 28px;
            color: #6c7d90;
            font-size: 12px;
            text-decoration: none;
            transition: .2s;
        }

        .back-link:hover {
            color: #174d7c;
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 38px;
            color: #a0aab6;
            font-size: 11px;
        }

        @media(max-width: 800px) {
            body {
                padding: 18px;
            }

            .login-wrapper {
                max-width: 520px;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: 310px;
                padding: 35px;
            }

            .brand-content {
                margin: 45px 0 10px;
            }

            .brand-content h1 {
                font-size: 29px;
            }

            .brand-footer {
                display: none;
            }

            .form-panel {
                padding: 45px 35px;
            }
        }

        @media(max-width: 450px) {
            .brand-panel {
                min-height: 270px;
                padding: 28px;
            }

            .brand-content {
                margin-top: 35px;
            }

            .brand-content h1 {
                font-size: 25px;
            }

            .form-panel {
                padding: 38px 25px;
            }

            .form-heading h2 {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- PANEL KIRI -->
    <div class="brand-panel">

        <div class="brand-top">
            <div class="brand-icon">⚓</div>

            <div>
                <div class="brand-name">LINTAS RAAS</div>
                <div class="brand-small">Portal Administrator</div>
            </div>
        </div>

        <div class="brand-content">
            <div class="eyebrow">ADMINISTRATOR PANEL</div>

            <h1>
                Selamat Datang<br>
                <span>Admin Lintas Raas!</span>
            </h1>

            <p>
                Senang melihat Anda kembali.
                Silakan kelola informasi penyeberangan di sini.
            </p>

            <div class="route-info">
                <span>KALIANGET</span>
                <div class="route-line"></div>
                <span>PULAU RAAS</span>
            </div>
        </div>

        <div class="brand-footer">
            © {{ date('Y') }} LINTAS RAAS. All rights reserved.
        </div>

    </div>

    <!-- PANEL KANAN -->
    <div class="form-panel">

        <div class="form-heading">
            <div class="welcome">WELCOME TO LINTAS RAAS</div>

            <h2>Welcome Back!</h2>

            <p>
                Silakan login untuk melanjutkan ke halaman administrator.
            </p>
        </div>

        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.prosesLogin') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>

                <div class="input-box">
                    <span class="input-icon">♙</span>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <div class="input-box">
                    <span class="input-icon">🔒</span>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="login-btn">
                Masuk ke Dashboard →
            </button>
        </form>

        <a href="{{ url('/') }}" class="back-link">
            ← Kembali ke halaman utama
        </a>

        <div class="security-note">
            🔒 Halaman khusus administrator LINTAS RAAS
        </div>

    </div>

</div>

</body>
</html>
