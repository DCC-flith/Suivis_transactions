<x-guest-layout>
    <div
        style="background: white; border-radius: 20px; padding: 40px; text-align: center; color: black; max-width: 400px; width: 100%;">
        <!-- Logo -->
        <div style="margin-bottom: 30px;">
            <img src="/images/ceet-logo-c.png" alt="CEET Logo"
                style="width: 90px; margin-bottom: 15px; object-fit: contain;">
            <p style="font-size: 20px; margin: 0; opacity: 0.9;">SUIVIS DE TRANSACTIONS</p>
        </div>

        <!-- Session Status -->
        @if (session('status'))
            <div style="background: rgba(0, 255, 0, 0.2); border-radius: 10px; padding: 10px; margin-bottom: 20px;">
                {{ session('status') }}
            </div>
        @endif

        <!-- Erreurs de validation -->
        @if ($errors->any())
            <div
                style="background: rgba(255, 0, 0, 0.2); border-radius: 10px; padding: 10px; margin-bottom: 20px; text-align: left;">
                <strong>Erreur de connexion</strong>
                <ul style="margin: 10px 0 0 20px; padding: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div style="margin-bottom: 20px; text-align: left;">
                <label for="email" style="display: block; margin-bottom: 5px;">Email</label>
                <input id="email" type="email"
                    style="width: 100%; padding: 12px; border-radius: 10px; border: none; font-size: 16px; color: black;"
                    class="@error('email') border-2 border-red-500 @enderror" name="email" value="{{ old('email') }}"
                    required autofocus autocomplete="username">
                @error('email')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div style="margin-bottom: 20px; text-align: left;">
                <label for="password" style="display: block; margin-bottom: 5px;">Mot de passe</label>
                <input id="password" type="password"
                    style="width: 100%; padding: 12px; border-radius: 10px; border: none; font-size: 16px; color: black;"
                    class="@error('password') border-2 border-red-500 @enderror" name="password" required
                    autocomplete="current-password">
                @error('password')
                    <div style="color: #ff6b6b; font-size: 14px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember Me -->
            <div style="margin-bottom: 25px; text-align: left;">
                <div style="display: flex; align-items: center;">
                    <input id="remember_me" type="checkbox" name="remember" style="margin-right: 8px; cursor: pointer;">
                    <label for="remember_me" style="cursor: pointer; font-size: 14px;">
                        Se souvenir de moi
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-connexion">
                CONNEXION
            </button>
        </form>
    </div>
</x-guest-layout>
