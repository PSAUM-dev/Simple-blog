<x-app-layout>

    <main class="container mt-5">

        <div class="row g-5">
            <div class="col-md-8">

                <article class="blog-post">
                    <h2 class="display-5 link-body-emphasis mb-1">{{ $post -> name }}</h2>
                    <p class="blog-post-meta">{{ $post->created_at }} par <a href="#">{{ $post->user->name }}</a></p>

                    {!! $post->content !!}
                    <hr />
                </article>

            </div>

            <div class="col-md-4">
                <div class="position-sticky" style="top: 2rem;">
                    <div class="p-4 mb-3 bg-body-tertiary rounded">
                        <h4 class="fst-italic">About</h4>
                        <p class="mb-0">{{ $post->user->about }}</p>
                    </div>

                    <div>
                        <h4 class="fst-italic">Recent posts</h4>
                        <x-recent-posts />
                    </div>

                </div>
            </div>
        </div>

    </main>

</x-app-layout>