<div class="p-4 p-md-5 mb-4 rounded text-body-emphasis bg-body-secondary">
  <div class="col-lg-6 px-0">
    <h1 class="display-4 fst-italic">{{ $posts[0]->name }}</h1>
    <p class="lead my-3">{{ strip_tags(substr($posts[0]->content, 0, 200)) }}...</p>
    <p class="lead mb-0"><a href="/{{ $posts[0] -> id }}" class="text-body-emphasis fw-bold">Lire...</a></p>
  </div>
</div>