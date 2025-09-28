<x-auth.layout.base>

    <main class="form-signin w-100 m-auto">
        <form method="post" action="/register">
            @csrf

            <h1 class="h3 mb-3 fw-normal text-center">Simple Blog</h1>
            <p class="mb-3 fw-normal text-muted">Créer un compte</p>
    
            <div class="form-floating">
                <input type="text" name="name" class="form-control" id="floatingInput" value="{{ old('name') }}" placeholder="Nom d'utilisateur" required>
                <label for="floatingInput">Nom d'utilisateur</label>
                @error('name')
                    <p class="text-danger">Nom d'utilisateur invalide</p>
                @endif
            </div>
    
            <div class="form-floating">
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" id="floatingInput" placeholder="name@example.com" required>
                <label for="floatingInput">Adresse mail</label>
                @error('email')
                    <p class="text-danger">Cette adresse existe déjà</p>
                @endif
            </div>

            <div class="form-floating">
                <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Mot de passe" required>
                <label for="floatingPassword">Mot de passe</label>
                @error('password')
                    @if ($message != 'validation.confirmed')
                        <p class="text-danger">Doit contenir au moins 6 caractères</p>
                    @endif
                @endif
            </div>

            <div class="form-floating">
                <input type="password" name="password_confirmation" class="form-control" id="floatingPassword" placeholder="Mot de passe" required>
                <label for="floatingPassword">Confirmation du mot de passe</label>
                @error('password')
                    @if ($message == 'validation.confirmed')
                        <p class="text-danger">Les mots de passe ne sont pas identiques</p>
                    @endif
                @endif
            </div>
    
            <div class="form-check text-start my-3">
                <input class="form-check-input" name="user_conditions" type="checkbox" value="1" id="flexCheckDefault">
                <label class="form-check-label" for="flexCheckDefault">
                    J'accepte les <a href="#">conditions d'utilisation</a>
                </label>
                @if (session('error') && session('error') == 'user.conditions')
                    <p class="text-danger">Veuillez lire et accepter les conditions d'utilisation</p>
                @endif
            </div>

            <button class="btn btn-dark w-100 py-2" type="submit">Valider</button>
            <p class="mt-2 text-center"><a href="{{ route('login') }}">J'ai déjà un compte</a></p>

            <p class="mt-5 mb-3 text-body-secondary"><a class="text-muted" href="{{ route('home') }}">Page d'accueil</a> | Simple Blog © 2025</p>
            
        </form>
    </main>

</x-auth.layout.base>