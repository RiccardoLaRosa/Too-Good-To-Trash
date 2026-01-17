<x-layouts.layout>
    <div class="container app-card p-3 p-lg-4 overflow-hidden mt-5">
        <h1> Bacheca Revisori</h1>


        {{-- Tabs per passare fra le schede  --}}

        <ul class="nav nav-tabs mt-3" id="revisorTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="tab-da-revisionare" data-bs-toggle="tab"
                    data-bs-target="#artic-da-revisionare" type="button" role="tab"
                    aria-controls="artic-da-revisionare" aria-selected="true">
                    Da revisionare
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-accettati" data-bs-toggle="tab" data-bs-target="#artic-accettati"
                    type="button" role="tab" aria-controls="artic-accettati" aria-selected="false">
                    Accettati
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link" id="tab-rifiutati" data-bs-toggle="tab" data-bs-target="#artic-rifiutati"
                    type="button" role="tab" aria-controls="artic-rifiutati" aria-selected="false">
                    Rifiutati
                </button>
            </li>
        </ul>


        {{-- Articoli da revisionare --}}
        <div class="tab-pane fade show active" id="artic-da-revisionare" role="tabpanel"
            aria-labelledby="tab-da-revisionare" tabindex="0">

            <div class="col-12 mb-2">
                <h4> Articoli da revisionare</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 app-revisor-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="app-col app-col-category">Categoria</th>
                                <th scope="col" class="app-col app-col-title">Articolo</th>
                                <th scope="col" class="app-col app-col-desc">Descrizione</th>
                                <th scope="col" class="app-col app-col-price text-end">Prezzo</th>
                                <th scope="col" class="app-col app-col-action text-end"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($article_to_check as $article)
                                @if ($article->is_accepted == null)
                                    <tr>
                                        {{-- Categoria --}}
                                        <td class="app-col app-col-category">
                                            <span class="app-chip">
                                                {{ $article->category->title }}
                                            </span>
                                        </td>

                                        {{-- Titolo --}}
                                        <td class="app-col app-col-title fw-semibold">
                                            {{ $article->title }}
                                        </td>

                                        {{-- Descrizione --}}
                                        <td class="app-col app-col-desc text-secondary small">
                                            {{ $article->description }}
                                        </td>

                                        {{-- Prezzo --}}
                                        <td class="app-col app-col-price fw-bold text-nowrap text-end">
                                            {{ $article->price }} €
                                        </td>

                                        {{-- Azione --}}
                                        <td class="app-col app-col-action text-end">
                                            <a href="{{ route('articles.show', $article) }}"
                                                class="btn btn-revisor btn-sm app-pill text-white app-action-btn">
                                                dettaglio →
                                            </a>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Articoli Accettati --}}
        <div class="tab-pane fade" id="artic-accettati" role="tabpanel" aria-labelledby="tab-accettati" tabindex="0">

            <div class="col-12 mb-2">
                <h4> Accettati</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 app-revisor-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="app-col app-col-category">Categoria</th>
                                <th scope="col" class="app-col app-col-title">Articolo</th>
                                <th scope="col" class="app-col app-col-desc">Descrizione</th>
                                <th scope="col" class="app-col app-col-price text-end">Prezzo</th>
                                <th scope="col" class="app-col app-col-action text-end"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($article_accepted as $article)
                                @if ($article->is_accepted === 1)
                                    <tr>
                                        {{-- Categoria --}}
                                        <td class="app-col app-col-category">
                                            <span class="app-chip">
                                                {{ $article->category->title }}
                                            </span>
                                        </td>

                                        {{-- Titolo --}}
                                        <td class="app-col app-col-title fw-semibold">
                                            {{ $article->title }}
                                        </td>

                                        {{-- Descrizione --}}
                                        <td class="app-col app-col-desc text-secondary small">
                                            {{ $article->description }}
                                        </td>

                                        {{-- Prezzo --}}
                                        <td class="app-col app-col-price fw-bold text-nowrap text-end">
                                            {{ $article->price }} €
                                        </td>

                                        {{-- Azione --}}
                                        <td class="app-col app-col-action text-end">
                                            @if ($article->is_accepted === 1)
                                                <a href="{{ route('articles.show', $article) }}"
                                                    class="btn btn-success btn-sm app-pill px-1 app-action-btn">
                                                    accettato →
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Articoli Rifiutati --}}

        <div class="tab-pane fade" id="artic-rifiutati" role="tabpanel" aria-labelledby="tab-rifiutati" tabindex="0">

            <div class="col-12 mb-2">
                <h4> Rifiutati</h4>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 app-revisor-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="app-col app-col-category">Categoria</th>
                                <th scope="col" class="app-col app-col-title">Articolo</th>
                                <th scope="col" class="app-col app-col-desc">Descrizione</th>
                                <th scope="col" class="app-col app-col-price text-end">Prezzo</th>
                                <th scope="col" class="app-col app-col-action text-end"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($article_accepted as $article)
                                @if ($article->is_accepted === 0)
                                    <tr>
                                        {{-- Categoria --}}
                                        <td class="app-col app-col-category">
                                            <span class="app-chip">
                                                {{ $article->category->title }}
                                            </span>
                                        </td>

                                        {{-- Titolo --}}
                                        <td class="app-col app-col-title fw-semibold">
                                            {{ $article->title }}
                                        </td>

                                        {{-- Descrizione --}}
                                        <td class="app-col app-col-desc text-secondary small">
                                            {{ $article->description }}
                                        </td>

                                        {{-- Prezzo --}}
                                        <td class="app-col app-col-price fw-bold text-nowrap text-end">
                                            {{ $article->price }} €
                                        </td>

                                        {{-- Azione --}}
                                        <td class="app-col app-col-action text-end">
                                            @if ($article->is_accepted === 0)
                                                <a href="{{ route('articles.show', $article) }}"
                                                    class="btn btn-danger btn-sm app-pill px-1 app-action-btn">
                                                    rifiutato →
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    </div>
</x-layouts.layout>
