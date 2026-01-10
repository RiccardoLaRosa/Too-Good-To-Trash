<x-layouts.layout>
<div class="container app-card p-3 p-lg-4 overflow-hidden mt-5">

    <h1> Bacheca Revisori</h1>
        <h4> Articoli da revisionare</h4>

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
                        @foreach ($article_to_check as $article)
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
    </x-layouts.layout>