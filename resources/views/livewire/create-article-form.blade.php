<div>

    {{-- Visualizzazione Messaggio Successo --}}
    @if (session('success'))
        <div class="container col-8 mt-5 fade-alert">
            <div
                class="alert alert bg-primary-subtle d-flex align-items-center gap-3
                    rounded-3 shadow-sm border-0 mb-3 ">

                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <form wire:submit='create' class="m-5 col-8 mx-auto p-4 border rounded shadow ">

        <h2 class="mb-4 text-center">Inserisci il tuo annuncio</h2>

        {{-- Campo per titolo --}}
        <div class="mb-3">
            <label for="title" class="form-label">Titolo</label>
            <input type="text" class="form-control" id="title" wire:model.live='title'>
            @error('title')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo per descrizione --}}
        <div class="mb-3">
            <label for="description" class="form-label">Descrizione</label>
            <textarea wire:model.live='description' id="description" cols="10" rows="5" class="form-control"></textarea>
            @error('description')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo per Prezzo --}}
        <div class="mb-3">
            <label for="price" class="form-label">Prezzo €</label>
            <input type="text" class="form-control" id="price" wire:model.live='price'>
            @error('price')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Campo per le Categorie --}}
        <div class="mb-3">
            <select class="form-select" wire:model='category_id' id="category">
                <option>Seleziona la categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                @endforeach
            </select>
            @error('category')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>



        {{-- Campo inserimento immagini --}}

        <div class="mb-3">
            <label class="form-label" for="image"></label>
            <input type="file" id="image" wire:model='temporary_images' multiple
                class="form-control @error('temporary_images.*') is-invalid @enderror ">
            @error('temporary_images.*')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
            @error('temporary_images')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>
        @if (!empty($images))
            <div class="row">
                <div class="col-12">
                    <p>Anteprima immagini: </p>
                    <div class="row border border-4 border-primary rounded shadow py-4">
                        @foreach ($images as $key => $image)
                            <div class="col d-flex flex-column align-items-center ">
                                <div class="img-preview mx-auto shadow rounded"
                                    style="background-image: url({{ $image->temporaryUrl() }});">
                                </div>
                                <button type="button" class="btn mt-2 btn-danger"
                                    wire:click="removeImage({{ $key }})">X</button>

                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Pulsante di invio --}}
        <button type="submit" class="btn btn-primary py-2 fw-semibold mt-3">Crea</button>
    </form>
</div>
