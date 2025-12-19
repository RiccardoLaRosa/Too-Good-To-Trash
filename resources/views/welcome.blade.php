<x-layouts.layout>
    <div class="app-hero p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h1 class="display-6 fw-bold mb-2">Salva cose buone dalla spazzatura</h1>
                <p class="text-secondary mb-0">
                    Pubblica, recupera, riduci sprechi.
                </p>
                <p class="text-secondary mb-4">
                    "Too good to trash” è il posto dove gli avanzi diventano
                    occasioni.
                </p>
                <a href="{{ route('articles.create') }}" class="btn btn-primary me-2">Inizia</a>
                <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary app-pill">Esplora</a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="app-card p-4 h-100">
                <h5 class="fw-bold"> Pubblica</h5>
                <p class="text-secondary mb-0">Inserisci ciò che vuoi salvare in pochi secondi.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="app-card p-4 h-100">
                <h5 class="fw-bold"> Trova</h5>
                <p class="text-secondary mb-0">Cerca per categoria e vicinanza.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="app-card p-4 h-100">
                <h5 class="fw-bold"> Recupera</h5>
                <p class="text-secondary mb-0">Riduci sprechi e dai valore alle cose.</p>
            </div>
        </div>
        {{-- Card Articoli --}}
    </div>
    <div class="row mt-5">
        @foreach ($articles as $article)
            <div class="col-4">
                <div class="card app-card m-2">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/61/El_nacimiento_de_Venus%2C_por_Sandro_Botticelli.jpg"
                        class="card-img-top card-img-det" style="height: 300px" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">{{ $article->price }} €</p>
                        <div class="d-flex justify-content-between">
                            <a
                                href="{{ route('byCategory', $article->category) }}"class="btn btn-outline-secondary app-pill">{{ $article->category->title }}</a>
                            <a href="{{ route('articles.show', $article) }}" class="btn btn-primary">Dettaglio</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.layout>
