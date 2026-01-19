<x-layouts.layout>

    {{-- HERO --}}
    <header class="app-hero-fixed" style="--app-hero-img: url('{{ asset('img/hero/12.webp') }}');">
        <div class="app-hero-overlay"></div>

        <div class="container app-hero-content">
            <div class="row align-items-center min-vh-100 g-4">
                <div class="col-lg-7">
                    <span class="app-kicker">{{ __('ui.Second-hand marketplace') }}</span>

                    <h1 class="display-5 text-white fw-bold mb-3">
                        {{ __('ui.Save good things from the trash') }}
                    </h1>

                    <p class="lead text-white-50 mb-4">
                        {{ __('ui.Post what you no longer use') }}
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('articles.create') }}"
                            class="btn btn-primary btn-lg app-pill">{{ __('ui.Get started now') }}</a>
                        <a href="{{ route('articles.index') }}"
                            class="btn btn-outline-light btn-lg app-pill">{{ __('ui.Explore ads') }}</a>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4 text-white-50 small">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-shield-check"></i>
                            <span>{{ __('ui.Community & good practices') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-geo-alt"></i>
                            <span>{{ __('ui.Search by area') }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-recycle"></i>
                            <span>{{ __('ui.Reuse not waste') }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="app-glass-card p-4 p-lg-5">
                        <div class="d-flex align-items-center justify-content-between mb-3">

                            <h2 class="h5 fw-bold mb-0">{{ $articles_vetrina->title }}</h2>

                            <span class="badge rounded-pill text-bg-light app-badge-soft">{{ __('ui.New') }}</span>
                        </div>

                        <div class="app-featured overflow-hidden mb-3">
                            <img src="https://picsum.photos/900/700?random=11" class="w-100 h-100 object-fit-cover"
                                alt="Annuncio in evidenza">
                        </div>

                        <div class="d-flex align-items-start justify-content-between gap-3">
                            <div>
                                <div class="fw-semibold">{{ __('ui.Random title of an item') }}</div>
                                <div class="text-secondary small">
                                    {{ __('ui.Random description of an object') }}</div>
                            </div>
                            <div class="app-price-lg">25 €</div>
                        </div>

                        <div class="row g-2 mt-3">
                            <div class="col-6">
                                <div class="app-mini-stat p-3">
                                    <div class="text-secondary small">{{ __('ui.Daily Ads') }}</div>
                                    <div class="fw-bold">+12</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="app-mini-stat p-3">
                                    <div class="text-secondary small">{{ __('ui.Categories') }}</div>
                                    <div class="fw-bold">10</div>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('articles.index') }}" class="btn btn-dark w-100 mt-3 app-pill">
                            {{ __('ui.See new') }}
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
                    <h5 class="fw-bold mb-2">{{ __('ui.Publish') }}</h5>
                    <p class="text-secondary mb-0">{{ __('ui.Photo title price') }}</p>
                </div>
            </div>

            <div class="col-md-4 card-zoom">
                <div class="app-card p-4 h-100 text-center">
                    <div class="app-step-icon mb-2"><i class="bi bi-compass"></i></div>
                    <h5 class="fw-bold mb-2">{{ __('ui.Search') }}</h5>
                    <p class="text-secondary mb-0">{{ __('ui.Filter by category') }}</p>
                </div>
            </div>

            <div class="col-md-4 card-zoom">
                <div class="app-card p-4 h-100 text-center">
                    <div class="app-step-icon mb-2"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-2">{{ __('ui.Recover') }}</h5>
                    <p class="text-secondary mb-0">{{ __('ui.Less waste') }}</p>
                </div>
            </div>
        </section>

        {{-- ULTIMI ANNUNCI --}}
        <section>
            <div class="d-flex align-items-end justify-content-between gap-3 mb-3">
                <div>
                    <h2 class="h4 fw-bold mb-1">{{ __('ui.Latest announcements') }}</h2>
                    <p class="text-secondary mb-0">{{ __('ui.Freshly released, freshly released stuff') }}</p>
                </div>
                <a href="{{ route('articles.index') }}" class="app-link">{{ __('ui.See all') }} →</a>
            </div>

            <div class="row g-3">
                @foreach ($articles as $article)
                    <div class="col-12 col-md-6 col-lg-4 card-zoom">
                        <article class="app-card app-listing-card h-100 overflow-hidden d-flex flex-column">

                            <a href="{{ route('articles.show', $article) }}" class="d-block app-thumb-wrap">
                                @if ($article->images->count())
                                    @foreach ($article->images as $key => $image)
                                        <div class="carousel-item @if ($loop->first) active @endif">
                                            <img src="{{ $image->getUrl(1200, 1200) }}"
                                                class="d-block w-100 object-fit-cover img-welcome"
                                                alt="Immagine {{ $key + 1 }} dell'articolo {{ $article->title }}">
                                        </div>
                                    @endforeach
                                @else
                                    <img src="{{ asset('img/no_photo/no_photo.png') }}"
                                        class="d-block w-100 object-fit-cover img-welcome" alt="No_photo">
                                @endif
                                <span class="app-thumb-badge">{{ __('ui.New') }}</span>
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
                                        {{ __('ui.Detail') }} →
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
