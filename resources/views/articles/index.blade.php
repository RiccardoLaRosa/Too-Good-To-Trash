<x-layouts.layout>
    <div>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th scope="col">id</th>
                    <th scope="col">Titolo</th>
                    <th scope="col">Descrizione</th>
                    <th scope="col">Prezzo</th>
                    <th scope="col">Azione</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                <tr>
                    <th scope="row">{{$article->id}}</th>
                    <td>{{$article->title}}</td>
                    <td>{{$article->description}}</td>
                    <td>{{$article->price}}€</td>
                    <td><a href="{{route('articles.show', $article)}}"><button class="btn btn-primary">Dettaglio</button></a></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Paginatore --}}
        <div class="d-flex justify-content-around">
            <div>
                {{$articles->links()}}
            </div>
        </div>

        
    </div>
</x-layouts.layout>
            