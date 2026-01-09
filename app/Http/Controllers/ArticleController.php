<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;

class ArticleController extends Controller
{
    public function welcome() {
        $categories=Category::all();
        $articles=Article::orderBy('created_at','desc')->take(6)->get();
    return view('welcome', compact('articles','categories'));
    }

    public function index()
    {
        $articles=Article::orderBy('created_at','desc')->paginate(3);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        //
    }

    public function byCategory(Category $category) {
        $articles = $category->articles;
        return view('article.byCategory', compact('category','articles'));
    }


    public function searchArticles (Request $request){

        $query = $request->input('query');

        $articles = Article::search($query)->where('is_accepted', true)->paginate (10);
        dd($articles);

        $num_searched = $articles->total();


        return view('article.searched', compact ('articles', 'query','num_searched') );

    }



}
