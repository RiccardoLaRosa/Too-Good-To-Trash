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
        {{-- Tabella --}}
        <div class="app-card p-3 p-lg-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Categoria</th>
                            <th scope="col">Articolo</th>
                            <th scope="col">Descrizione</th>
                            <th scope="col" class="text-end">Prezzo</th>
                            <th scope="col" class="text-end"></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                {{-- Categoria --}}
                                <td>
                                    <span class="app-chip">
                                        {{ $article->category->title }}
                                    </span>
                                </td>

                                {{-- Titolo --}}
                                <td class="fw-semibold">
                                    {{ $article->title }}
                                </td>

                                {{-- Descrizione --}}
                                <td class="text-secondary small" style="max-width: 420px;">
                                    {{ $article->description }}
                                </td>

                                {{-- Prezzo --}}
                                <td class="fw-bold text-nowrap text-end">
                                    {{ $article->price }} €
                                </td>

                                {{-- Azione --}}
                                <td class="text-end">
                                    <a href="{{ route('articles.show', $article) }}"
                                        class="btn btn-primary btn-sm app-pill">
                                        dettaglio →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Paginatore --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $articles->links() }}
        </div>

    </div>
</x-layouts.layout>
