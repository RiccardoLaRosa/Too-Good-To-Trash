<x-layouts.layout>
    <div class="container py-4">

        {{-- Header --}}
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-3">
            <div>
                <h1 class="h4 fw-bold mb-1">Annunci</h1>
                <p class="text-secondary mb-0">Lista completa degli oggetti disponibili.</p>
            </div>

            <a href="{{ route('articles.create') }}" class="btn btn-primary app-pill">
                + Nuovo annuncio
            </a>
        </div>



            <div class="list-group">
                @foreach ($articles as $article)
                    <div
                        class="list-group-item list-group-item-dark mb-3 rounded d-flex align-items-center justify-content-between card-zoom">

                        <!-- Immagine -->
                        @if ($article->images->count())
                            @foreach ($article->images as $key => $image)
                                @if ($loop->first)
                                    {{-- TRUFFA --}}
                                    <img src="{{ Storage::url($image->path) }}" alt="{{ $article->title }}"
                                        class="img-fluid rounded me-3 img-index">
                                @else
                                    <img src="{{ Storage::url($image->path) }}" alt="{{ $article->title }}"
                                        class="img-fluid rounded me-3 img-index d-none">
                                @endif
                            @endforeach
                        @endif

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
                            <p class="text-secondary mb-0 small text-black fs-6">
                                {{ Str::limit($article->description, 300) }}</p>

                        </div>

                        <!-- Pulsante -->
                        <a href="{{ route('articles.show', $article) }}"
                            class="btn btn-primary btn-sm pe-4 ps-4 py-2 fs-5 fw-semibold">Leggi</a>

                    </div>
                @endforeach
            </div>
        </div>
    </div>


        {{-- Paginatore --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>

    </div>
</x-layouts.layout>
