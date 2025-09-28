<x-dashboard-layout>

    <h2 class="mb-3 mt-3">Articles publiés</h2>

    <form method="post" action="{{ route('admin.destroyMultiple') }}">
        @csrf
        @method('DELETE')
        
        <div class="container mt-4 mb-2">
            <div class="d-flex justify-content-between">
                <div class="col-xxl-6 d-flex justify-content-start align-items-center">
                    <button class="btn btn-outline-secondary" id="select-all-btn">Tout sélectionner</button>
                    <button type="submit" class="btn btn-outline-danger ms-2 border-0">Supprimer</button>
                </div>

                <div class="col-xxl-6 d-flex align-items-center">
                    <p><a class="btn btn-outline-light" href="{{ route('admin.posts.create') }}">Nouvel article +</a></p>
                </div>
            </div>
        </div>

        <table class="table table-borderless table-dark">
            <thead>
                <tr>
                    <th scope="col"></th>
                    <th scope="col">Titre</th>
                    <th scope="col">Auteur</th>
                    <th scope="col">Date de publication</th>
                    <th scope="col"></th>
                </tr>
            </thead>
            <tbody>

                @foreach ($posts as $post)
                    <tr>
                        <th scope="row"><input class="row-checkbox" type="checkbox" name="ids[]" value="{{ $post->id }}" /></th>
                        <td>{{ $post->name }}</td>
                        <td>{{ $post->user->name }}</td>
                        <td>{{ $post->created_at }}</td>
                        <td>
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                aria-expanded="false">Option</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" target="_blank" href="{{ route('post.show', $post) }}">Aperçu
                                        ></a>
                                </li>
                                <li><a class="dropdown-item" href="{{ route('admin.posts.edit', $post) }}">Modifier</a></li>
                                <hr />
                                <li>
                                    <form method="POST" action="{{ route('admin.posts.destroy', $post) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn border-0 text-danger" type="submit"
                                            onclick="return confirm('Supprimer ce post ? (irréversible)')">Supprimer</button>
                                    </form>
                                </li>
                            </ul>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>

    </form>

    <div class="d-flex justify-content-start">
        {{ $posts->onEachSide(1)->links('pagination') }}
    </div>

    <script>
        
        let _checkBoxesChecked = false;

        document.getElementById('select-all-btn').addEventListener(
            'click',
            (_this) => {
                _this.preventDefault();

                _checkBoxesChecked = !_checkBoxesChecked;

                document.querySelectorAll('.row-checkbox').forEach(checkBox => {
                    checkBox.checked = _checkBoxesChecked;
                });
            }
        );

    </script>
    
</x-dashboard-layout>