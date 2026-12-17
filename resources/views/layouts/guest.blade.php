<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Connexion - CEET</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}" sizes="32x32">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Police Inter -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">

    <style>
        :root {
            --ceet-primary: #e8590c;
            --ceet-primary-dark: #b8430a;
            --ceet-accent: #ffc233;
            --ceet-gradient: linear-gradient(135deg, #e8590c 0%, #f0873a 55%, #ffc233 100%);
            --ceet-secondary: var(--ceet-accent);
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url('/images/4aa75c7cc60ea0485383f8ca4faf393c_L.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(43, 24, 10, 0.55);
            z-index: 0;
        }

        /* Blob décoratif en dégradé, bas de page - isolé pour ne rien rogner */
        body::after {
            content: '';
            position: absolute;
            width: 60vw;
            max-width: 700px;
            aspect-ratio: 1;
            left: 50%;
            bottom: -30vw;
            transform: translateX(-50%);
            border-radius: 50%;
            background: var(--ceet-gradient);
            opacity: .35;
            filter: blur(10px);
            z-index: 0;
        }

        .login-container {
            max-width: 450px;
            width: 100%;
            position: relative;
            z-index: 1;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .login-header {
            background: var(--ceet-gradient);
            color: white;
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .login-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 20px solid transparent;
            border-right: 20px solid transparent;
            border-top: 20px solid #f0873a;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .logo-icon i {
            font-size: 40px;
            color: var(--ceet-primary);
        }

        .login-header h2 {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 28px;
        }

        .login-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .login-body {
            padding: 50px 40px 40px;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--ceet-primary);
            box-shadow: 0 0 0 0.2rem rgba(232, 89, 12, 0.15);
        }

        .input-group-text {
            background: white;
            border: 2px solid #e9ecef;
            border-right: none;
            border-radius: 10px 0 0 10px;
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .input-group:focus-within .input-group-text {
            border-color: var(--ceet-primary);
        }

        .btn-login {
            background: var(--ceet-gradient);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(232, 89, 12, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(232, 89, 12, 0.4);
            background: linear-gradient(135deg, var(--ceet-primary-dark) 0%, var(--ceet-primary) 55%, var(--ceet-accent) 100%);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .form-check-input:checked {
            background-color: var(--ceet-primary);
            border-color: var(--ceet-primary);
        }

        .forgot-password {
            color: var(--ceet-primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .forgot-password:hover {
            color: var(--ceet-primary-dark);
            text-decoration: underline;
        }

        .footer-text {
            text-align: center;
            color: white;
            margin-top: 20px;
            font-size: 14px;
        }

        .footer-text a {
            color: var(--ceet-secondary);
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 10px;
            border: none;
        }

        .invalid-feedback {
            font-size: 13px;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            animation: fadeInUp 0.6s ease-out;
        }

        .btn-connexion {
            background: var(--ceet-gradient);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-size: 18px;
            font-weight: bold;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-connexion:hover {
            background: linear-gradient(135deg, var(--ceet-primary-dark) 0%, var(--ceet-primary) 55%, var(--ceet-accent) 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(232, 89, 12, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .login-container {
                padding: 15px;
            }

            .login-header {
                padding: 30px 20px;
            }

            .logo-icon {
                width: 60px;
                height: 60px;
            }

            .logo-icon i {
                font-size: 30px;
            }

            .login-header h2 {
                font-size: 24px;
            }

            .login-header p {
                font-size: 13px;
            }

            .login-body {
                padding: 40px 25px 30px;
            }

            .form-control {
                padding: 10px 12px;
                font-size: 14px;
            }

            .btn-login {
                padding: 12px;
                font-size: 15px;
            }

            body::before,
            body::after {
                display: none;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                gap: 10px;
            }

            .form-check {
                margin-bottom: 5px;
            }
        }

        @media (max-width: 768px) {
            .login-container {
                max-width: 90%;
            }
        }

        /* ===== Spinners (chargement de page / boutons) ===== */
        @keyframes ceet-spin {
            to {
                transform: rotate(360deg);
            }
        }

        .spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, .45);
            border-top-color: #fff;
            border-radius: 50%;
            animation: ceet-spin .6s linear infinite;
            vertical-align: -2px;
        }

        #page-loader {
            position: fixed;
            inset: 0;
            background: rgba(43, 24, 10, .4);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            opacity: 1;
            transition: opacity .15s ease;
        }

        #page-loader.page-loader-hidden {
            opacity: 0;
            pointer-events: none;
        }

        #page-loader .spinner {
            width: 2.2rem;
            height: 2.2rem;
            border-width: 3px;
            border-color: rgba(255, 255, 255, .3);
            border-top-color: var(--ceet-accent);
        }
    </style>
</head>

<body>
    <!-- Loader plein écran (affiché à chaque navigation) -->
    <div id="page-loader"><div class="spinner"></div></div>

    <div class="login-container">
        {{ $slot }}

        <div class="footer-text">
            <small>&copy; 2026 CEET - Compagnie Énergie Électrique du Togo</small>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pageLoader = document.getElementById('page-loader');
            pageLoader.classList.add('page-loader-hidden');

            document.querySelectorAll('a[href]:not([target="_blank"]):not([href^="#"])').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    if (e.defaultPrevented || e.metaKey || e.ctrlKey) return;
                    pageLoader.classList.remove('page-loader-hidden');
                });
            });

            document.querySelectorAll('form').forEach(function(form) {
                form.addEventListener('submit', function() {
                    pageLoader.classList.remove('page-loader-hidden');

                    const btn = form.querySelector('button[type="submit"]');
                    if (btn && !btn.disabled) {
                        btn.dataset.texteOriginal = btn.innerHTML;
                        btn.disabled = true;
                        btn.innerHTML = '<span class="spinner me-2"></span>' + btn.dataset.texteOriginal;
                    }
                });
            });
        });
    </script>
</body>

</html>
