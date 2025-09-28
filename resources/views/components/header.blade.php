<header class="border-bottom lh-1 py-3">
    <div class="row flex-nowrap justify-content-between align-items-center">
        <div class="col-4 pt-1">
            @auth
                <a class="link-secondary" href="{{ route('logout') }}">Se déconnecter</a>
            @else
                <a class="link-secondary" href="{{ route('signup') }}">Souscrire</a>
            @endauth
            
        </div>

        <div class="col-4 text-center">
            <a class="blog-header-logo text-body-emphasis text-decoration-none" href="{{ route('home') }}">Simple
                Blog</a>
        </div>

        <div class="col-4 d-flex justify-content-end align-items-center">

            @auth
                <a class="text-muted" href="#"><i>{{ Auth::user()->name }}</i></a>
            @else
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('login') }}">Se connecter</a>
            @endauth
            
        </div>
    </div>
</header>