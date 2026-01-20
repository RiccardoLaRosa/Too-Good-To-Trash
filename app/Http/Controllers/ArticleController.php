<?php

namespace App\Http\Controllers;

use App\Http\Requests\SearchRequest;
use App\Models\Tag;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;

class ArticleController extends Controller
{
    /* Mostra la homepage con le ultime 6 notizie e tutte le categorie disponibili. */
    public function welcome()
    {
        $categories = Category::all();
        $articles = Article::where('is_accepted', true)->orderBy('created_at', 'desc')->take(6)->get();
        $tag= Tag::findOrFail(3);
        $articles_vetrina = $tag->articles->first();
        return view('welcome', compact('articles', 'categories','articles_vetrina'));
    }

    /* Mostra la lista di tutti gli articoli con paginazione (10 per pagina). */
    public function index()
    {
        $articles = Article::where('is_accepted', true)->orderBy('created_at', 'desc')->paginate(10);

        return view('articles.index', compact('articles'));
    }

    /* Creazione Articolo */
    public function create()
    {
        return view('articles.create');
    }


    public function store(StoreArticleRequest $request)
    {
        //
    }

    /* Mostra il dettaglio di un singolo articolo (Usato il Route Model Binding). */
    public function show(Article $article)
    {
        $tags = Tag::all();
        return view('articles.show', compact('article', 'tags'));
    }


    public function edit(Article $article)
    {
        //
    }

    public function update(UpdateArticleRequest $request, Article $article)
    {
        //
    }

    public function destroy(Article $article)
    {
        //
    }

    /* Mostra tutti gli articoli appartenenti a una specifica categoria. */
    public function byCategory(Category $category)
    {
        $articles = $category->articles;
        return view('article.byCategory', compact('category', 'articles'));
    }

    /* Effettua una ricerca full-text sugli articoli utilizzando Laravel Scout + TNTSearch. */
    /*  public function searchArticles (Request $request){

        $query = $request->input('query');

        $articles = Article::search($query)->where('is_accepted', true)->get();


        return view('article.searched', ['articles'=>$articles, 'query'=>$query]);

    } */

    /* Ricerca Classica Full-Text */
    public function searchArticles(SearchRequest $request)
    {
        $search = $request->validated('search');
        // $articles = Article::where('title', 'LIKE', '%' . $request->search . '%')->orWhere('description', 'LIKE', '%' . $request->search . '%')->orWhereHas('category', function ($query) use ($search) {
        //     $query->where('title', 'LIKE', "%" . $search . "%");
        // })->get();


        $articles = Article::where('is_accepted', true)->where(function ($q) use ($search){$q->where('title', 'LIKE', "%{$search}%")->orWhere('description', 'LIKE', "%{$search}%")->orWhereHas('category', function ($query) use ($search) {
            $query->where('title', 'LIKE', "%" . $search . "%");
        });})->take(10)->get();
        return view('article.searched', compact('articles', 'search'));
    }
}
