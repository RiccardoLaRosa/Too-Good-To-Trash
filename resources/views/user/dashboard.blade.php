<x-layouts.layout>
    <div class="container">
        <div class="row">
            <div class="col-3">
                <div class="p-4 shadow rounded-4 m-3 mt-4">
                    <div class="d-flex flex-column justify-content-center align-content-center">
                        <img src="https://picsum.photos/200" class="rounded-circle object-fit-cover mb-3"
                            style="width: 90px, height:90px" alt="">
                        <h5 class="mb-0 "></h5>
                        <small class="text-muted">Utente Attivo</small>
                    </div>

                    <p class="text-muted small text-center">Appassionato di Tecnologia.</p>

                    <hr>

                    <div class="d-flex justify-content-beetwen text-center mb-4">
                        <div>
                            <h6 class="mb-0">24</h6>
                            <small class="text-muted">Articoli</small>
                        </div>
                        <div>
                            <h6 class="mb-0">1.2k</h6>
                            <small class="text-muted">Views</small>
                        </div>
                        <div>
                            <h6 class="mb-0">320</h6>
                            <small class="text-muted">Like</small>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button class="btn btn-primary">Nuovo Articolo</button>
                        <button class="btn btn-outline-secondary">Modifica Profilo</button>
                    </div>
                </div>
            </div>

            {{-- Card --}}
            <main class="col-lg-4 col-md-4 p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="mb-0">I tuoi Articoli</h4>
                    <span class="text-muted small">Ultimi Caricati</span>
                </div>

                <div class="row g-4">
                    {{-- Card aaaaarticolo --}}
                    <div class="card card-article h-auto">
                        <img src="https://picsum.photos/200/300" class="card-img-top" alt=""
                            style="height: 200px">
                        <div class="card-body">
                            <h6 class="card-title">Titolo Generico</h6>
                            <p class="card-text small text-muted">Descrizione</p>
                        </div>
                        <div class="card-footer bg-white d-flex justify-content-between">
                            <small class="text-muted">dataaaaa</small>
                            <small class="text-muted">👁️‍🗨️340</small>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-layouts.layout>
