<x-layout>


        {{-- SNIPPET MESSAGGIO --}}
        @if (session()->has('message'))
        <div class="alert alert-success text-center shadow rounded w-50">
            {{ session('message') }}
        </div>
       @endif



    {{-- MESSAGGIO DI ERRORE (ad esempio per middleware IsRevisor) --}}
    @if (session()->has('errorMessage'))
        <div class="alert alert-danger text-center shadow rounded w-50 mx-auto mt-4">
            {{ session('errorMessage') }}
        </div>
    @endif

    {{-- HERO SECTION --}}
    <div class="container-fluid text-center">
        <div class="row vh-100 justify-content-center align-items-center">
            <div class="col-12">
                <h1 class="display-1 fw-bold">Presto.it</h1>

                @auth
                    <div class="my-4">
                        <a href="{{ route('create.article') }}" class="btn btn-dark btn-lg">
                            Pubblica un articolo
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    {{-- LISTA ARTICOLI --}}
    <div class="container py-5">
        <div class="row justify-content-center g-4">
            @forelse ($articles as $article)
                <div class="col-12 col-md-6 col-lg-3">
                    <x-card :article="$article" />
                </div>
            @empty
                <div class="col-12 text-center">
                    <h3 class="text-muted">Non sono ancora stati creati articoli</h3>
                </div>
            @endforelse
        </div>
    </div>

</x-layout>
