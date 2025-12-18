<x-layouts.layout >
    <div>
        <h1>Articoli della categoria: {{$category->title}}</h1>
    </div>
        <div class="row mt-5">
            @foreach ($articles as $article)
            <div class="col-4">
                    <div class="card app-card m-2">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/3/3c/Botticelli-primavera.jpg/1200px-Botticelli-primavera.jpg" class="card-img-top card-img-det" style="height: 300px" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">{{$article->title}}</h5>
                            <p class="card-text">{{$article->price}}</p>
                            <a href="{{route('articles.show',$article)}}" class="btn btn-primary">Dettaglio</a>
                        </div>
                    </div>
                </div>
                @endforeach
        </div>
</x-layouts.layout>
