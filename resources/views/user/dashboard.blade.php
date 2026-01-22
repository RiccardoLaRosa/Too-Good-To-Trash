<x-layouts.layout>
    <div class="container">
        <div class="row">
            {{-- Sidebar Utente --}}
            <div class="col-3">
                <div class="p-4 shadow rounded-4 m-3 mt-4 text-center" style="height: 100vh">
                    <div class="d-flex flex-column justify-content-center align-items-center">
                        <img src="https://picsum.photos/200" class="rounded-circle object-fit-cover mb-3"
                            style="width: 90px; height: 90px;" alt="Avatar Utente">
                        <h5 class="mb-0">{{ auth()->user()->name ?? 'Nome Utente' }}</h5>
                        <small class="text-muted">Utente Attivo</small>
                    </div>

                    <p class="text-muted small mt-2">Appassionato di Tecnologia.</p>

                    <hr>

                    <div class="d-flex justify-content-between text-center mb-4">
                        <div>
                            <h6 class="mb-0">{{ auth()->user()->articles()->count() }}</h6>
                            <small class="text-muted">Articoli</small>
                        </div>
                        <div>
                            <h6 class="mb-0">1.2k</h6>
                            <small class="text-muted">Views</small>
                        </div>
                        <div>
                            <h6 class="mb-0">320</h6>
                            <small class="text-muted">Like</small>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href= "{{ route('articles.create') }}" class="btn btn-primary">{{ __('ui.Publish') }}</a>
                        <a href="#" class="btn btn-outline-secondary">Modifica Profilo</a>
                    </div>
                </div>
            </div>

            {{-- Contenuto Principale --}}
            <main class="col-lg-9 col-md-8 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">I tuoi Articoli</h4>
                    <span class="text-muted small">Ultimi Caricati</span>
                </div>

                <div class="row g-4">
                    {{-- Esempio Card Articolo --}}
                    @foreach ($articles_user as $article)
                        <div class="col-6">
                            <div class="card card-article h-auto p-0 shadow card-zoom rounded-4 overflow-hidden">

                                @if ($article->images->count())
                                    @foreach ($article->images as $key => $image)
                                        <div class="carousel-item @if ($loop->first) active @endif">
                                            <a href="{{ route('articles.show', $article) }}"
                                                class="ratio ratio-16x9 overflow-hidden rounded-top">
                                                <img src="{{ $image->getUrl(1000, 1000) }}"
                                                    class="w-100 h-100 object-fit-cover"
                                                    alt="Immagine {{ $key + 1 }} dell'articolo {{ $article->title }}">
                                            </a>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="ratio ratio-16x9 overflow-hidden rounded-top">
                                        <img src="{{ asset('img/no_photo/no_photo - Copia.png') }}"
                                            class="w-100 h-100 object-fit-cover" alt="No photo">
                                    </div>
                                @endif


                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="card-title">{{ $article->title }}</h6>

                                        @if ($article->is_accepted === null)
                                            <span class="badge bg-secondary me-2 fs-6">In Revisione</span>
                                        @else
                                            @foreach ($article->tags as $tag)
                                                @if ($tag->id == 1)
                                                    <span class="badge bg-success me-2 fs-6">Novità</span>
                                                @endif

                                                @if ($tag->id == 2)
                                                    <span class="badge bg-warning me-2 fs-6">Popolare</span>
                                                @endif

                                                @if ($tag->id == 3)
                                                    <span class="badge bg-danger me-2 fs-6">Vetrina</span>
                                                @endif
                                            @endforeach
                                        @endif

                                    </div>
                                    <p class="card-text small text-muted">{{ $article->description }}</p>
                                </div>
                                <div class="card-footer bg-white d-flex justify-content-between">
                                    <small class="text-muted">{{ $article->created_at }}</small>
                                    <small class="text-muted"><i class="bi bi-eye-fill"></i>
                                        {{ rand(1, 300) }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                {{-- Paginatore --}}
                <div class="d-flex justify-content-center mt-4">
                    {{ $articles_user->links() }}
                </div>
            </main>
        </div>
    </div>
</x-layouts.layout>
