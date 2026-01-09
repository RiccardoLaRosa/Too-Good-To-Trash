<x-layouts.layout>

    <div class= "container">

        <h1 > Risultati della ricerca " {{$query}} " : {{$num_searched}}</h1>

         @forelse ($articles as $article)
                    <div class="col-12 col-md-6 col-lg-4 card-zoom">
                        <article class="app-card app-listing-card h-100 overflow-hidden d-flex flex-column">

                            <a href="{{ route('articles.show', $article) }}" class="d-block app-thumb-wrap">
                                <img src="https://picsum.photos/900/700"
                                     class="w-100 app-thumb"
                                     alt="Immagine annuncio">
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
                    @empty

                    <h2>Articolo non trovato</h2>

                @endforelse




    </div>






</x-layouts.layout>