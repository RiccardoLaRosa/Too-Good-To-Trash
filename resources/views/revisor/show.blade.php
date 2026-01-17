<x-layouts.layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-12">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    {{-- Carosello Immagini --}}
                    <div id="carouselExample" class="carousel slide">

                        <div class="carousel-inner">

                            @if ($article->images->count())
                                @foreach ($article->images as $key => $image)
                                    @if ($loop->first)
                                        {{-- SIAMO STATI BRAVI --}}
                                        <div class="carousel-item active">
                                            <img src="{{ $image->getUrl(400, 400) }}"
                                                class="d-block w-100 object-fit-cover"
                                                alt="Immagin {{ $key + 1 }} dell'articolo {{ $article->title }}">
                                        </div>
                                    @else
                                        <div class="carousel-item">
                                            <img src="{{ $image->getUrl(400, 400) }}"
                                                class="d-block w-100 object-fit-cover"
                                                alt="Immagin {{ $key + 1 }} dell'articolo {{ $article->title }}">
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    <!-- Contenuto -->
                    <div class="card-body p-4">

                        <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
                            <h1 class="h4 fw-bold mb-0">{{ $article->title }}</h1>
                            <span class="app-price">{{ $article->price }} €</span>
                        </div>

                        <p class="text-secondary mb-4">
                            {{ $article->description }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('byCategory', $article->category) }}" class="app-chip">
                                {{ $article->category->title }}
                            </a>

                            <a href="{{ route('revisor.index') }}" class="btn btn-outline-secondary app-pill">
                                Torna alla lista
                            </a>
                        </div>
                        @auth
                            @if (auth()->user()->is_revisor && $article->is_accepted === null)
                                <!-- TAG -->
                                <form action="{{ route('accept', $article) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <div class="mb-4 mt-3">
                                        <div class="btn-group flex-wrap gap-2 justify-content-center w-100" role="group">

                                            @foreach ($tags as $tag)
                                                <input type="checkbox" class="btn-check" id="tag{{ $tag->id }}"
                                                    value="{{ $tag->id }}" name="tag[]">
                                                <label
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3 py-2 text-center"
                                                    for="tag{{ $tag->id }}">
                                                    <i class="bi bi-stars me-1"></i>
                                                    {{ $tag->message }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                </form>
                                <!-- Pulsanti Accetta/Rifiuta -->
                                @dd($article->is_accepted)
                                @if ($article->is_accepted == null)
                                    {{-- <form action="{{ route('accept', $article) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')

                                        <div class="d-flex gap-3 justify-content-center mt-3">
                                            <button class="btn btn-success px-5">
                                                <i class="bi bi-check-lg me-1"></i> Accetta
                                            </button>
                                        </div>
                                    </form>

                                    <form action="{{ route('reject', $article) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-outline-danger px-5">
                                            <i class="bi bi-x-lg me-1"></i> Rifiuta
                                        </button>
                                    </form>

                                @elseif ($article->is_accepted == true || $article->is_accepted == false) --}}
                                    <form action="{{ route('restore', $article) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-outline-danger px-5">
                                            <i class="bi bi-x-lg me-1"></i> Ripristina
                                        </button>
                                    </form>
                                @endif
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
</x-layouts.layout>
