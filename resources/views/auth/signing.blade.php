<x-auth.layout.base>

    <main class="form-signin w-100 m-auto">
        <form method="post" action="{{ route('signin') }}">
            @csrf
            <h1 class="h3 mb-3 fw-normal text-center">Simple Blog</h1>
            <p class="mb-3 fw-normal text-muted">Se connecter</p>

            <div class="form-floating">
                <input type="email" name="email" class="form-control" id="floatingInput" placeholder="name@example.com">
                <label for="floatingInput">Adresse mail</label>
            </div>
            <div class="form-floating">
                <input type="password" name="password" class="form-control" id="floatingPassword"
                    placeholder="Mot de passe">
                <label for="floatingPassword">Mot de passe</label>
            </div>

            <div class="form-check text-start my-3">
                <input class="form-check-input" name="remember" type="checkbox" value="remember-me"
                    id="flexCheckDefault">
                <label class="form-check-label" for="flexCheckDefault">
                    Se souvenir de moi
                </label>
            </div>

            <button class="btn btn-dark w-100 py-2" type="submit">Connexion</button>

            @if (session('error'))
                <p>
                    <span class="text-danger">Email ou mot de passe incorrectes. </span> 
                    <a href="#">Mot de passe oublié ?</a>
                </p>
            @endif

            <p class="mt-2 text-center"><a href="{{ route('signup') }}">Je n'ai pas de compte</a></p>

            <p class="mt-5 mb-3 text-body-secondary"><a class="text-muted" href="{{ route('home') }}">Page d'accueil</a>
                | Simple Blog © 2025</p>

        </form>
    </main>

</x-auth.layout.base>