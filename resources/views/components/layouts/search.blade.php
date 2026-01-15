<div class="overlay d-flex justify-content-center align-items-start" id="search">
    <div class="overlay-content w-100 px-3 mt-5">

        <form class="search-bar d-flex align-items-center w-100"
              role="search"
              action="{{ route('article.searched') }}"
              method="GET">

            {{-- campo ricerca --}}
            <div class="position-relative flex-grow-1">
                <input
                    class="form-control search-input rounded-5"
                    type="search"
                    name="query"
                    placeholder="Cerca tra gli annunci">

                {{-- lente --}}
                <button
                    class="btn app-lang-search-btn position-absolute top-50 end-0 translate-middle-y me-3"
                    type="submit"
                    aria-label="Cerca">
                    <i class="bi bi-search"></i>
                </button>
            </div>

            <a href="#"
               class="search-close ms-3"
               aria-label="Chiudi ricerca">
                <i class="bi bi-x"></i>
            </a>
        </form>
    </div>
</div>
