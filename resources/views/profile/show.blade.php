@extends('layouts.app')

@section('title', 'Profil')
@section('page-title', 'Informations du profil')

@section('content')
    <!-- Styles personnalisés pour la page profil -->
    <style>
        /* Utiliser des noms de classes plus spécifiques pour éviter les conflits avec le top bar */
        .profile-section {
            max-width: 800px;
            margin: 0 auto;
        }

        .profile-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 24px;
            margin-bottom: 24px;
            transition: all 0.3s ease;
        }

        .profile-card:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .profile-header-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--ceet-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .profile-user-info {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .profile-user-info h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #333;
            margin: 0;
            line-height: 1.2;
        }

        .profile-user-details {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .profile-user-details .profile-role {
            font-size: 0.9rem;
            color: #666;
            margin: 0;
            padding: 4px 12px;
            background-color: #f0f0f0;
            border-radius: 20px;
            display: flex;
            align-items: center;
            line-height: 1.4;
            height: 28px;
        }

        .profile-user-details .profile-email {
            font-size: 0.9rem;
            color: #888;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 6px;
            line-height: 1.4;
            height: 28px;
        }

        .profile-user-details .profile-email i {
            font-size: 0.9rem;
            color: #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 16px;
            height: 16px;
        }

        .profile-section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #333;
            margin: 0 0 20px 0;
        }

        .profile-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .profile-info-row:last-child {
            border-bottom: none;
        }

        .profile-info-label {
            font-size: 0.95rem;
            color: #666;
            font-weight: 500;
        }

        .profile-info-value {
            font-size: 0.95rem;
            color: #333;
            font-weight: 500;
        }

        .btn-primary-custom {
            background-color: var(--ceet-primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-custom:hover {
            background-color: var(--ceet-primary-dark);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(232, 89, 12, 0.3);
        }

        .profile-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>

    <div class="profile-section">
        <!-- Header Profil -->
        <div class="profile-card">
            <div class="profile-header-section">
                <!-- Avatar -->
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>

                <!-- Informations utilisateur -->
                <div class="profile-user-info">
                    <h1>{{ $user->name }}</h1>
                    <div class="profile-user-details">
                        <p class="profile-role">{{ ucfirst($user->role) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Informations Personnelles -->
        <div class="profile-card">
            <div class="profile-section-header">
                <h2 class="profile-section-title">Informations Personnelles</h2>
                <button type="button" class="btn-primary-custom" data-bs-toggle="modal"
                    data-bs-target="#updateProfileModal">
                    <i class="fas fa-edit"></i> Modifier
                </button>
            </div>

            <div class="profile-info-row">
                <span class="profile-info-label">Nom</span>
                <span class="profile-info-value">{{ $user->name }}</span>
            </div>

            <div class="profile-info-row">
                <span class="profile-info-label">Email</span>
                <span class="profile-info-value">{{ $user->email }}</span>
            </div>

            <div class="profile-info-row">
                <span class="profile-info-label">Rôle</span>
                <span class="profile-info-value">{{ ucfirst($user->role) }}</span>
            </div>
        </div>

        <!-- Section Mot de passe -->
        <div class="profile-card">
            <div class="profile-section-header">
                <h2 class="profile-section-title">Sécurité</h2>
                <button type="button" class="btn-primary-custom" data-bs-toggle="modal"
                    data-bs-target="#updatePasswordModal">
                    <i class="fas fa-lock"></i> Changer le mot de passe
                </button>
            </div>

            <div class="profile-info-row">
                <span class="profile-info-label">Date de création</span>
                <span class="profile-info-value">{{ $user->created_at->format('d/m/Y') }}</span>
            </div>

            <div class="profile-info-row">
                <span class="profile-info-label">Dernière mise à jour</span>
                <span class="profile-info-value">{{ $user->updated_at->format('d/m/Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Modal Bootstrap pour mettre à jour les informations du profil -->
    <div class="modal fade" id="updateProfileModal" tabindex="-1" aria-labelledby="updateProfileModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-red-600 text-white">
                    <h5 class="modal-title" id="updateProfileModalLabel">
                        <i class="fas fa-edit me-2"></i>Modifier les informations du profil
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nom</label>
                            <input type="text" id="name" name="name" class="form-control"
                                value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                            @if ($errors->get('name'))
                                <div class="text-danger small mt-1">{{ $errors->first('name') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control"
                                value="{{ old('email', $user->email) }}" required autocomplete="username" />
                            @if ($errors->get('email'))
                                <div class="text-danger small mt-1">{{ $errors->first('email') }}</div>
                            @endif

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                <div class="mt-2">
                                    <p class="text-sm text-gray-800">
                                        Votre adresse email n'est pas vérifiée.

                                        <button form="send-verification"
                                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-red-500 focus:border-red-500">
                                            Cliquez ici pour renvoyer le mail de vérification.
                                        </button>
                                    </p>

                                    @if (session('status') === 'verification-link-sent')
                                        <p class="mt-2 font-medium text-sm text-green-600">
                                            Un nouveau lien de vérification a été envoyé à votre adresse email.
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Bootstrap pour changer le mot de passe -->
    <div class="modal fade" id="updatePasswordModal" tabindex="-1" aria-labelledby="updatePasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-red-600 text-white">
                    <h5 class="modal-title" id="updatePasswordModalLabel">
                        <i class="fas fa-lock me-2"></i>Changer le mot de passe
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input type="password" id="current_password" name="current_password" class="form-control"
                                autocomplete="current-password" />
                            @if ($errors->updatePassword->get('current_password'))
                                <div class="text-danger small mt-1">
                                    {{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" id="password" name="password" class="form-control"
                                autocomplete="new-password" />
                            @if ($errors->updatePassword->get('password'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de
                                passe</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" autocomplete="new-password" />
                            @if ($errors->updatePassword->get('password_confirmation'))
                                <div class="text-danger small mt-1">
                                    {{ $errors->updatePassword->first('password_confirmation') }}</div>
                            @endif
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
