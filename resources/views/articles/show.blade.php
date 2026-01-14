<x-layouts.layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-12">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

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

                            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary app-pill">
                                Torna alla lista
                            </a>
                        </div>
                        @auth
                            @if (auth()->user()->is_revisor && $article->is_accepted === null)

                                <!-- TAG -->
                                <div class="mb-4 mt-3">
                                    <div class="btn-group flex-wrap gap-2 justify-content-center w-100" role="group">

                                        @foreach ($tags as $tag)
                                            <input type="checkbox" class="btn-check" id="tag{{ $tag->id }}"
                                                value="{{ $tag->id }}" name="tag[]">
                                            <label class="btn btn-sm btn-outline-primary rounded-pill px-3 py-2 text-center"
                                                for="tag{{ $tag->id }}">
                                                <i class="bi bi-stars me-1"></i>
                                                {{ $tag->message }}
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- Pulsanti Accetta/Rifiuta -->

                                <div class="d-flex gap-3 justify-content-center mt-3">
                                    <form action="{{ route('accept', $article) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-success w-100 px-6">
                                            <i class="bi bi-check-lg me-1"></i> Accetta
                                        </button>
                                    </form>

                                    <form action="{{ route('reject', $article) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-outline-danger w-100 px-6">
                                            <i class="bi bi-x-lg me-1"></i> Rifiuta
                                        </button>
                                    </form>
                                </div>
                                
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.layout>