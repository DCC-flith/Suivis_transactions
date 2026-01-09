<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Connexion - CEET</title>

        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            :root {
                --ceet-primary: #005eb8;
                --ceet-secondary: #ffc107;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, var(--ceet-primary) 0%, #003d7a 100%);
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
                width: 500px;
                height: 500px;
                background: rgba(255, 193, 7, 0.1);
                border-radius: 50%;
                top: -250px;
                right: -250px;
            }

            body::after {
                content: '';
                position: absolute;
                width: 400px;
                height: 400px;
                background: rgba(255, 255, 255, 0.05);
                border-radius: 50%;
                bottom: -200px;
                left: -200px;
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
                background: linear-gradient(135deg, var(--ceet-primary) 0%, #0077cc 100%);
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
                border-top: 20px solid #0077cc;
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
                box-shadow: 0 0 0 0.2rem rgba(0, 94, 184, 0.15);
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
                background: linear-gradient(135deg, var(--ceet-primary) 0%, #0077cc 100%);
                color: white;
                border: none;
                border-radius: 10px;
                padding: 14px;
                font-size: 16px;
                font-weight: 600;
                width: 100%;
                margin-top: 20px;
                transition: all 0.3s;
                box-shadow: 0 4px 15px rgba(0, 94, 184, 0.3);
            }

            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 94, 184, 0.4);
                background: linear-gradient(135deg, #0077cc 0%, var(--ceet-primary) 100%);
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
                color: #0077cc;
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
        </style>
    </head>

    <body>
        <div class="login-container">
            {{ $slot }}

            <div class="footer-text">
                <small>&copy; 2026 CEET - Compagnie Énergie Électrique du Togo</small>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>

</html>
