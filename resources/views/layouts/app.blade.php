<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Suivi des transactions - CEET')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}" sizes="32x32">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Police Inter -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            /* Charte CEET (orange) */
            --ceet-primary: #e8590c;
            --ceet-primary-dark: #b8430a;
            --ceet-primary-light: #fff1e6;
            --ceet-accent: #ffc233;
            --ceet-gradient: linear-gradient(120deg, #e8590c, #f0873a 55%, #ffc233);

            --ceet-bg: #f7f5f2;
            --ceet-card-bg: #ffffff;
            --ceet-border: #efe2d3;
            --ceet-text: #2b2420;
            --ceet-text-label: #6b5d4f;
            --ceet-text-muted: #9a8b7a;

            --ceet-danger: #c0392b;
            --ceet-danger-bg: #fdecec;
            --ceet-danger-border: #f0d7d7;
            --ceet-success: #1e7e34;
            /* Neutre (ni orange ni rouge/vert sémantique) - remplace le bleu hors charte */
            --ceet-info: #8a7a63;

            /* Rétro-compatibilité (ancienne variable, encore lue dans certaines vues) */
            --ceet-secondary: var(--ceet-accent);

            --sidebar-width: 250px;

            /* Surcharge des tokens Bootstrap 5 : .btn-primary/.bg-primary/.text-primary/
               .border-primary/.btn-outline-primary héritent automatiquement de l'orange CEET. */
            --bs-primary: #e8590c;
            --bs-primary-rgb: 232, 89, 12;
            --bs-primary-text-emphasis: #b8430a;
            --bs-primary-bg-subtle: #fff1e6;
            --bs-primary-border-subtle: #f5c9a3;
            --bs-link-color: #e8590c;
            --bs-link-color-rgb: 232, 89, 12;
            --bs-link-hover-color: #b8430a;
            --bs-link-hover-color-rgb: 184, 67, 10;
        }

        .btn-primary {
            --bs-btn-bg: #e8590c;
            --bs-btn-border-color: #e8590c;
            --bs-btn-hover-bg: #cf4f0a;
            --bs-btn-hover-border-color: #b8430a;
            --bs-btn-active-bg: #b8430a;
            --bs-btn-active-border-color: #b8430a;
            --bs-btn-disabled-bg: #e8590c;
            --bs-btn-disabled-border-color: #e8590c;
            --bs-btn-focus-shadow-rgb: 232, 89, 12;
        }

        .btn-outline-primary {
            --bs-btn-color: #e8590c;
            --bs-btn-border-color: #e8590c;
            --bs-btn-hover-bg: #e8590c;
            --bs-btn-hover-border-color: #e8590c;
            --bs-btn-active-bg: #e8590c;
            --bs-btn-active-border-color: #e8590c;
            --bs-btn-disabled-color: #e8590c;
            --bs-btn-disabled-border-color: #e8590c;
            --bs-btn-focus-shadow-rgb: 232, 89, 12;
        }

        /* Retinter les callouts "info" de Bootstrap (bleu) en orange charte */
        /* Callout "info" sobre : pas de fond ni de couleur, juste du texte discret */
        .alert-info {
            --bs-alert-color: var(--ceet-text-label);
            --bs-alert-bg: transparent;
            --bs-alert-border-color: transparent;
            padding-left: 0;
        }

        .alert-info i {
            color: var(--ceet-text-muted);
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--ceet-bg);
            color: var(--ceet-text);
        }

        /* ===== Sidebar ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: #b02a37;
            overflow-y: auto;
            overflow-x: hidden;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-align: left;
            color: white;
            height: 79px;
            box-sizing: border-box;
            padding: 0 20px;
            margin-bottom: 20px;
        }

        .sidebar .logo img {
            width: 56px;
            height: 56px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .sidebar .logo div {
            font-weight: bold;
            font-size: 0.95rem;
            line-height: 1.25;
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
            color: white;
            padding: 12px 25px;
            margin: 5px 15px;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: white;
            color: #b02a37;
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background-color: white;
            color: #b02a37;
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
            background: var(--ceet-card-bg);
            border-bottom: 1px solid var(--ceet-border);
            padding: 15px 30px;
            margin-bottom: 30px;
            position: sticky;
            top: 0;
            z-index: 2;
        }

        .page-title {
            color: var(--ceet-text);
            font-weight: 700;
            margin: 0;
        }

        .content-wrapper {
            padding: 0 30px 30px;
        }

        /* ===== Cards ===== */
        .card {
            border: 1px solid var(--ceet-border);
            border-radius: 14px;
            margin-bottom: 20px;
        }

        .card-header {
            background-color: var(--ceet-card-bg);
            border-bottom: none;
            border-radius: 14px 14px 0 0 !important;
            font-weight: 600;
            padding: 15px 20px;
        }

        /* Cards KPI avec icône filigrane */
        .kpi-card {
            position: relative;
            overflow: hidden;
        }

        .kpi-watermark {
            position: absolute;
            right: -10px;
            bottom: -14px;
            font-size: 5rem;
            opacity: .13;
            /* Couleur par défaut orange, surchargeable par card via style="--kpi-color: ..." */
            color: var(--kpi-color, var(--ceet-primary));
            line-height: 1;
            pointer-events: none;
        }

        .badge-ceet {
            background-color: var(--ceet-primary);
            color: white;
        }

        /* Badge sobre : pour une simple information (partenaire, total, type...),
           sans fond ni couleur saturée - juste du texte discret. */
        .badge-soft {
            background: transparent;
            color: var(--ceet-text-label);
            font-weight: 600;
            padding: 0;
            border-radius: 0;
        }

        /* ===== Champs de formulaire (selects, inputs) ===== */
        .form-label {
            font-weight: 600;
            font-size: .85rem;
            color: var(--ceet-text-label);
            margin-bottom: 6px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--ceet-border);
            border-radius: 10px;
            padding: 9px 14px;
            font-size: .92rem;
            color: var(--ceet-text);
            background-color: var(--ceet-card-bg);
            transition: border-color .15s, box-shadow .15s;
        }

        .form-select {
            /* Chevron recoloré dans le ton du texte (au lieu du gris par défaut) */
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b5d4f' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--ceet-primary);
            box-shadow: 0 0 0 3px var(--ceet-primary-light);
        }

        .form-control::placeholder {
            color: var(--ceet-text-muted);
        }

        .form-check-input:checked {
            background-color: var(--ceet-primary);
            border-color: var(--ceet-primary);
        }

        .form-check-input:focus {
            border-color: var(--ceet-primary);
            box-shadow: 0 0 0 3px var(--ceet-primary-light);
        }

        /* ===== Boutons icône seule (actions de tableau) ===== */
        .icon-button {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            background: transparent;
            color: var(--ceet-text-label);
            text-decoration: none;
            transition: color .15s;
        }

        .icon-button:hover {
            color: var(--ceet-primary-dark);
        }

        /* Modificateur pour une action destructrice (suppression) */
        .icon-button-danger:hover {
            color: var(--ceet-danger);
        }

        /* ===== Scrollbar ===== */
        * {
            scrollbar-width: thin;
            scrollbar-color: var(--ceet-border) transparent;
        }

        *::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        *::-webkit-scrollbar-track {
            background: transparent;
        }

        *::-webkit-scrollbar-thumb {
            background-color: var(--ceet-border);
            border-radius: 8px;
        }

        *::-webkit-scrollbar-thumb:hover {
            background-color: var(--ceet-text-muted);
        }

        /* ===== Tableaux ===== */
        .table {
            --bs-table-bg: transparent;
            margin-bottom: 0;
        }

        .table > thead > tr > th {
            font-size: .78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .03em;
            color: var(--ceet-text-label);
            border-bottom: 1px solid var(--ceet-border);
            padding: 12px 15px;
            background: transparent;
        }

        .table > tbody > tr > td {
            padding: 13px 15px;
            vertical-align: middle;
            border-bottom: 1px solid var(--ceet-border);
        }

        .table > tbody > tr:last-child > td {
            border-bottom: none;
        }

        /* Pas de survol sur les lignes de tableau */
        .table-hover > tbody > tr:hover > * {
            --bs-table-accent-bg: transparent;
            background-color: transparent;
            color: inherit;
        }

        .stats-table th:not(:first-child),
        .stats-table td:not(:first-child) {
            text-align: center;
        }

        .detail-table th:nth-child(n+4),
        .detail-table td:nth-child(n+4) {
            text-align: center;
        }

        /* Boutons de défilement horizontal pour tableaux larges */
        .table-scroll-nav {
            display: inline-flex;
            gap: 4px;
        }

        .table-scroll-nav button {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--ceet-border);
            background: var(--ceet-card-bg);
            color: var(--ceet-text-label);
        }

        .table-scroll-nav button:hover {
            background: var(--ceet-primary-light);
            color: var(--ceet-primary-dark);
            border-color: var(--ceet-primary);
        }

        .alert-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--ceet-primary);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pagination .page-link {
            color: var(--ceet-primary);
            border-color: var(--ceet-border);
        }

        .pagination .page-link:hover,
        .pagination .page-link:focus {
            color: white;
            background-color: var(--ceet-primary);
            border-color: var(--ceet-primary);
        }

        .pagination .page-item.active .page-link {
            color: white;
            background-color: var(--ceet-primary);
            border-color: var(--ceet-primary);
        }

        .pagination .page-item.disabled .page-link {
            color: var(--ceet-text-muted);
            border-color: var(--ceet-border);
        }

        .pagination-no-summary nav .d-none.flex-sm-fill.d-sm-flex>div:first-child {
            display: none;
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
            background: var(--ceet-gradient);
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
            background: rgba(43, 36, 32, 0.5);
            z-index: 999;
        }

        /* ===== Notifications "toast" (remplace les bandeaux .alert) ===== */
        .toast-flash-wrap {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1080;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 360px;
        }

        .toast-flash {
            background: var(--ceet-card-bg);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(43, 36, 32, 0.18);
            padding: 14px 16px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
            border: 1px solid var(--ceet-border);
        }

        .toast-flash i.toast-icon {
            font-size: 1.1rem;
            margin-top: 2px;
        }

        .toast-flash.toast-success i.toast-icon {
            color: var(--ceet-success);
        }

        .toast-flash.toast-error i.toast-icon {
            color: var(--ceet-danger);
        }

        .toast-flash .btn-close {
            margin-left: auto;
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

        .spinner-sm {
            width: .8rem;
            height: .8rem;
        }

        /* Variante sombre : pour un spinner sur fond clair (bouton outline, icon-button...) */
        .spinner-dark {
            border-color: var(--ceet-border);
            border-top-color: var(--ceet-primary);
        }

        #page-loader {
            position: fixed;
            inset: 0;
            background: rgba(247, 245, 242, .6);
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
            border-color: var(--ceet-border);
            border-top-color: var(--ceet-primary);
        }

        /* ===== Modales "douces" ===== */
        .modal-content {
            border: none;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(43, 36, 32, 0.2);
            overflow: hidden;
        }

        .modal-header {
            border-bottom: 1px solid var(--ceet-border);
        }

        .modal-backdrop.show {
            backdrop-filter: blur(2px);
            background-color: rgba(43, 36, 32, 0.4);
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
    <!-- Loader plein écran (affiché à chaque navigation) -->
    <div id="page-loader"><div class="spinner"></div></div>

    <!-- Bouton de toggle pour mobile -->
    <button id="toggle-sidebar" class="toggle-sidebar">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Overlay pour fermer le menu sur mobile -->
    <div id="sidebar-overlay" class="sidebar-overlay"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">
        <div class="logo">
            <img src="{{ asset('images/ceet-logo.png') }}" alt="CEET Logo">
            <div>SUIVI DES TRANSACTIONS</div>
        </div>

        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}"
                href="{{ route('transactions.index') }}">
                <i class="fas fa-receipt"></i> Transactions
            </a>
            <a class="nav-link {{ request()->routeIs('imports.*') ? 'active' : '' }}"
                href="{{ route('imports.index') }}">
                <i class="fas fa-file-import"></i> Imports
            </a>
            <a class="nav-link {{ request()->routeIs('alertes.*') ? 'active' : '' }}"
                href="{{ route('alertes.index') }}">
                <i class="fas fa-bell"></i> Alertes
            </a>
            <a class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}"
                href="{{ route('rapports.index') }}">
                <i class="fas fa-chart-bar"></i> Rapports
            </a>

            <a class="nav-link {{ request()->routeIs('statistiques.*') ? 'active' : '' }}"
                href="{{ route('statistiques.index') }}">
                <i class="fas fa-chart-line"></i> Statistiques
            </a>
            <hr style="border-color: rgba(0,0,0,0.2); margin: 20px 15px;">

            <!-- Menu Admin uniquement -->
            @if (Auth::user()->hasRole('admin'))
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                    href="{{ route('users.index') }}">
                    <i class="fas fa-users-cog"></i> Utilisateurs
                </a>
            @endif

            <hr style="border-color: rgba(0,0,0,0.2); margin: 20px 15px;">

            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                href="{{ route('profile.show') }}">
                <i class="fas fa-user"></i> Mon profil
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

            <div class="d-flex align-items-center">
                <!-- Icône de notifications -->
                <div class="position-relative me-4">
                    <button type="button" class="btn p-0" data-bs-toggle="modal" data-bs-target="#alertesModal">
                        <i class="fas fa-bell text-gray-600" style="font-size: 1.5rem;"></i>
                        @php
                            $lastSeen = session('alertes_last_seen_at') ?? now()->subYears(10);
                            $countNew = \App\Models\Alerte::where('created_at', '>', $lastSeen)->count();
                        @endphp
                        @if ($countNew > 0)
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                style="font-size: 0.7rem; padding: 0.25em 0.6em;">
                                {{ $countNew }}
                                <span class="visually-hidden">new alerts</span>
                            </span>
                        @endif
                    </button>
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
        </div>

        <!-- Notifications -->
        <div class="toast-flash-wrap">
            @if (session('success'))
                <div class="alert toast-flash toast-success fade show" role="alert">
                    <i class="fas fa-check-circle toast-icon"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert toast-flash toast-error fade show" role="alert">
                    <i class="fas fa-exclamation-circle toast-icon"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
        </div>

        <!-- Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        // Gestion du menu mobile
        document.addEventListener('DOMContentLoaded', function() {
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
                const currentDateElement = document.getElementById('current-date');
                if (currentDateElement) {
                    currentDateElement.textContent = date;
                }
            }

            updateDate();
            setInterval(updateDate, 60000); // Mise à jour chaque minute

            // Fonction pour fermer les alertes automatiquement
            function closeAlerts() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(alert => {
                    // Vérifier si l'alerte n'a pas déjà été fermée
                    if (!alert.classList.contains('show')) {
                        return;
                    }

                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }

            // Fermer les alertes après 5 secondes
            setTimeout(closeAlerts, 5000);

            // Vérifier périodiquement les nouvelles alertes (toutes les 2 secondes)
            setInterval(closeAlerts, 2000);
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

            const alertesModal = document.getElementById('alertesModal');
            if (alertesModal) {
                alertesModal.addEventListener('shown.bs.modal', function() {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute(
                        'content');
                    fetch("{{ route('alertes.markAllAsRead') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    }).then(() => {
                        const badge = document.querySelector(
                            '.top-bar .position-relative .badge.rounded-pill.bg-danger');
                        if (badge) {
                            badge.remove();
                        }
                    });
                });
            }

            // Loader plein écran : masqué une fois la page prête, réaffiché à la navigation
            // (avec un léger délai pour ne pas "flasher" sur les pages qui chargent instantanément)
            const pageLoader = document.getElementById('page-loader');
            if (pageLoader) {
                pageLoader.classList.add('page-loader-hidden');
                let loaderTimer = null;

                const afficherLoader = function() {
                    loaderTimer = setTimeout(function() {
                        pageLoader.classList.remove('page-loader-hidden');
                    }, 200);
                };

                document.querySelectorAll('a[href]:not([target="_blank"]):not([href^="#"]):not([data-bs-toggle])')
                    .forEach(function(link) {
                        link.addEventListener('click', function(e) {
                            if (e.defaultPrevented || e.metaKey || e.ctrlKey) return;
                            afficherLoader();
                        });
                    });

                document.querySelectorAll('form:not([data-no-loader])').forEach(function(form) {
                    form.addEventListener('submit', function() {
                        afficherLoader();
                    });
                });

                // Toujours masquer le loader si on revient sur la page (bouton précédent, cache navigateur)
                window.addEventListener('pageshow', function() {
                    clearTimeout(loaderTimer);
                    pageLoader.classList.add('page-loader-hidden');
                });
            }

            // Spinner dans le bouton au moment de la soumission d'un formulaire
            document.querySelectorAll('form').forEach(function(form) {
                form.addEventListener('submit', function() {
                    const btn = form.querySelector('button[type="submit"]');
                    if (!btn || btn.disabled) return;

                    btn.dataset.texteOriginal = btn.innerHTML;
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner me-2"></span>' + btn.dataset.texteOriginal;
                });
            });
        });
    </script>

    <!-- Modal des alertes -->
    <div class="modal fade" id="alertesModal" tabindex="-1" aria-labelledby="alertesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="alertesModalLabel">
                        <i class="fas fa-bell me-2" style="color: var(--ceet-primary);"></i>Alertes
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @php
                        $alertes = \App\Models\Alerte::with('partenaire')
                            ->orderBy('date_alerte', 'desc')
                            ->limit(10)
                            ->get();
                    @endphp

                    @if ($alertes->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                            <h5 class="mt-3">Aucune alerte</h5>
                            <p class="text-muted">Vous n'avez aucune alerte</p>
                        </div>
                    @else
                        <div class="list-group">
                            @foreach ($alertes as $alerte)
                                @php
                                    [$typeIcon, $typeLabel, $typeBadge] = match ($alerte->type) {
                                        'transaction_echouee' => ['exclamation-triangle text-danger', 'Transaction échouée', 'bg-danger'],
                                        'anomalie' => ['exclamation-circle text-danger', 'Anomalie détectée', 'bg-danger'],
                                        'fichier_import' => ['file-import text-warning', 'Import de fichier', 'bg-warning text-dark'],
                                        default => ['info-circle text-secondary', 'Alerte', 'bg-secondary'],
                                    };
                                @endphp
                                <a href="{{ route('alertes.show', $alerte) }}"
                                    class="list-group-item list-group-item-action" data-bs-dismiss="modal">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="me-auto">
                                            <div class="fw-bold">
                                                <i class="fas fa-{{ $typeIcon }} me-2"></i>{{ $typeLabel }}
                                            </div>
                                            <p class="mb-1">{{ $alerte->message }}</p>
                                            <small class="text-muted">
                                                {{ $alerte->date_alerte->format('d/m/Y H:i') }} |
                                                {{ $alerte->partenaire->nom ?? 'System' }}
                                            </small>
                                        </div>
                                        <span class="badge {{ $typeBadge }} rounded-pill mt-1">
                                            {{ $typeLabel }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <a href="{{ route('alertes.index') }}" class="btn"
                        style="background:var(--ceet-primary);color:#fff;">Voir toutes les alertes</a>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>

</html>
