<footer class="app-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <img src="{{ asset('img/logo/logo_trash.png') }}" alt="Logo" class="app-footer-logo">
                    <div class="fw-bold">Too Good to Trash</div>
                </div>
                <p class="text-secondary mb-3">
                    Un posto dove le cose smettono di essere “avanzi” e tornano opportunità.
                </p>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-secondary btn-sm app-pill" href="{{ route('articles.index') }}">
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

            {{-- Form Iscrizione Pagina --}}

            

                <div class="col-lg-3">
                    <h4 class="fw-semibold mb-2">Diventa Revisore </h4>
                    <p class="text-secondary small mb-2">
                        Inserisci la tua mail per diventare revisore!
                    </p>
                    <form action="{{ route('contact.revisor') }}" class="d-flex flex-column gap-2" method="POST">
                        @csrf

                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="text" class=" text-secondary form-control @error('name') is-invalid @enderror"
                                @if(auth()->check()) value="  {{ auth()->user()->name }} @endif" name="name" readonly>

                            @error('name')
                                <div class="invalid-feedback"> {{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                            <input type="email" class=" text-secondary form-control @error('email') is-invalid @enderror"
                                @if(auth()->check()) value="{{ auth()->user()->email }} @endif" name="email" readonly>
                            @error('email')
                                <div class="invalid-feedback"> {{ $message }}</div>
                            @enderror
                        </div>

                        <a href="#bottom">
                            @if(auth()->check())
                                <button class="btn btn-dark app-pill mt-2 px-5" type="submit">invia</button>
                            @else
                                <a href="{{ route('register') }}"><button class="btn btn-dark app-pill mt-2 px-5" type="submit">Accedi o Registrati</button></a>
                            @endif
                        </a>

                        @if (session('bomba'))
                            <div class="alert alert-success">{{ session('bomba') }}</div>
                        @endif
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
