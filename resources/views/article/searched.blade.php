<x-layouts.layout>

    <div class= "container">

        <h1 class="my-4" > Risultati della ricerca " {{$search}} " </h1>

         @foreach ($articles as $article)
            @if($article->is_accepted === 1)
                   <div class="list-group-item list-group-item-dark mb-3 rounded d-flex align-items-center justify-content-between card-zoom">

                        <!-- Immagine -->
                        <img src="https://picsum.photos/900/700?random=11" alt="{{ $article->title }}"
                            class="img-fluid rounded me-3 img-index">

                        <!-- Testo -->
                        <div class="flex-grow-1 me-3">
                            <div class="d-flex align-items-center mb-1">
                                <h5 class="text-black fw-semibold mb-0 me-2 fs-4">{{ $article->title }}</h5>

                                {{-- Badge --}}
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

                                {{-- Badge Cat6egoria --}}
                                <span class="badge bg-secondary me-2 fs-6">{{ $article->category->title }}</span>

                            </div>

                            {{-- Descizione --}}
                            <p class="text-secondary mb-0 small text-black fs-6">{{ Str::limit($article->description, 300) }}</p>

                        </div>

                        <!-- Pulsante -->
                        <a href="{{ route('articles.show', $article) }}" class="btn btn-primary btn-sm pe-4 ps-4 py-2 fs-5 fw-semibold me-3">Leggi</a>

                    </div>
                    @else

                    <h2>Nessun Articolo Trovato</h2>

                    @endif
                @endforeach
            </div>
        </x-layouts.layout>