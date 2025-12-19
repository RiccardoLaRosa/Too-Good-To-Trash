<x-layouts.layout>
    <div class="row justify-content-center mt-4">
        <div class="col-12 col-lg-8">
            <div class="card app-card">
                {{-- Carosello Immagini --}}
                <div id="carouselExampleCaptions" class="carousel slide app-carousel" data-bs-ride="carousel">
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
                            <img src="https://picsum.photos/200/300" class="d-block w-100 app-carousel-img"
                                alt="...">
                            <div class="carousel-caption d-none d-md-block">
                                <h5>First slide label</h5>
                                <p>Some representative placeholder content for the first slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="https://picsum.photos/200/301" class="d-block w-100 app-carousel-img"
                                alt="...">
                            <div class="carousel-caption d-none d-md-block">
                                <h5>Second slide label</h5>
                                <p>Some representative placeholder content for the second slide.</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="https://picsum.photos/200/309" class="d-block w-100 app-carousel-img"
                                alt="...">
                            <div class="carousel-caption d-none d-md-block">
                                <h5>Third slide label</h5>
                                <p>Some representative placeholder content for the third slide.</p>
                            </div>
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

                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
                        <h3 class="h5 fw-bold mb-0">{{ $article->title }}</h3>
                        <span class="app-price">{{ $article->price }} €</span>
                    </div>

                    <p class="text-secondary mb-4">{{ $article->description }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('byCategory', $article->category) }}" class="btn btn-primary">
                            {{ $article->category->title }}
                        </a>
                        <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary app-pill">
                            Torna alla lista
                        </a>
                    </div>
                </div>
            </div>
        </div>

</x-layouts.layout>
