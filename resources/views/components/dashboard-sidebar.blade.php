<div class="col-md-4 col-lg-2">
    <div class="d-flex flex-column flex-shrink-0 p-3">

        <ul class="nav flex-column mb-auto">

            @php
                $navElements = [
                    ['Dashboard', 'admin', "admin.dashboard"],
                    ['Mes articles', 'posts', "admin.posts.index"]
                ];
            @endphp

            @foreach ($navElements as $menuItem)
                <li class="nav-item">
                    <a href="{{ route($menuItem[2]) }}" class="nav-link" aria-current="page">
                        {{ $menuItem[0] }}
                    </a>
                </li>
            @endforeach

        </ul>

        <hr />

        <div>
            <ul class="nav nav-pills flex-column">
                <li class="nav-item">
                    <a href="#" class="nav-link" aria-current="page">
                        Mon profil
                    </a>
                </li>
            </ul>
        </div>

    </div>
</div>