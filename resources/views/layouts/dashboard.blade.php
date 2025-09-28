<x-base-layout>


    <header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow" data-bs-theme="dark" style="">
        <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 fs-6 text-white text-start"
            href="{{ route('home') }}">Simple Blog<br /></a>
        <hr>
    </header>

    <div class="container-fluid">
        <div class="row">

            <x-dashboard-sidebar />

            <main class="col-md-8 col-lg-10 p-3">
                
                {{ $slot }}
                
            </main>

        </div>
    </div>
    
    
</x-base-layout>