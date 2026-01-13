<div class="overlay d-flex justify-content-center align-items-start" id="search">
    <div class="overlay-content">
        <form class=" d-flex gap-2 mt-5 " role="search" action="{{ route('article.searched') }}" method="GET">
            <input class=" form-control w-100 px-5 rounded-5" type="search" name="query" value=""
                placeholder="Cerca annunci">
            <button class="btn app-lang-btn" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>
    <div class="text-center mt-3">
        <a href="#" class="app-link text-white">Chiudi</a>
    </div>
</div>
