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

                    {{-- Bottoni Revisore --}}
                    @if (auth()->user()->is_revisor)
                        <div>
                            <form action="" method="POST">
                                @csrf
                                <button class="btn btn-danger">Rifiuta</button>
                            </form>
                            <form action="" method="POST">
                                @csrf
                                <button class="btn btn-success">Accetta</button>
                            </form>
                        </div>

                    @endif
                </div>

            </div>
        </div>

    </div>
</x-layouts.layout>
