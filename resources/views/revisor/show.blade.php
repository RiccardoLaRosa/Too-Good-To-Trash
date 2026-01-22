<x-layouts.layout>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-10">

                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                    {{-- Carosello Immagini --}}
                    @if ($article->images->count())
                        @foreach ($article->images as $key => $image)
                            <div class="d-flex align-items-center">

                                <div class="col-6 mb-2 ps-4 pt-4">
                                    <img src="{{ $image->getUrl(1000, 1000) }}" alt="" class="img-fluid rounded-4 shadow object-fit-cover" style="height: 320px; width:100%">
                                </div>

                                <div class="col-5 ms-3 me-2">
                                    <div class="d-flex flex-column">

                                        {{-- label --}}
                                        <div class=" ps-2">
                                            <div class="card-body p-0 pe-1">
                                                <h5>Labels</h5>
                                                @if ($image->labels)
                                                    @foreach ($image->labels as $label)
                                                        #{{ $label }},
                                                    @endforeach
                                                @else
                                                    <p class="fst-italic">No labels</p>
                                                @endif
                                            </div>
                                        </div>



                                        {{-- Ratings --}}
                                        <div class="col-12">
                                            <div class="card-body ps-2">
                                                <h5>Ratings</h5>
                                                <div class="d-flex justify-content-between align-items-center">

                                                    <div
                                                        class="d-flex justify-content-between align-items-center gap-1">
                                                        <div class="">
                                                            <div class="text-center mx-auto {{ $image->adult }}"></div>
                                                        </div>
                                                        <div class="">adult</div>
                                                    </div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center gap-1">
                                                        <div class="">
                                                            <div class="text-center mx-auto {{ $image->violence }}">
                                                            </div>
                                                        </div>
                                                        <div class="">violence</div>
                                                    </div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center gap-1">
                                                        <div class="">
                                                            <div class="text-center mx-auto {{ $image->spoof }}"></div>
                                                        </div>
                                                        <div class="">spoof</div>
                                                    </div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center gap-1">
                                                        <div class="">
                                                            <div class="text-center mx-auto {{ $image->racy }}"></div>
                                                        </div>
                                                        <div class="">racy</div>
                                                    </div>
                                                    <div
                                                        class="d-flex justify-content-between align-items-center gap-1">
                                                        <div class="">
                                                            <div class="text-center mx-auto {{ $image->medical }}">
                                                            </div>
                                                        </div>
                                                        <div class="">medical</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <img src="{{ asset('img/no_photo/no_photo.png') }}" class="d-block w-100 object-fit-cover" alt="No_photo">
                    @endif

                    <hr>
                    <!-- Bottoni superiori -->
                    <div class="card-body p-4">

                        <div class="d-flex align-items-start justify-content-between gap-3 mb-2">
                            <h1 class="h4 fw-bold mb-0">{{ $article->title }}</h1>
                            <span class="app-price">{{ $article->price }} €</span>
                        </div>

                        <p class="text-secondary mb-3">
                            Descrizione Articolo : {{ $article->description }}
                        </p>

                        <p class="text-secondary mb-3">
                            Articolo Creato da : {{ $article->user->name }}
                        </p>

                        <div class="d-flex flex-wrap gap-2 justify-content-between">
                            <div>
                                <a href="{{ route('byCategory', $article->category) }}" class="app-chip">
                                    {{ $article->category->title }}
                                </a>

                                @foreach ($article->tags as $tag)
                                    @if ($tag->id == 1)
                                        <span class="app-chip bg-success text-white">Novità</span>
                                    @endif

                                    @if ($tag->id == 2)
                                        <span class="app-chip bg-warning text-white">Popolare</span>
                                    @endif

                                    @if ($tag->id == 3)
                                        <span class="app-chip bg-danger text-white">Vetrina</span>
                                    @endif
                                @endforeach


                            </div>

                            <a href="{{ route('revisor.index') }}" class="btn btn-outline-secondary app-pill">
                                Torna alla lista
                            </a>
                        </div>


                        @auth

                            <!-- TAG -->
                            @if ($article->is_accepted === null)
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

                                    <!-- Pulsanti Accetta/Rifiuta -->

                                    <div class="d-flex justify-content-center">

                                        <button class="btn btn-success px-5 m-3">
                                            <i class="bi bi-check-lg me-1"></i> Accetta
                                        </button>
                                </form>

                                <form action="{{ route('reject', $article) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-outline-danger px-5 m-3">
                                        <i class="bi bi-x-lg me-1"></i> Rifiuta
                                    </button>
                                </form>
                        </div>
                    @else
                        <div class="m-0 d-flex justify-content-center">
                            <form action="{{ route('restore', $article) }}" method="POST" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-revisor app-pill text-white app-action-btn px-5">
                                    <i class="bi bi bi-arrow-return-left me-1"></i> Ripristina
                                </button>
                            </form>
                        </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-layouts.layout>
