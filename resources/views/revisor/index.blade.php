<x-layouts.layout>
<div class="container-fluid pt-5">
    <div class="row">
        <div class="col-3">
            <div class="rounded shadow bg-body-secondary">
                <h1 class="display-5 text-center pb-2">Revisor Dashboard</h1>
            </div>
        </div>
    </div>
    @if ($article_to_check)
        <div class="row justify-content-center pt-5">
            <div class="col-md-8">
                <div class="row justify-content-center">
                    @for ($i = 0; $i < 6; $i++)
                        <div class="col-6 col-md-4 mb-4 text-center">
                            <img src="https://picsum.photos/200" class="img-fluid rounded shadow" alt="immagine segnaposto">
                        </div>
                    @endfor
                </div>
            </div>
            <div>
                <div>
                    <h1>{{$article_to_check}}</h1>
                    <h3>Autore: {{$article_to_check->name}}</h3>
                    <h4>{{$article_to_check->price}}€</h4>
                    <h4>#{{$article_to_check->category->name}}</h4>
                    <p>{{$article_to_check->description}}</p>
                </div>
                <div>
                    <form action="" method="POST">
                        @csrf
                        <button class="btn btn-danger">Rifiuta</button>
                    </form>
                    <form action="" method="POST">
                        @csrf
                        <button class="btn btn-success">Accetta</button>
                    </form>
                </div>
            </div>
        </div>
    @else
    <div>
        <div>
            <h1>Nessun articolo da revisionare</h1>
            <a href="{{route('welcome')}}">Torna alla homepage</a>
        </div>
    </div>

    @endif
</div>
</x-layouts.layout>
