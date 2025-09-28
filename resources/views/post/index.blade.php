@props(['posts'])
<x-app-layout>

    <main class="container mt-4">
        <div class="row g-5">
            <div class="col-md-8">
                <h3 class="pb-4 mb-4 fst-italic border-bottom">
                    Tous les articles
                </h3>
            </div>
        </div>

        <div class="row mb-2">
            @foreach ($posts as $post)
                <x-post-item :$post />
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $posts->onEachSide(1)->links('pagination') }}
        </div>

    </main>

</x-app-layout>