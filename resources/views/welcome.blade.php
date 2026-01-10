<x-layouts.layout>

    {{-- HERO --}}
    <header class="app-hero-fixed" style="--app-hero-img: url('{{ asset('img/hero/12.webp') }}');">
        <div class="app-hero-overlay"></div>

        <div class="container app-hero-content">
            <div class="row align-items-center min-vh-100 g-4">
                <div class="col-lg-7">
                    <span class="app-kicker">Marketplace del riuso</span>

                    <h1 class="display-5 text-white fw-bold mb-3">
                        Salva cose buone dalla spazzatura.
                    </h1>

                    <p class="lead text-white-50 mb-4">
                        Pubblica ciò che non usi più, trova occasioni vicino a te e dai una seconda vita agli oggetti.
                        Elegante, semplice, senza sprechi.
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('articles.create') }}" class="btn btn-primary btn-lg app-pill">Inizia subito</a>
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-light btn-lg app-pill">Esplora annunci</a>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4 text-white-50 small">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check"></i>
                            <span>Community & buone pratiche</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>Ricerca per zona</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-recycle"></i>
                            <span>Riuso, non spreco</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="app-glass-card p-4 p-lg-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h2 class="h5 fw-bold mb-0">In evidenza</h2>
                            <span class="badge rounded-pill text-bg-light app-badge-soft">nuovo</span>
                        </div>

                        <div class="app-featured overflow-hidden mb-3">
                            <img src="https://picsum.photos/900/700?random=11"
                                 class="w-100 h-100 object-fit-cover"
                                 alt="Annuncio in evidenza">
                        </div>

                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <div class="fw-semibold">Titolo random di un oggetto</div>
                                <div class="text-secondary small">Descrizione random di un oggetto</div>
                            </div>
                            <div class="app-price-lg">25 €</div>
                        </div>

                        <div class="row g-2 mt-3">
                            <div class="col-6">
                                <div class="app-mini-stat p-3">
                                    <div class="text-secondary small">Annunci oggi</div>
                                    <div class="fw-bold">+12</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="app-mini-stat p-3">
                                    <div class="text-secondary small">Categorie</div>
                                    <div class="fw-bold">10</div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('articles.index') }}" class="btn btn-dark w-100 mt-3 app-pill">
                            Guarda le novità →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- CONTENUTO CENTRALE --}}
    <main class="container py-4">

        {{-- NASTRO --}}
        <x-layouts.nastro />

        {{-- CARD INFORMATIVE --}}
        <section class="row g-3 mb-4">
            <div class="col-md-4 card-zoom">
                <div class="app-card p-4 h-100 text-center">
                    <div class="app-step-icon mb-2"><i class="bi bi-box-seam"></i></div>
                    <h5 class="fw-bold mb-2">Pubblica</h5>
                    <p class="text-secondary mb-0">Foto + titolo + prezzo. In pochi secondi sei online.</p>
                </div>
            </div>

            <div class="col-md-4 card-zoom">
                <div class="app-card p-4 h-100 text-center">
                    <div class="app-step-icon mb-2"><i class="bi bi-compass"></i></div>
                    <h5 class="fw-bold mb-2">Cerca</h5>
                    <p class="text-secondary mb-0">Filtra per categorie e scopri occasioni in zona.</p>
                </div>
            </div>

            <div class="col-md-4 card-zoom">
                <div class="app-card p-4 h-100 text-center">
                    <div class="app-step-icon mb-2"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-2">Recupera</h5>
                    <p class="text-secondary mb-0">Meno sprechi, più valore alle cose.</p>
                </div>
            </div>
        </section>

        {{-- ULTIMI ANNUNCI --}}
        <section>
            <div class="d-flex align-items-end justify-content-between gap-3 mb-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">Ultimi annunci</h2>
                    <p class="text-secondary mb-0">Le cose appena pubblicate, fresche fresche.</p>
                </div>
                <a href="{{ route('articles.index') }}" class="app-link">Vedi tutti →</a>
            </div>

            <div class="row g-3">
                @foreach ($articles as $article)
                    <div class="col-12 col-md-6 col-lg-4 card-zoom">
                        <article class="app-card app-listing-card h-100 overflow-hidden d-flex flex-column">

                            <a href="{{ route('articles.show', $article) }}" class="d-block app-thumb-wrap">
                                <img src="https://picsum.photos/900/700"
                                     class="w-100 app-thumb"
                                     alt="Immagine annuncio">
                                <span class="app-thumb-badge">Nuovo</span>
                            </a>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <h5 class="mb-0">
                                        <a href="{{ route('articles.show', $article) }}" class="app-title-link">
                                            {{ $article->title }}
                                        </a>
                                    </h5>
                                    <span class="app-price">{{ $article->price }} €</span>
                                </div>

                                <p class="text-secondary small mb-3 app-clamp-2">
                                    {{ $article->description }}
                                </p>

                                <div class="d-flex justify-content-between align-items-center gap-2 mt-auto">
                                    <a href="{{ route('byCategory', $article->category) }}" class="app-chip">
                                        {{ $article->category->title }}
                                    </a>

                                    <a href="{{ route('articles.show', $article) }}" class="app-link">
                                        Dettaglio →
                                    </a>
                                </div>
                            </div>

                        </article>
                    </div>
                @endforeach
            </div>
        </section>
   </main>

</x-layouts.layout>
