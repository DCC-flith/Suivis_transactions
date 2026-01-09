<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Suivi des transactions - CEET')</title>

        <!-- Bootstrap 5 -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <style>
            :root {
                --ceet-primary: #005eb8;
                --ceet-secondary: #ffc107;
                --sidebar-width: 250px;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background-color: #f8f9fa;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: var(--sidebar-width);
                background: linear-gradient(180deg, var(--ceet-primary) 0%, #003d7a 100%);
                padding-top: 20px;
                overflow-y: auto;
                z-index: 1000;
                box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            }

            .sidebar .logo {
                text-align: center;
                color: white;
                padding: 20px;
                margin-bottom: 30px;
            }

            .sidebar .logo h4 {
                font-weight: bold;
                margin-bottom: 5px;
            }

            .sidebar .logo small {
                font-size: 0.8rem;
                opacity: 0.9;
            }

            .sidebar .nav-link {
                color: rgba(255, 255, 255, 0.8);
                padding: 12px 25px;
                margin: 5px 15px;
                border-radius: 8px;
                transition: all 0.3s;
            }

            .sidebar .nav-link:hover {
                background-color: rgba(255, 255, 255, 0.1);
                color: white;
                transform: translateX(5px);
            }

            .sidebar .nav-link.active {
                background-color: var(--ceet-secondary);
                color: var(--ceet-primary);
                font-weight: 600;
            }

            .sidebar .nav-link i {
                width: 25px;
                margin-right: 10px;
            }

            .main-content {
                margin-left: var(--sidebar-width);
                padding: 0;
            }

            .top-bar {
                background: white;
                padding: 15px 30px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
                margin-bottom: 30px;
            }

            .page-title {
                color: var(--ceet-primary);
                font-weight: 700;
                margin: 0;
            }

            .content-wrapper {
                padding: 0 30px 30px;
            }

            .card {
                border: none;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
                margin-bottom: 20px;
            }

            .card-header {
                background-color: #f8f9fa;
                border-bottom: 2px solid var(--ceet-primary);
                font-weight: 600;
                padding: 15px 20px;
            }

            .badge-ceet {
                background-color: var(--ceet-primary);
                color: white;
            }

            .alert-count {
                position: absolute;
                top: -5px;
                right: -5px;
                background: #dc3545;
                color: white;
                border-radius: 50%;
                width: 20px;
                height: 20px;
                font-size: 0.7rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .user-info {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .user-avatar {
                width: 35px;
                height: 35px;
                border-radius: 50%;
                background: var(--ceet-primary);
                color: white;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: bold;
            }

            .toggle-sidebar {
                display: none;
                position: fixed;
                top: 15px;
                left: 15px;
                background: var(--ceet-primary);
                color: white;
                border: none;
                border-radius: 8px;
                padding: 10px 15px;
                z-index: 1100;
                cursor: pointer;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            }

            .toggle-sidebar i {
                font-size: 1.2rem;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }

            /* Responsive pour tablettes */
            @media (max-width: 992px) {
                :root {
                    --sidebar-width: 220px;
                }

                .content-wrapper {
                    padding: 0 20px 20px;
                }

                .top-bar {
                    padding: 15px 20px;
                }
            }

            /* Responsive pour mobiles */
            @media (max-width: 768px) {
                .toggle-sidebar {
                    display: block;
                }

                .sidebar {
                    transform: translateX(-100%);
                    transition: transform 0.3s ease-in-out;
                    width: 280px;
                }

                .sidebar.active {
                    transform: translateX(0);
                }

                .sidebar-overlay.active {
                    display: block;
                }

                .main-content {
                    margin-left: 0;
                }

                .top-bar {
                    padding: 15px 60px 15px 60px;
                }

                .page-title {
                    font-size: 1.5rem;
                }

                .user-info {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 5px;
                }

                .user-info>div:last-child {
                    display: none;
                }

                .content-wrapper {
                    padding: 0 15px 15px;
                }

                .card {
                    margin-bottom: 15px;
                }

                .table-responsive {
                    font-size: 0.9rem;
                }
            }

            /* Responsive pour petits mobiles */
            @media (max-width: 576px) {
                .page-title {
                    font-size: 1.25rem;
                }

                .top-bar {
                    padding: 10px 60px 10px 60px;
                }

                .card-header {
                    padding: 12px 15px;
                    font-size: 0.95rem;
                }

                .btn {
                    padding: 8px 12px;
                    font-size: 0.9rem;
                }

                .sidebar {
                    width: 100%;
                }
            }
        </style>
    </head>

    <body>
        <!-- Bouton de toggle pour mobile -->
        <button id="toggle-sidebar" class="toggle-sidebar">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Overlay pour fermer le menu sur mobile -->
        <div id="sidebar-overlay" class="sidebar-overlay"></div>

        <!-- Sidebar -->
        <div id="sidebar" class="sidebar">
            <div class="logo">
                <h4><i class="fas fa-bolt"></i> CEET</h4>
                <small>Suivi des transactions</small>
            </div>

            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                    <i class="fas fa-receipt"></i> Transactions
                </a>
                <a class="nav-link {{ request()->routeIs('imports.*') ? 'active' : '' }}" href="{{ route('imports.index') }}">
                    <i class="fas fa-file-import"></i> Imports
                </a>
                <a class="nav-link {{ request()->routeIs('alertes.*') ? 'active' : '' }}" href="{{ route('alertes.index') }}" style="position: relative;">
                    <i class="fas fa-bell"></i> Alertes
                    @php
                        $countNonLues = \App\Models\Alerte::where('lu', false)->count();
                    @endphp
                    @if ($countNonLues > 0)
                        <span class="alert-count">{{ $countNonLues }}</span>
                    @endif
                </a>
                <a class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}" href="{{ route('rapports.index') }}">
                    <i class="fas fa-chart-bar"></i> Rapports
                </a>

                <hr style="border-color: rgba(255,255,255,0.2); margin: 20px 15px;">

                <a class="nav-link" href="{{ route('profile.edit') }}">
                    <i class="fas fa-user-cog"></i> Mon profil
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="top-bar d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="page-title">@yield('page-title', 'Dashboard')</h2>
                    {{-- <small class="text-muted">
                        <i class="far fa-calendar-alt me-1"></i>
                        <span id="current-date"></span>
                    </small> --}}
                </div>

                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div>
                        <strong>{{ Auth::user()->name }}</strong><br>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="content-wrapper">
                <!-- Messages Flash -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <script>
            // Affichage de la date actuelle
            function updateDate() {
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                const date = new Date().toLocaleDateString('fr-FR', options);
                document.getElementById('current-date').textContent = date;
            }

            updateDate();
            setInterval(updateDate, 60000); // Mise à jour chaque minute

            // Auto-fermeture des alertes après 5 secondes
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);

            // Gestion du menu mobile
            document.addEventListener('DOMContentLoaded', function() {
                const toggleButton = document.getElementById('toggle-sidebar');
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                const navLinks = sidebar.querySelectorAll('.nav-link');

                // Toggle sidebar
                function toggleSidebar() {
                    sidebar.classList.toggle('active');
                    overlay.classList.toggle('active');
                }

                // Ouvrir/fermer avec le bouton
                if (toggleButton) {
                    toggleButton.addEventListener('click', toggleSidebar);
                }

                // Fermer avec l'overlay
                if (overlay) {
                    overlay.addEventListener('click', toggleSidebar);
                }

                // Fermer après clic sur un lien (mobile)
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        if (window.innerWidth <= 768) {
                            sidebar.classList.remove('active');
                            overlay.classList.remove('active');
                        }
                    });
                });

                // Fermer avec la touche Escape
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && sidebar.classList.contains('active')) {
                        toggleSidebar();
                    }
                });
            });
        </script>

        @stack('scripts')
    </body>

</html>
