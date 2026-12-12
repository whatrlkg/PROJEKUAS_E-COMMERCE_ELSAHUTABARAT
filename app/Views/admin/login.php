
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Elivta Bakery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --maroon: #62091D;
            --maroon-dark: #420512;
            --cream: #F8F3EC;
            --beige: #E9DED0;
            --text: #302923;
            --muted: #897D73;
            --danger: #B42336;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 70px rgba(66, 5, 18, .12);
            animation: appear .6s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* PANEL KIRI */

        .brand-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #720D27, #420512);
            color: white;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-panel::before,
        .brand-panel::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            pointer-events: none;
        }

        .brand-panel::before {
            width: 380px;
            height: 380px;
            right: -180px;
            top: -100px;
        }

        .brand-panel::after {
            width: 300px;
            height: 300px;
            left: -160px;
            bottom: -130px;
        }

        .brand-content,
        .brand-footer {
            position: relative;
            z-index: 1;
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 35px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .brand-label {
            margin-top: 9px;
            font-size: 11px;
            letter-spacing: 4px;
            color: #E7C8BC;
            text-transform: uppercase;
        }

        .brand-message {
            margin-top: 100px;
        }

        .brand-message .eyebrow {
            color: #E8C7BA;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 20px;
        }

        .brand-message h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(32px, 4vw, 47px);
            line-height: 1.25;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .brand-message p {
            color: #EAD8D3;
            font-size: 14px;
            line-height: 1.9;
            max-width: 340px;
        }

        .brand-footer {
            color: #D9B8B0;
            font-size: 12px;
        }

        /* PANEL KANAN */

        .form-panel {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 65px 60px;
        }

        .form-heading {
            margin-bottom: 35px;
        }

        .form-heading .small-title {
            color: var(--maroon);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .form-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: var(--text);
            margin-bottom: 12px;
        }

        .form-heading p {
            font-size: 13px;
            line-height: 1.7;
            color: var(--muted);
        }

        .error-message {
            padding: 13px 15px;
            margin-bottom: 22px;
            background: #FFF0F0;
            border: 1px solid #F2C9CE;
            border-radius: 10px;
            color: var(--danger);
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            height: 51px;
            padding: 0 15px;
            border: 1px solid var(--beige);
            border-radius: 10px;
            outline: none;
            background: #FFFEFC;
            color: var(--text);
            font-family: inherit;
            font-size: 13px;
            transition: .25s ease;
        }

        .input-wrapper input:focus {
            border-color: var(--maroon);
            box-shadow: 0 0 0 3px rgba(98,9,29,.08);
            background: white;
        }

        .input-wrapper input::placeholder {
            color: #B5AAA1;
        }

        .password-input {
            padding-right: 75px !important;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--maroon);
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            padding: 7px;
        }

        .toggle-password:hover {
            color: #A12B48;
        }

        .submit-button {
            width: 100%;
            height: 52px;
            margin-top: 5px;
            border: none;
            border-radius: 10px;
            background: var(--maroon);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .25s ease;
        }

        .submit-button:hover {
            background: var(--maroon-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(98,9,29,.2);
        }

        .submit-button:active {
            transform: translateY(0);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 28px;
            color: var(--muted);
            text-decoration: none;
            font-size: 12px;
            transition: .2s;
        }

        .back-link:hover {
            color: var(--maroon);
        }

        .security-note {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #F0EAE4;
            text-align: center;
            color: #A69A90;
            font-size: 11px;
        }

        @media(max-width: 760px) {
            body {
                padding: 16px;
            }

            .login-wrapper {
                max-width: 460px;
                min-height: auto;
                grid-template-columns: 1fr;
                border-radius: 18px;
            }

            .brand-panel {
                min-height: 210px;
                padding: 30px;
            }

            .brand-message {
                margin-top: 35px;
            }

            .brand-message h1 {
                font-size: 27px;
            }

            .brand-message p,
            .brand-footer {
                display: none;
            }

            .brand-logo {
                font-size: 28px;
            }

            .form-panel {
                padding: 38px 28px;
            }

            .form-heading h2 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <section class="brand-panel">
        <div class="brand-content">
            <div class="brand-logo">ELIVTA</div>
            <div class="brand-label">Bakery & Patisserie</div>

            <div class="brand-message">
                <div class="eyebrow">Administrator Portal</div>
                <h1>Kelola Toko,<br>Berikan yang Terbaik.</h1>
                <p>
                    Selamat datang di pusat pengelolaan ELIVTA Bakery.
                    Kelola produk, pesanan, dan aktivitas toko melalui
                    satu tempat.
                </p>
            </div>
        </div>

        <div class="brand-footer">
            &copy; <?= date('Y') ?> Elivta Bakery. All rights reserved.
        </div>
    </section>

    <section class="form-panel">

        <div class="form-heading">
            <div class="small-title">Admin Access</div>
            <h2>Selamat Datang!</h2>
            <p>
                Silakan masuk menggunakan email dan password
                akun administrator kamu.
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="error-message" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= site_url('admin/login') ?>">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email Administrator</label>
                <div class="input-wrapper">
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email admin"
                        value="<?= esc(old('email')) ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <button type="submit" class="submit-button">
                Masuk ke Dashboard
            </button>
        </form>

        <a href="<?= site_url('/') ?>" class="back-link">
            &larr; Kembali ke halaman toko
        </a>

        <div class="security-note">
            Halaman khusus administrator ELIVTA Bakery.
        </div>

    </section>

</div>

<script>
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');

    toggleButton.addEventListener('click', function () {
        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';
        toggleButton.textContent = isHidden ? 'Sembunyi' : 'Lihat';
        toggleButton.setAttribute('aria-pressed', String(isHidden));
        toggleButton.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
</script>

</body>
</html>
