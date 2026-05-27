<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: index.php");
    exit;
}

$is_error = false;

if (isset($_POST['masuk'])) {
    $password = $_POST['password'];

    if ($password === "admin") {
        $_SESSION['login'] = true;
        header("Location: index.php");
        exit;
    } else {
        $is_error = true;
    }
}

$background = "";
$bg_files = [
    "assets/background",
    "assets/background.jpg",
    "assets/background.jpeg",
    "assets/background.png",
    "assets/background.webp"
];

foreach ($bg_files as $file) {
    if (file_exists($file)) {
        $background = $file;
        break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Lectorium</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                linear-gradient(135deg, rgba(15, 23, 42, 0.60), rgba(30, 58, 138, 0.38)),
                <?php if ($background) : ?>
                url("<?= $background ?>")
                <?php else : ?>
                radial-gradient(circle at top left, #1e3a8a, #020617)
                <?php endif; ?>;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: grid;
            place-items: center;
            padding: 24px;
            color: #ffffff;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .login-card {
            position: relative;
            border-radius: 30px;
            padding: 38px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.28);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.28);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .brand-login {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-mark {
            width: 72px;
            height: 72px;
            border-radius: 24px;
            margin: 0 auto 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.88), rgba(37, 99, 235, 0.72));
            border: 1px solid rgba(255, 255, 255, 0.32);
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.20);
            overflow: hidden;
        }

        .logo-mark img {
            width: 45px;
            height: 45px;
            object-fit: contain;
        }

        h1 {
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.8px;
            font-weight: 900;
        }

        .subtitle {
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.78);
            font-size: 14px;
        }

        .input-group {
            position: relative;
            margin-bottom: 16px;
            transition: transform 0.2s ease;
        }

        .input-group svg {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            color: rgba(255, 255, 255, 0.82);
            transition: color 0.25s ease;
        }

        .input-control {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.28);
            outline: none;
            border-radius: 16px;
            padding: 15px 16px 15px 46px;
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-size: 15px;
            font-weight: 650;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .input-control::placeholder {
            color: rgba(255, 255, 255, 0.72);
        }

        .input-control:focus {
            border-color: rgba(255, 255, 255, 0.65);
            background: rgba(255, 255, 255, 0.20);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.10);
        }

        .input-group.is-error {
            animation: shakePassword 0.42s ease;
        }

        .input-group.is-error .input-control {
            border-color: rgba(248, 113, 113, 0.95);
            box-shadow: 0 0 0 4px rgba(248, 113, 113, 0.18);
            background: rgba(254, 226, 226, 0.16);
        }

        .input-group.is-error svg {
            color: #fecaca;
        }

        @keyframes shakePassword {
            0%, 100% {
                transform: translateX(0);
            }
            20% {
                transform: translateX(-8px);
            }
            40% {
                transform: translateX(8px);
            }
            60% {
                transform: translateX(-6px);
            }
            80% {
                transform: translateX(6px);
            }
        }

        .btn-login {
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.32);
            border-radius: 16px;
            padding: 15px 18px;
            cursor: pointer;
            background: rgba(255, 255, 255, 0.20);
            color: #ffffff;
            font-size: 15px;
            font-weight: 900;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.18);
            transition: 0.2s ease;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        .btn-login:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.30);
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.22);
        }

        .hint {
            text-align: center;
            margin-top: 18px;
            color: rgba(255, 255, 255, 0.72);
            font-size: 13px;
        }

        .hint a {
            color: #ffffff;
            font-weight: 800;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        @media (max-width: 520px) {
            .login-card {
                padding: 30px 24px;
                border-radius: 26px;
            }

            h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="brand-login">
                <div class="logo-mark">
                    <img src="assets/logo_l_white.png" alt="Lectorium">
                </div>
                <h1>Lectorium</h1>
                <p class="subtitle">Manajemen Perpustakaan</p>
            </div>

            <form method="POST">
                <div class="input-group <?= $is_error ? 'is-error' : '' ?>" id="passwordGroup">
                    <i data-lucide="lock-keyhole"></i>
                    <input type="password" name="password" id="passwordInput" class="input-control" placeholder="Kata Sandi" required autofocus>
                </div>

                <button type="submit" name="masuk" class="btn-login">Masuk</button>
            </form>

            <div class="hint">
                Lupa kata sandi? Hubungi
                <a href="https://wa.me/6281390554107?text=Mohon%20maaf,%20saya%20mengalami%20kendala%20saat%20melakukan%20proses%20masuk%20(login)" target="_blank">Pusat Bantuan</a>.
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const passwordGroup = document.getElementById('passwordGroup');
        const passwordInput = document.getElementById('passwordInput');

        if (passwordInput) {
            passwordInput.focus();

            passwordInput.addEventListener('input', function () {
                if (passwordGroup) {
                    passwordGroup.classList.remove('is-error');
                }
            });
        }

        if (passwordGroup && passwordGroup.classList.contains('is-error')) {
            setTimeout(function () {
                passwordGroup.classList.remove('is-error');
            }, 1000);
        }
    </script>
</body>
</html>
