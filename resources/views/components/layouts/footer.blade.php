<footer class="app-footer mt-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <img src="{{ asset('img/logo/logo.png') }}" alt="Logo" class="app-footer-logo">
                            <div class="fw-bold">Too Good to Trash</div>
                        </div>
                        <p class="text-secondary mb-3">
                            Un posto dove le cose smettono di essere “avanzi” e tornano opportunità.
                        </p>
                        <div class="d-flex gap-2">
                            <a class="btn btn-outline-secondary btn-sm app-pill"
                                href="{{ route('articles.index') }}">
                                Esplora
                            </a>
                            @auth
                                <a class="btn btn-primary btn-sm app-pill" href="{{ route('articles.create') }}">
                                    Pubblica
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="col-6 col-lg-2">
                        <div class="fw-semibold mb-2">Sito</div>
                        <ul class="list-unstyled m-0 d-grid gap-2">
                            <li><a class="app-footer-link" href="{{ route('welcome') }}">Home</a></li>
                            <li><a class="app-footer-link" href="{{ route('articles.index') }}">Annunci</a></li>
                            @guest
                                <li><a class="app-footer-link" href="{{ route('login') }}">Accedi</a></li>
                                <li><a class="app-footer-link" href="{{ route('register') }}">Registrati</a></li>
                            @endguest
                        </ul>
                    </div>

                    <div class="col-6 col-lg-3">
                        <div class="fw-semibold mb-2">Categorie</div>
                        <ul class="list-unstyled m-0 d-grid gap-2">
                            @foreach ($categories->take(4) as $category)
                                <li>
                                    <a class="app-footer-link" href="{{ route('byCategory', $category) }}">
                                        {{ $category->title }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="col-lg-3">
                        <div class="fw-semibold mb-2">Newsletter </div>
                        <p class="text-secondary small mb-2">
                            Rimani aggiornato sugi ultimi eventi.
                        </p>
                        <form class="d-flex gap-2">
                            <input type="email" class="form-control" placeholder="Email">
                            <button class="btn btn-dark app-pill" type="button">Ok</button>
                        </form>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-secondary small">

                    <div class="d-flex gap-3">
                        <a class="app-footer-link" href="#">Privacy</a>
                        <a class="app-footer-link" href="#">Termini</a>
                        <a class="app-footer-link" href="#">Contatti</a>
                        <a class="app-footer-link" href="#">© 2026 Too Good to Trash</a>

                    </div>
                </div>
            </div>
        </footer>