<nav class="navbar navbar-expand-lg app-navbar sticky-top py-0">
    <div class="container d-flex align-items-center justify-content-between">

        {{-- SINISTRA: articoli e categorie --}}
        <ul class="navbar-nav mb-0 d-flex flex-row gap-1">
            <li class="nav-item app-nav-item">
                <a class="nav-link fs-5" href="{{ route('articles.index') }}">
                    Articoli
                </a>
            </li>

            <li class="nav-item dropdown app-nav-item">
                <a class="nav-link dropdown-toggle fs-5" href="#" data-bs-toggle="dropdown">
                    Categorie
                </a>
                <ul class="dropdown-menu app-dropdown-scroll">
                    @foreach ($categories as $category)
                        <li>
                            <a class="dropdown-item" href="{{ route('byCategory', ['category' => $category]) }}">
                                {{ $category->title }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
        </ul>

        {{-- CENTRO: logo --}}
        <a class="navbar-brand app-logo-wrap m-0" href="{{ route('welcome') }}" aria-label="Homepage">
            <span class="app-logo-text d-none d-lg-inline">Too&nbsp;Good</span>
            <img src="{{ asset('img/logo/logo_trash.png') }}" alt="Too Good to Trash" class="app-logo">
            <span class="app-logo-text d-none d-lg-inline">To&nbsp;Trash</span>
        </a>

        {{-- DESTRA: ricerca - lingua - tasti auth --}}
        <div class="d-flex align-items-center gap-3 justify-content-end">

            <form class="app-search d-none d-lg-block" role="search" action="{{ route('article.searched') }}"
                method="GET">

                <input class="app-search-input" type="search" name="query" value=""
                    placeholder="Cerca annunci">
                <button class="app-search-icon" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>

            <div class="dropdown">
                <button class="btn app-lang-btn" data-bs-toggle="dropdown" aria-label="Change language">
                    <i class="bi bi-globe"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="#">
                            🇮🇹 Italiano
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" href="#">
                            🇬🇧 English
                        </a>
                    </li>
                </ul>
            </div>

            @guest
                <a class="btn btn-outline-primary app-pill btn-sm fs-5 px-3" href="{{ route('login') }}">Accedi</a>
                <a class="btn btn-primary app-pill btn-sm fs-5 px-3" href="{{ route('register') }}">Registrati</a>
            @endguest

            @auth
                <a class="btn btn-primary app-pill btn-sm fs-5 px-3" href="{{ route('articles.create') }}">Pubblica</a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-logout app-pill btn-sm fs-5 px-3">Esci</button>
                </form>
                <div>
                    @if (auth()->user()->is_revisor)
                        <a class="btn btn-outline-primary app-pill btn-sm fs-5 px-3" href="{{ route('revisor.index') }}">Bacheca
                            Revisori</a>

                        <span
                            class = "translate-middle badge rounded-pill bg-danger ms-2 ">{{ \App\Models\Article::toBeRevisedCount() }}
                        </span>
                    @endif
                </div>

            @endauth
        </div>

    </div>
</nav>
