<x-app-layout>
    <main class="container">

        <x-featured-post :$posts/>

        <div class="row mb-2">

            @foreach ($posts as $post)
                <x-post-item :$post />
            @endforeach
            
        </div>

    </main>
</x-app-layout>