<div>
    <nav class="navbar navbar-expand-lg app-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand app-brand" href="{{ route('welcome') }}"> too good to trash</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item app-nav-item">
                        <a class="nav-link " href="{{ route('welcome') }}">Home</a>
                    </li>

                    {{-- Dropdown --}}
                    <li class="nav-item dropdown app-nav-item">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Articoli
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('articles.index') }}">Mostra Articoli</a></li>
                            @auth
                                <li><a class="dropdown-item" href="{{ route('articles.create') }}">Creazione</a></li>
                            @endauth

                            {{-- Da utilizzare per il checker --}}
                            {{-- <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li> --}}
                        </ul>
                    </li>
                    <li class="nav-item dropdown app-nav-item">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Categorie
                        </a>
                        <ul class="dropdown-menu">
                            @foreach ($categories as $category)
                                <li><a class="dropdown-item"
                                        href="{{ route('byCategory', ['category' => $category]) }}">{{ $category->title }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                </ul>


                {{-- Pulsanti --}}
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger app-pill me-3 btn-logout">Logout</button>
                    </form>
                @endauth


                @guest
                    <a class="btn btn-outline-secondary app-pill me-2" href="{{ route('login') }}">Login</a>
                    <a class="btn btn-primary app-pill me-3" href="{{ route('register') }}">Register</a>
                @endguest

                {{-- Barra di ricerca --}}
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
</div>
