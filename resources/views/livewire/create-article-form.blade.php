<div>

    {{-- Visualizzazione Messaggio Successo --}}
    @if (session()->has('success'))
        <div class="alert alert-success">{{session('success')}}</div>
    @endif
        
    <form wire:submit='create' class="m-5 col-8 mx-auto p-4 border rounded shadow ">
        
        <h2 class="mb-4 text-center">Inserisci il tuo annuncio</h2>

        {{-- Campo per titolo --}}
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" class="form-control" id="title" wire:model.live='title'>
            @error('title')
                <div class="alert alert-danger">{{$message}}</div>    
            @enderror
        </div>

        {{-- Campo per descrizione --}}
        <div class="mb-3">
            <label for="description" class="form-label">Descrizione</label>
            <textarea wire:model.live='description' id="description" cols="10" rows="5" class="form-control"></textarea>
            @error('description')
                <div class="alert alert-danger">{{$message}}</div>    
            @enderror
        </div>

        {{-- Campo per Prezzo --}}
        <div class="mb-3">
            <label for="price" class="form-label">Prezzo €</label>
            <input type="text" class="form-control" id="price" wire:model.live='price'>
            @error('price')
                <div class="alert alert-danger">{{$message}}</div>    
            @enderror
        </div>

        {{-- Campo per le Categorie --}}
        <div class="mb-3">
            <select class="form-select" wire:model='category_id' id="category">
                <option>Seleziona la categoria</option>
                @foreach ($categories as $category)
                    <option value="{{($category->id)}}">{{($category->title)}}</option>
                @endforeach
            </select>
            @error('category')
                <div class="alert alert-danger">{{$message}}</div>    
            @enderror
        </div>

        {{-- Pulsante di invio --}}
        <button type="submit" class="btn btn-primary py-2 fw-semibold">Crea</button>
    </form>
</div>
