<div class="nav-scroller py-1 mb-3 border-bottom">
    <nav class="nav nav-underline justify-content-between">
        
        <a class="nav-item nav-link link-body-emphasis {{ request('category_id') == '' ? 'active' : '' }}"
            href="{{ route('home') }}">Accueil</a>

        <a class="nav-item nav-link link-body-emphasis {{ request('category_id') == '0' ? 'active' : '' }}"
            href="{{ route('post.index', ['category_id' => 0]) }}">All</a>

        @foreach ($categories as $categorie)
            <a class="nav-item nav-link link-body-emphasis {{ request('category_id') == $categorie->id ? 'active' : '' }}
                " href="{{ route('post.index', ['category_id' => $categorie->id]) }}">{{ $categorie->name }}</a>
        @endforeach

    </nav>
</div>