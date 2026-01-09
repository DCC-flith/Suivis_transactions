<x-guest-layout>
    <div class="login-card">
        <div class="login-header">
            <div class="logo-icon">
                <i class="fas fa-bolt"></i>
            </div>
            <h2>CEET</h2>
            <p>Suivi des Transactions Prépayées</p>
        </div>

        <div class="login-body">
            <!-- Session Status -->
            @if (session('status'))
                <div class="alert alert-success mb-4">
                    <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                </div>
            @endif

            <!-- Erreurs de validation -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Erreur de connexion</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Adresse e-mail
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-user text-muted"></i>
                        </span>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="votreemail@ceet.tg" required autofocus autocomplete="username">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-2"></i>Mot de passe
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-key text-muted"></i>
                        </span>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="••••••••" required autocomplete="current-password">
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input id="remember_me" class="form-check-input" type="checkbox" name="remember">
                        <label class="form-check-label" for="remember_me">
                            Se souvenir de moi
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-password">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                </button>
            </form>

            <!-- Register Link -->
            @if (Route::has('register'))
                <div class="mt-4 text-center">
                    <small class="text-muted">
                        Pas encore de compte ?
                        <a href="{{ route('register') }}" style="color: var(--ceet-primary); font-weight: 600; text-decoration: none;">
                            Créer un compte
                        </a>
                    </small>
                </div>
            @endif

            <!-- Demo Credentials -->
            <div class="mt-4 p-3" style="background: #f8f9fa; border-radius: 10px; border-left: 4px solid var(--ceet-secondary);">
                <small class="text-muted d-block mb-2">
                    <i class="fas fa-info-circle me-1"></i><strong>Comptes de test :</strong>
                </small>
                <small class="text-muted d-block">
                    <strong>Admin :</strong> admin@ceet.tg / password
                </small>
                <small class="text-muted d-block">
                    <strong>User :</strong> test@ceet.tg / password
                </small>
            </div>
        </div>
    </div>
</x-guest-layout>
