<x-layouts.layout>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">

                <div class="app-card overflow-hidden">

                    {{-- Carosello Immagini --}}
                    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">

                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0"
                                class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"
                                aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"
                                aria-label="Slide 3"></button>
                        </div>

                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="https://picsum.photos/1200/800" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="https://picsum.photos/1200/801" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="https://picsum.photos/1200/809" class="d-block w-100 object-fit-cover"
                                    style="height: 420px;" alt="...">
                            </div>
                        </div>

                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>

                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>

                    {{-- Contenuto --}}
                    <div class="p-4 p-lg-5">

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

                            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary app-pill">
                                Torna alla lista
                            </a>
                        </div>

                    </div>

                    <div class = "d-flex justify-content-around m-4 ">

                        {{-- Bottoni Revisore --}}
                        @auth
                            @if (auth()->user()->is_revisor && $article->is_accepted === null)
                                <div class="d-flex flex-column gap-4 p-4 pt-2">

                                    {{-- Bottoni Revisore --}}

                                    {{-- Livello 1: Bottoni --}}
                                    <div class="d-flex justify-content-around gap-3 flex-wrap">
                                        <form action="{{ route('reject', $article) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-danger px-5">Rifiuta</button>
                                        </form>

                                        <form action="{{ route('accept', $article) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-success px-5">Accetta</button>
                                        </form>
                                    </div>

                                    {{-- Livello 2: Tag --}}
                                    <div class="d-flex flex-wrap justify-content-center gap-4">
                                        @foreach ($tags as $tag)
                                            <div class="form-check mx-3">
                                                <input type="checkbox" class="form-check-input" name="tag[]"
                                                    id="tag{{ $tag->id }}" value="{{ $tag->id }}">
                                                <label for="tag{{ $tag->id }}" class="form-check-label fs-4">
                                                    {{ $tag->message }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            @endif
                        @endauth

                    </div>

                </div>

            </div>
        </div>

    </div>
</x-layouts.layout>
