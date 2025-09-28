<x-dashboard-layout>

    <div class="container">

        <div class="row">

            <div class="col-md-4 mt-3">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Articles</h5>
                        <p class="card-text">Nombre d'articles publiés</p>
                        <p class="display-6"><b>90</b></p>
                        <a href="{{ route('admin.posts.index') }}" class="card-link">Consulter</a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</x-dashboard-layout>