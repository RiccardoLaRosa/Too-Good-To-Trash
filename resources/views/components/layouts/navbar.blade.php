<x-layouts.search />
<nav class="navbar navbar-expand-lg app-navbar sticky-top py-0">
    <div class="container d-flex align-items-center justify-content-between">

        {{-- SINISTRA: articoli e categorie --}}
        <ul class="navbar-nav mb-0 d-flex flex-row gap-1">

            @if (auth()->user())
                <a href="{{ route('dash') }}"><i class="bi bi-person-circle fs-2 text-success me-2"></i></a>
            @endif

            <li class="nav-item app-nav-item">
                <a class="nav-link fs-5" href="{{ route('articles.index') }}">
                    {{ __('ui.Articles') }}
                </a>
            </li>

            <li class="nav-item dropdown app-nav-item">
                <a class="nav-link dropdown-toggle fs-5" href="#" data-bs-toggle="dropdown">
                    {{ __('ui.Categories') }}
                </a>
                <ul class="dropdown-menu app-dropdown-scroll">
                    @foreach ($categories as $category)
                        <li>
                            <a class="dropdown-item" href="{{ route('byCategory', ['category' => $category]) }}">
                                {{ __("ui.$category->title") }}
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

        {{-- DESTRA --}}
        <div class="d-flex flex-column align-items-end gap-2 app-right-stack p-4">

            <div class="d-flex align-items-center  justify-content-end gap-3 flex-wrap">

                {{-- auth  --}}

                @guest
                    <a class="btn btn-outline-primary app-pill btn-sm fs-5 px-3"
                        href="{{ route('login') }}">{{ __('ui.Login') }}</a>
                    <a class="btn btn-primary app-pill btn-sm fs-5 px-3"
                        href="{{ route('register') }}">{{ __('ui.Sign up') }}</a>
                @endguest

                @auth
                    <a class="btn btn-primary app-pill btn-sm fs-5 px-3"
                        href="{{ route('articles.create') }}">{{ __('ui.Publish') }}</a>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn btn-logout app-pill btn-sm fs-5 px-3">{{ __('ui.Logout') }}</button>
                    </form>
                    <div>
                        @if (auth()->user()->is_revisor)
                            <div class="position-relative d-inline-flex align-items-center">
                                <a class="btn btn-outline-primary app-pill btn-sm fs-5 px-3"
                                    href="{{ route('revisor.index') }}">{{ __('ui.Revisor Dashboard') }}</a>

                                <span class="badge rounded-pill bg-danger app-badge-notify">
                                    {{ \App\Models\Article::toBeRevisedCount() }}
                                </span>
                            </div>
                        @endif
                    </div>
                @endauth

                {{-- lingua  --}}
                <div class="dropdown">
                    <button class="btn app-lang-btn" data-bs-toggle="dropdown" aria-label="Change language">
                        <i class="bi bi-globe"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <div class="dropdown-item d-flex align-items-center gap-2">
                                <x-translate.locale lang="it" /> Italiano
                            </div>
                        </li>
                        <li>

                            <div class="dropdown-item d-flex align-items-center gap-2">
                                <x-translate.locale lang="en" /> English
                            </div>
                        </li>
                        <li>

                            <div class="dropdown-item d-flex align-items-center gap-2">
                                <x-translate.locale lang="fr" /> French
                            </div>
                        </li>
                    </ul>
                </div>


                {{-- ricerca --}}
                <a href="#search"><button class="btn app-lang-btn" type="submit"><i
                            class="bi bi-search"></i></button></a>


            </div>

        </div>

    </div>
</nav>
