<x-guest-layout>
    <div class="login-card">
        <div class="login-header">
            <div class="logo-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h2>Créer un compte</h2>
            <p>Système de Suivi CEET</p>
        </div>

        <div class="login-body">
            <!-- Erreurs de validation -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Erreur d'inscription</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-2"></i>Nom complet
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-id-card text-muted"></i>
                        </span>
                        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" placeholder="Jean Dupont" required autofocus autocomplete="name">
                    </div>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-2"></i>Adresse e-mail
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-at text-muted"></i>
                        </span>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="votreemail@ceet.tg" required autocomplete="username">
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
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Minimum 8 caractères" required autocomplete="new-password">
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock me-2"></i>Confirmer le mot de passe
                    </label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-check text-muted"></i>
                        </span>
                        <input id="password_confirmation" type="password" class="form-control" name="password_confirmation" placeholder="Répétez le mot de passe" required autocomplete="new-password">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-login">
                    <i class="fas fa-user-plus me-2"></i>Créer mon compte
                </button>
            </form>

            <!-- Login Link -->
            <div class="mt-4 text-center">
                <small class="text-muted">
                    Vous avez déjà un compte ?
                    <a href="{{ route('login') }}" style="color: var(--ceet-primary); font-weight: 600; text-decoration: none;">
                        Se connecter
                    </a>
                </small>
            </div>
        </div>
    </div>
</x-guest-layout>
</form>
</x-guest-layout>
